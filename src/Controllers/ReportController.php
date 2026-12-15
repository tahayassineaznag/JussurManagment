<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;

final class ReportController extends Controller
{
    public function index(): void
    {
        Auth::require(['admin', 'project_manager']);
        $summary = [
            'members' => (int) $this->db->query('SELECT COUNT(*) FROM members')->fetchColumn(),
            'volunteers' => (int) $this->db->query('SELECT COUNT(*) FROM volunteers')->fetchColumn(),
            'hours' => (float) $this->db->query('SELECT COALESCE(SUM(hours),0) FROM volunteer_tasks')->fetchColumn(),
            'projects' => (int) $this->db->query('SELECT COUNT(*) FROM projects')->fetchColumn(),
            'activities' => (int) $this->db->query('SELECT COUNT(*) FROM activities')->fetchColumn(),
        ];
        $this->render('admin/reports/index', compact('summary'));
    }

    public function export(): void
    {
        Auth::require(['admin', 'project_manager']);
        $type = (string) ($_GET['type'] ?? 'volunteers');
        $allowed = ['volunteers' => 'volunteers', 'projects' => 'projects', 'activities' => 'activities'];
        if (!isset($allowed[$type])) {
            http_response_code(400);
            exit('Tipo de relatório inválido.');
        }

        $rows = $this->db->query('SELECT * FROM ' . $allowed[$type])->fetchAll();
        header('Content-Type: text/csv; charset=UTF-8');
        header('Content-Disposition: attachment; filename="' . $type . '.csv"');
        echo "\xEF\xBB\xBF";
        $output = fopen('php://output', 'w');
        if ($rows !== []) {
            fputcsv($output, array_keys($rows[0]));
            foreach ($rows as $row) {
                fputcsv($output, $row);
            }
        }
        fclose($output);
        exit;
    }
}
