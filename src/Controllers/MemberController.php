<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;

final class MemberController extends Controller
{
    public function index(): void
    {
        Auth::require(['admin', 'project_manager']);
        $search = trim((string) ($_GET['q'] ?? ''));
        $sql = 'SELECT * FROM members';
        $params = [];
        if ($search !== '') {
            $sql .= ' WHERE name LIKE :search OR email LIKE :search';
            $params['search'] = '%' . $search . '%';
        }
        $sql .= ' ORDER BY name';
        $statement = $this->db->prepare($sql);
        $statement->execute($params);
        $members = $statement->fetchAll();
        $this->render('admin/members/index', compact('members', 'search'));
    }

    public function create(): void
    {
        Auth::require(['admin']);
        $this->render('admin/members/form', ['member' => null]);
    }

    public function store(): void
    {
        Auth::require(['admin']);
        verify_csrf();
        $data = $this->validated();
        $statement = $this->db->prepare('INSERT INTO members (name,email,phone,birth_date,address) VALUES (:name,:email,:phone,:birth_date,:address)');
        $statement->execute($data);
        flash('success', 'Membro criado com sucesso.');
        redirect('/admin/membros');
    }

    public function edit(): void
    {
        Auth::require(['admin']);
        $member = $this->find((int) ($_GET['id'] ?? 0));
        $this->render('admin/members/form', compact('member'));
    }

    public function update(): void
    {
        Auth::require(['admin']);
        verify_csrf();
        $id = (int) $this->input('id');
        $data = $this->validated();
        $statement = $this->db->prepare('UPDATE members SET name=:name,email=:email,phone=:phone,birth_date=:birth_date,address=:address WHERE id=:id');
        $statement->execute([...$data, 'id' => $id]);
        flash('success', 'Membro atualizado com sucesso.');
        redirect('/admin/membros');
    }

    public function deactivate(): void
    {
        Auth::require(['admin']);
        verify_csrf();
        $statement = $this->db->prepare('UPDATE members SET active = NOT active WHERE id = :id');
        $statement->execute(['id' => (int) $this->input('id')]);
        flash('success', 'Estado do membro atualizado.');
        redirect('/admin/membros');
    }

    private function find(int $id): array
    {
        $statement = $this->db->prepare('SELECT * FROM members WHERE id = :id');
        $statement->execute(['id' => $id]);
        $member = $statement->fetch();
        if (!$member) {
            http_response_code(404);
            exit('Membro não encontrado.');
        }
        return $member;
    }

    private function validated(): array
    {
        $name = trim((string) $this->input('name'));
        $email = trim((string) $this->input('email'));
        if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            flash('error', 'Preencha um nome e um email válido.');
            redirect('/admin/membros');
        }
        return [
            'name' => $name,
            'email' => $email,
            'phone' => trim((string) $this->input('phone')) ?: null,
            'birth_date' => $this->input('birth_date') ?: null,
            'address' => trim((string) $this->input('address')) ?: null,
        ];
    }
}
