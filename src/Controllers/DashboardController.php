<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;

final class DashboardController extends Controller
{
    public function index(): void
    {
        Auth::require(['admin', 'project_manager']);
        $stats = [
            'members' => (int) $this->db->query('SELECT COUNT(*) FROM members WHERE active = 1')->fetchColumn(),
            'volunteers' => (int) $this->db->query('SELECT COUNT(*) FROM volunteers WHERE active = 1')->fetchColumn(),
            'projects' => (int) $this->db->query("SELECT COUNT(*) FROM projects WHERE status = 'in_progress'")->fetchColumn(),
            'activities' => (int) $this->db->query("SELECT COUNT(*) FROM activities WHERE status = 'scheduled'")->fetchColumn(),
        ];
        $recentProjects = $this->db->query('SELECT * FROM projects ORDER BY updated_at DESC LIMIT 5')->fetchAll();
        $this->render('admin/dashboard', compact('stats', 'recentProjects'));
    }
}
