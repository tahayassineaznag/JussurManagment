<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;

final class VolunteerController extends Controller
{
    public function index(): void
    {
        Auth::require(['admin', 'project_manager']);
        $volunteers = $this->db->query('SELECT v.*, COALESCE(SUM(t.hours),0) AS total_hours FROM volunteers v LEFT JOIN volunteer_tasks t ON t.volunteer_id=v.id GROUP BY v.id ORDER BY v.name')->fetchAll();
        $this->render('admin/volunteers/index', compact('volunteers'));
    }

    public function create(): void
    {
        Auth::require(['admin']);
        $this->render('admin/volunteers/form', ['volunteer' => null]);
    }

    public function store(): void
    {
        Auth::require(['admin']);
        verify_csrf();
        $data = $this->validated();
        $statement = $this->db->prepare('INSERT INTO volunteers (name,email,phone,availability,skills) VALUES (:name,:email,:phone,:availability,:skills)');
        $statement->execute($data);
        flash('success', 'Voluntário registado com sucesso.');
        redirect('/admin/voluntarios');
    }

    public function edit(): void
    {
        Auth::require(['admin']);
        $statement = $this->db->prepare('SELECT * FROM volunteers WHERE id=:id');
        $statement->execute(['id' => (int) ($_GET['id'] ?? 0)]);
        $volunteer = $statement->fetch();
        if (!$volunteer) {
            http_response_code(404);
            exit('Voluntário não encontrado.');
        }
        $this->render('admin/volunteers/form', compact('volunteer'));
    }

    public function update(): void
    {
        Auth::require(['admin']);
        verify_csrf();
        $data = $this->validated();
        $statement = $this->db->prepare('UPDATE volunteers SET name=:name,email=:email,phone=:phone,availability=:availability,skills=:skills WHERE id=:id');
        $statement->execute([...$data, 'id' => (int) $this->input('id')]);
        flash('success', 'Voluntário atualizado com sucesso.');
        redirect('/admin/voluntarios');
    }

    public function storeTask(): void
    {
        Auth::require(['admin', 'project_manager']);
        verify_csrf();
        $volunteerId = (int) $this->input('volunteer_id');
        $description = trim((string) $this->input('description'));
        $hours = (float) $this->input('hours', 0);
        $performedOn = (string) $this->input('performed_on');
        if ($volunteerId <= 0 || $description === '' || $hours <= 0 || $performedOn === '') {
            flash('error', 'Preencha corretamente os dados da tarefa.');
            redirect('/admin/voluntarios');
        }
        $statement = $this->db->prepare('INSERT INTO volunteer_tasks (volunteer_id,description,hours,performed_on) VALUES (:volunteer_id,:description,:hours,:performed_on)');
        $statement->execute([
            'volunteer_id' => $volunteerId,
            'description' => $description,
            'hours' => $hours,
            'performed_on' => $performedOn,
        ]);
        flash('success', 'Tarefa e horas registadas.');
        redirect('/admin/voluntarios');
    }

    private function validated(): array
    {
        $name = trim((string) $this->input('name'));
        $email = trim((string) $this->input('email'));
        if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            flash('error', 'Preencha um nome e um email válido.');
            redirect('/admin/voluntarios');
        }
        return [
            'name' => $name,
            'email' => $email,
            'phone' => trim((string) $this->input('phone')) ?: null,
            'availability' => trim((string) $this->input('availability')) ?: null,
            'skills' => trim((string) $this->input('skills')) ?: null,
        ];
    }
}
