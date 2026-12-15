<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use PDO;

final class AuthController extends Controller
{
    public function loginForm(): void
    {
        if (Auth::check()) {
            redirect('/admin');
        }
        $this->render('auth/login', [], 'layouts/guest');
    }

    public function login(): void
    {
        verify_csrf();
        $email = trim((string) $this->input('email'));
        $password = (string) $this->input('password');
        $statement = $this->db->prepare('SELECT * FROM users WHERE email = :email AND active = 1');
        $statement->execute(['email' => $email]);
        $user = $statement->fetch();

        if (!$user || !password_verify($password, $user['password'])) {
            flash('error', 'Credenciais inválidas ou conta desativada.');
            redirect('/login');
        }

        Auth::login($user);
        redirect('/admin');
    }

    public function logout(): void
    {
        verify_csrf();
        Auth::logout();
        redirect('/login');
    }

    public function forgotForm(): void
    {
        $this->render('auth/forgot', [], 'layouts/guest');
    }

    public function forgot(): void
    {
        verify_csrf();
        $email = trim((string) $this->input('email'));
        $statement = $this->db->prepare('SELECT id FROM users WHERE email = :email');
        $statement->execute(['email' => $email]);
        if ($statement->fetch()) {
            $token = bin2hex(random_bytes(32));
            $statement = $this->db->prepare('REPLACE INTO password_resets (email, token) VALUES (:email, :token)');
            $statement->execute(['email' => $email, 'token' => hash('sha256', $token)]);
            flash('success', 'Pedido registado. Token de demonstração: ' . $token);
        } else {
            flash('success', 'Se o email existir, será enviado um pedido de recuperação.');
        }
        redirect('/recuperar-password');
    }

    public function resetForm(): void
    {
        $this->render('auth/reset', [], 'layouts/guest');
    }

    public function reset(): void
    {
        verify_csrf();
        $email = trim((string) $this->input('email'));
        $token = (string) $this->input('token');
        $password = (string) $this->input('password');
        if (strlen($password) < 8) {
            flash('error', 'A palavra-passe deve ter pelo menos 8 caracteres.');
            redirect('/redefinir-password');
        }

        $statement = $this->db->prepare('SELECT token FROM password_resets WHERE email=:email AND created_at >= DATE_SUB(NOW(), INTERVAL 1 HOUR)');
        $statement->execute(['email' => $email]);
        $record = $statement->fetch();
        if (!$record || !hash_equals($record['token'], hash('sha256', $token))) {
            flash('error', 'Pedido de recuperação inválido ou expirado.');
            redirect('/redefinir-password');
        }

        $statement = $this->db->prepare('UPDATE users SET password=:password WHERE email=:email');
        $statement->execute(['password' => password_hash($password, PASSWORD_DEFAULT), 'email' => $email]);
        $this->db->prepare('DELETE FROM password_resets WHERE email=:email')->execute(['email' => $email]);
        flash('success', 'Palavra-passe alterada com sucesso.');
        redirect('/login');
    }
}
