<?php

declare(strict_types=1);

require __DIR__ . '/db.php';
require __DIR__ . '/auth.php';

header('Cache-Control: no-store');

$action = $_GET['action'] ?? '';
$input = json_decode(file_get_contents('php://input'), true) ?: [];

if ($action === 'public') {
    $projects = db()->query("SELECT id,title,description,status FROM projects WHERE public=1 AND status!='archived' ORDER BY created_at DESC LIMIT 6")->fetchAll();
    $activities = db()->query("SELECT id,title,description,location,starts_at FROM activities WHERE public=1 AND status='scheduled' ORDER BY starts_at LIMIT 6")->fetchAll();
    json_response(['projects' => $projects, 'activities' => $activities]);
}

if ($action === 'login') {
    $email = trim((string) ($input['email'] ?? ''));
    $password = (string) ($input['password'] ?? '');
    $statement = db()->prepare('SELECT * FROM users WHERE email=:email AND active=1');
    $statement->execute(['email' => $email]);
    $user = $statement->fetch();
    if (!$user || !password_verify($password, $user['password'])) {
        json_response(['error' => 'Credenciais inválidas.'], 401);
    }
    session_regenerate_id(true);
    $_SESSION['user'] = [
        'id' => (int) $user['id'],
        'name' => $user['name'],
        'email' => $user['email'],
        'role' => $user['role'],
    ];
    json_response(['user' => $_SESSION['user'], 'csrf' => csrf_token()]);
}

if ($action === 'register') {
    $name = trim((string) ($input['name'] ?? ''));
    $email = trim((string) ($input['email'] ?? ''));
    $password = (string) ($input['password'] ?? '');
    if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 8) {
        json_response(['error' => 'Preencha os dados corretamente.'], 422);
    }
    try {
        $statement = db()->prepare('INSERT INTO users (name,email,password,role) VALUES (:name,:email,:password,:role)');
        $statement->execute([
            'name' => $name,
            'email' => $email,
            'password' => password_hash($password, PASSWORD_DEFAULT),
            'role' => 'member',
        ]);
    } catch (PDOException) {
        json_response(['error' => 'Já existe uma conta com este email.'], 409);
    }
    json_response(['message' => 'Conta criada. Pode iniciar sessão.'], 201);
}

if ($action === 'session') {
    $user = current_user();
    json_response(['user' => $user, 'csrf' => $user ? csrf_token() : null]);
}

if ($action === 'logout') {
    verify_csrf();
    $_SESSION = [];
    session_destroy();
    json_response(['message' => 'Sessão terminada.']);
}

$user = require_admin();
verify_csrf();

$tables = [
    'members' => ['name', 'email', 'phone', 'birth_date', 'address'],
    'volunteers' => ['name', 'email', 'phone', 'availability', 'skills'],
    'projects' => ['title', 'description', 'budget', 'start_date', 'end_date', 'status', 'public'],
    'activities' => ['title', 'description', 'location', 'starts_at', 'status', 'public'],
];

if ($action === 'list') {
    $table = (string) ($_GET['table'] ?? '');
    if (!isset($tables[$table])) {
        json_response(['error' => 'Tabela inválida.'], 400);
    }
    $rows = db()->query("SELECT * FROM {$table} ORDER BY id DESC")->fetchAll();
    json_response(['items' => $rows]);
}

if ($action === 'save') {
    $table = (string) ($input['table'] ?? '');
    if (!isset($tables[$table])) {
        json_response(['error' => 'Tabela inválida.'], 400);
    }
    $fields = $tables[$table];
    $data = [];
    foreach ($fields as $field) {
        $data[$field] = $input[$field] ?? null;
    }
    if ($table === 'projects' || $table === 'activities') {
        $data['public'] = !empty($input['public']) ? 1 : 0;
    }
    if (!empty($input['id'])) {
        $sets = implode(',', array_map(static fn ($field) => "{$field}=:{$field}", $fields));
        $data['id'] = (int) $input['id'];
        db()->prepare("UPDATE {$table} SET {$sets} WHERE id=:id")->execute($data);
    } else {
        $columns = implode(',', $fields);
        $parameters = implode(',', array_map(static fn ($field) => ":{$field}", $fields));
        db()->prepare("INSERT INTO {$table} ({$columns}) VALUES ({$parameters})")->execute($data);
    }
    json_response(['message' => 'Registo guardado.']);
}

if ($action === 'delete') {
    $table = (string) ($input['table'] ?? '');
    if (!isset($tables[$table]) || empty($input['id'])) {
        json_response(['error' => 'Pedido inválido.'], 400);
    }
    db()->prepare("DELETE FROM {$table} WHERE id=:id")->execute(['id' => (int) $input['id']]);
    json_response(['message' => 'Registo eliminado.']);
}

json_response(['error' => 'Ação inválida.'], 404);
