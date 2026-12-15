<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;

final class NewsController extends Controller
{
    public function index(): void
    {
        Auth::require(['admin']);
        $news = $this->db->query('SELECT * FROM news ORDER BY created_at DESC')->fetchAll();
        $this->render('admin/news/index', compact('news'));
    }

    public function create(): void
    {
        Auth::require(['admin']);
        $this->render('admin/news/form', ['item' => null]);
    }

    public function store(): void
    {
        Auth::require(['admin']);
        verify_csrf();
        $data = $this->validated();
        $statement = $this->db->prepare('INSERT INTO news (title,excerpt,content,published_at,status) VALUES (:title,:excerpt,:content,:published_at,:status)');
        $statement->execute($data);
        flash('success', 'Notícia criada com sucesso.');
        redirect('/admin/noticias');
    }

    public function edit(): void
    {
        Auth::require(['admin']);
        $statement = $this->db->prepare('SELECT * FROM news WHERE id=:id');
        $statement->execute(['id' => (int) ($_GET['id'] ?? 0)]);
        $item = $statement->fetch();
        if (!$item) {
            http_response_code(404);
            exit('Notícia não encontrada.');
        }
        $this->render('admin/news/form', compact('item'));
    }

    public function update(): void
    {
        Auth::require(['admin']);
        verify_csrf();
        $data = $this->validated();
        $statement = $this->db->prepare('UPDATE news SET title=:title,excerpt=:excerpt,content=:content,published_at=:published_at,status=:status WHERE id=:id');
        $statement->execute([...$data, 'id' => (int) $this->input('id')]);
        flash('success', 'Notícia atualizada.');
        redirect('/admin/noticias');
    }

    public function remove(): void
    {
        Auth::require(['admin']);
        verify_csrf();
        $statement = $this->db->prepare("UPDATE news SET status='archived' WHERE id=:id");
        $statement->execute(['id' => (int) $this->input('id')]);
        flash('success', 'Notícia arquivada.');
        redirect('/admin/noticias');
    }

    private function validated(): array
    {
        $title = trim((string) $this->input('title'));
        $excerpt = trim((string) $this->input('excerpt'));
        $content = trim((string) $this->input('content'));
        $status = (string) $this->input('status', 'draft');
        if ($title === '' || $excerpt === '' || $content === '' || !in_array($status, ['draft', 'published', 'archived'], true)) {
            flash('error', 'Preencha todos os campos obrigatórios.');
            redirect('/admin/noticias');
        }
        return [
            'title' => $title,
            'excerpt' => $excerpt,
            'content' => $content,
            'published_at' => $status === 'published' ? ($this->input('published_at') ?: date('Y-m-d H:i:s')) : null,
            'status' => $status,
        ];
    }
}
