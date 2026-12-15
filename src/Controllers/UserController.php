<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;

final class UserController extends Controller
{
    public function index(): void
    {
        Auth::require(['admin']);
        $users = $this->db->query('SELECT id,name,email,role,active,created_at FROM users ORDER BY name')->fetchAll();
        $this->render('admin/users/index', compact('users'));
    }

    public function create(): void
    {
        Auth::require(['admin']);
        $this->render('admin/users/form');
    }

    public function store(): void
    {
        Auth::require(['admin']);
        verify_csrf();
        $name = trim((string) $this->input('name'));
        $email = trim((string) $this->input('email'));
        $password = (string) $this->input('password');
        $role = (string) $this->input('role');
        if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 8 || !in_array($role, ['admin', 'project_manager', 'member', 'volunteer'], true)) {
            flash('error', 'Dados inválidos. A palavra-passe deve ter pelo menos 8 caracteres.');
            redirect('/admin/utilizadores/criar');
        }
        $statement = $this->db->prepare('INSERT INTO users (name,email,password,role) VALUES (:name,:email,:password,:role)');
        $statement->execute([
            'name' => $name,
            'email' => $email,
            'password' => password_hash($password, PASSWORD_DEFAULT),
            'role' => $role,
        ]);
        flash('success', 'Utilizador criado com sucesso.');
        redirect('/admin/utilizadores');
    }

    public function toggle(): void
    {
        Auth::require(['admin']);
        verify_csrf();
        $id = (int) $this->input('id');
        if (Auth::user()['id'] === $id) {
            flash('error', 'Não pode desativar a sua própria conta.');
            redirect('/admin/utilizadores');
        }
        $statement = $this->db->prepare('UPDATE users SET active = NOT active WHERE id=:id');
        $statement->execute(['id' => $id]);
        flash('success', 'Estado da conta atualizado.');
        redirect('/admin/utilizadores');
    }
}
