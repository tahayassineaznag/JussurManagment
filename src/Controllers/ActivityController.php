<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;

final class ActivityController extends Controller
{
    public function index(): void
    {
        Auth::require(['admin', 'project_manager']);
        $activities = $this->db->query('SELECT a.*, u.name AS responsible FROM activities a LEFT JOIN users u ON u.id=a.responsible_id ORDER BY a.starts_at DESC')->fetchAll();
        $this->render('admin/activities/index', compact('activities'));
    }

    public function create(): void
    {
        Auth::require(['admin', 'project_manager']);
        $responsibles = $this->db->query("SELECT id,name FROM users WHERE role IN ('admin','project_manager') AND active=1")->fetchAll();
        $participants = $this->participants();
        $this->render('admin/activities/form', ['activity' => null, 'responsibles' => $responsibles, 'participants' => $participants, 'selectedParticipants' => []]);
    }

    public function store(): void
    {
        Auth::require(['admin', 'project_manager']);
        verify_csrf();
        $data = $this->validated();
        $this->db->beginTransaction();
        $statement = $this->db->prepare('INSERT INTO activities (title,description,location,starts_at,responsible_id,status,public) VALUES (:title,:description,:location,:starts_at,:responsible_id,:status,:public)');
        $statement->execute($data);
        $activityId = (int) $this->db->lastInsertId();
        $this->syncActivityParticipants($activityId);
        $this->db->commit();
        flash('success', 'Atividade criada com sucesso.');
        redirect('/admin/atividades');
    }

    public function edit(): void
    {
        Auth::require(['admin', 'project_manager']);
        $statement = $this->db->prepare('SELECT * FROM activities WHERE id=:id');
        $statement->execute(['id' => (int) ($_GET['id'] ?? 0)]);
        $activity = $statement->fetch();
        if (!$activity) {
            http_response_code(404);
            exit('Atividade não encontrada.');
        }
        $responsibles = $this->db->query("SELECT id,name FROM users WHERE role IN ('admin','project_manager') AND active=1")->fetchAll();
        $participants = $this->participants();
        $selectedParticipants = $this->db->query('SELECT participant_type,participant_id,attended FROM activity_participants WHERE activity_id=' . (int) $activity['id'])->fetchAll();
        $this->render('admin/activities/form', compact('activity', 'responsibles', 'participants', 'selectedParticipants'));
    }

    public function update(): void
    {
        Auth::require(['admin', 'project_manager']);
        verify_csrf();
        $data = $this->validated();
        $activityId = (int) $this->input('id');
        $this->db->beginTransaction();
        $statement = $this->db->prepare('UPDATE activities SET title=:title,description=:description,location=:location,starts_at=:starts_at,responsible_id=:responsible_id,status=:status,public=:public WHERE id=:id');
        $statement->execute([...$data, 'id' => $activityId]);
        $this->syncActivityParticipants($activityId);
        $this->db->commit();
        flash('success', 'Atividade atualizada com sucesso.');
        redirect('/admin/atividades');
    }

    public function cancel(): void
    {
        Auth::require(['admin', 'project_manager']);
        verify_csrf();
        $statement = $this->db->prepare("UPDATE activities SET status='cancelled' WHERE id=:id");
        $statement->execute(['id' => (int) $this->input('id')]);
        flash('success', 'Atividade cancelada.');
        redirect('/admin/atividades');
    }

    private function validated(): array
    {
        $title = trim((string) $this->input('title'));
        $description = trim((string) $this->input('description'));
        $location = trim((string) $this->input('location'));
        $startsAt = (string) $this->input('starts_at');
        $status = (string) $this->input('status', 'scheduled');
        if ($title === '' || $description === '' || $location === '' || $startsAt === '' || !in_array($status, ['scheduled', 'completed', 'cancelled'], true)) {
            flash('error', 'Preencha todos os campos obrigatórios.');
            redirect('/admin/atividades');
        }
        return [
            'title' => $title,
            'description' => $description,
            'location' => $location,
            'starts_at' => $startsAt,
            'responsible_id' => $this->input('responsible_id') ?: null,
            'status' => $status,
            'public' => (int) ($this->input('public') === '1'),
        ];
    }

    private function participants(): array
    {
        $members = $this->db->query("SELECT 'member' AS type,id,name FROM members WHERE active=1")->fetchAll();
        $volunteers = $this->db->query("SELECT 'volunteer' AS type,id,name FROM volunteers WHERE active=1")->fetchAll();
        return [...$members, ...$volunteers];
    }

    private function syncActivityParticipants(int $activityId): void
    {
        $this->db->prepare('DELETE FROM activity_participants WHERE activity_id=:activity_id')->execute(['activity_id' => $activityId]);
        $statement = $this->db->prepare('INSERT INTO activity_participants (activity_id,participant_type,participant_id,attended) VALUES (:activity_id,:participant_type,:participant_id,:attended)');
        foreach ((array) $this->input('participants', []) as $participant) {
            [$type, $id] = explode(':', (string) $participant, 2);
            if (!in_array($type, ['member', 'volunteer'], true)) {
                continue;
            }
            $statement->execute([
                'activity_id' => $activityId,
                'participant_type' => $type,
                'participant_id' => (int) $id,
                'attended' => (int) in_array($participant, (array) $this->input('attended', []), true),
            ]);
        }
    }
}
