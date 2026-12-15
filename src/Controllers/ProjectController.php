<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use PDO;

final class ProjectController extends Controller
{
    public function index(): void
    {
        Auth::require(['admin', 'project_manager']);
        $projects = $this->db->query('SELECT p.*, u.name AS manager FROM projects p LEFT JOIN users u ON u.id=p.manager_id ORDER BY p.updated_at DESC')->fetchAll();
        $this->render('admin/projects/index', compact('projects'));
    }

    public function create(): void
    {
        Auth::require(['admin', 'project_manager']);
        $managers = $this->db->query("SELECT id,name FROM users WHERE role IN ('admin','project_manager') AND active=1")->fetchAll();
        $members = $this->db->query('SELECT id,name FROM members WHERE active=1 ORDER BY name')->fetchAll();
        $volunteers = $this->db->query('SELECT id,name FROM volunteers WHERE active=1 ORDER BY name')->fetchAll();
        $this->render('admin/projects/form', ['project' => null, 'managers' => $managers, 'members' => $members, 'volunteers' => $volunteers, 'selectedMembers' => [], 'selectedVolunteers' => []]);
    }

    public function store(): void
    {
        Auth::require(['admin', 'project_manager']);
        verify_csrf();
        $data = $this->validated();
        $this->db->beginTransaction();
        $statement = $this->db->prepare('INSERT INTO projects (title,description,manager_id,budget,start_date,end_date,status,public) VALUES (:title,:description,:manager_id,:budget,:start_date,:end_date,:status,:public)');
        $statement->execute($data);
        $projectId = (int) $this->db->lastInsertId();
        $this->syncProjectParticipants($projectId);
        $this->db->commit();
        flash('success', 'Projeto criado com sucesso.');
        redirect('/admin/projetos');
    }

    public function edit(): void
    {
        Auth::require(['admin', 'project_manager']);
        $statement = $this->db->prepare('SELECT * FROM projects WHERE id=:id');
        $statement->execute(['id' => (int) ($_GET['id'] ?? 0)]);
        $project = $statement->fetch();
        if (!$project) {
            http_response_code(404);
            exit('Projeto não encontrado.');
        }
        $managers = $this->db->query("SELECT id,name FROM users WHERE role IN ('admin','project_manager') AND active=1")->fetchAll();
        $members = $this->db->query('SELECT id,name FROM members WHERE active=1 ORDER BY name')->fetchAll();
        $volunteers = $this->db->query('SELECT id,name FROM volunteers WHERE active=1 ORDER BY name')->fetchAll();
        $selectedMembers = $this->db->query('SELECT member_id FROM project_members WHERE project_id=' . (int) $project['id'])->fetchAll(PDO::FETCH_COLUMN);
        $selectedVolunteers = $this->db->query('SELECT volunteer_id FROM project_volunteers WHERE project_id=' . (int) $project['id'])->fetchAll(PDO::FETCH_COLUMN);
        $this->render('admin/projects/form', compact('project', 'managers', 'members', 'volunteers', 'selectedMembers', 'selectedVolunteers'));
    }

    public function update(): void
    {
        Auth::require(['admin', 'project_manager']);
        verify_csrf();
        $data = $this->validated();
        $projectId = (int) $this->input('id');
        $this->db->beginTransaction();
        $statement = $this->db->prepare('UPDATE projects SET title=:title,description=:description,manager_id=:manager_id,budget=:budget,start_date=:start_date,end_date=:end_date,status=:status,public=:public WHERE id=:id');
        $statement->execute([...$data, 'id' => $projectId]);
        $this->syncProjectParticipants($projectId);
        $this->db->commit();
        flash('success', 'Projeto atualizado com sucesso.');
        redirect('/admin/projetos');
    }

    public function archive(): void
    {
        Auth::require(['admin', 'project_manager']);
        verify_csrf();
        $statement = $this->db->prepare("UPDATE projects SET status='archived' WHERE id=:id");
        $statement->execute(['id' => (int) $this->input('id')]);
        flash('success', 'Projeto arquivado.');
        redirect('/admin/projetos');
    }

    private function validated(): array
    {
        $title = trim((string) $this->input('title'));
        $description = trim((string) $this->input('description'));
        $status = (string) $this->input('status', 'planned');
        if ($title === '' || $description === '' || !in_array($status, ['planned', 'in_progress', 'completed', 'archived'], true)) {
            flash('error', 'Preencha todos os campos obrigatórios.');
            redirect('/admin/projetos');
        }
        return [
            'title' => $title,
            'description' => $description,
            'manager_id' => $this->input('manager_id') ?: null,
            'budget' => max(0, (float) $this->input('budget', 0)),
            'start_date' => $this->input('start_date') ?: null,
            'end_date' => $this->input('end_date') ?: null,
            'status' => $status,
            'public' => (int) ($this->input('public') === '1'),
        ];
    }

    private function syncProjectParticipants(int $projectId): void
    {
        $this->db->prepare('DELETE FROM project_members WHERE project_id=:project_id')->execute(['project_id' => $projectId]);
        $this->db->prepare('DELETE FROM project_volunteers WHERE project_id=:project_id')->execute(['project_id' => $projectId]);
        $memberStatement = $this->db->prepare('INSERT INTO project_members (project_id,member_id) VALUES (:project_id,:member_id)');
        foreach ((array) $this->input('members', []) as $memberId) {
            $memberStatement->execute(['project_id' => $projectId, 'member_id' => (int) $memberId]);
        }
        $volunteerStatement = $this->db->prepare('INSERT INTO project_volunteers (project_id,volunteer_id) VALUES (:project_id,:volunteer_id)');
        foreach ((array) $this->input('volunteers', []) as $volunteerId) {
            $volunteerStatement->execute(['project_id' => $projectId, 'volunteer_id' => (int) $volunteerId]);
        }
    }
}
