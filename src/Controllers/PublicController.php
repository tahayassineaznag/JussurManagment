<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;

final class PublicController extends Controller
{
    public function home(): void
    {
        $projects = $this->db->query("SELECT * FROM projects WHERE public=1 AND status!='archived' ORDER BY created_at DESC LIMIT 3")->fetchAll();
        $activities = $this->db->query("SELECT * FROM activities WHERE public=1 AND status='scheduled' ORDER BY starts_at LIMIT 3")->fetchAll();
        $this->render('public/home', compact('projects', 'activities'), 'layouts/public');
    }

    public function about(): void
    {
        $this->render('public/about', [], 'layouts/public');
    }

    public function projects(): void
    {
        $projects = $this->db->query("SELECT * FROM projects WHERE public=1 AND status!='archived' ORDER BY created_at DESC")->fetchAll();
        $this->render('public/projects', compact('projects'), 'layouts/public');
    }

    public function activities(): void
    {
        $activities = $this->db->query("SELECT * FROM activities WHERE public=1 AND status!='cancelled' ORDER BY starts_at DESC")->fetchAll();
        $this->render('public/activities', compact('activities'), 'layouts/public');
    }

    public function news(): void
    {
        $news = $this->db->query("SELECT * FROM news WHERE status='published' ORDER BY published_at DESC")->fetchAll();
        $this->render('public/news', compact('news'), 'layouts/public');
    }

    public function contact(): void
    {
        $this->render('public/contact', [], 'layouts/public');
    }
}
