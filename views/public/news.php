<section class="page-hero"><span class="eyebrow">Comunicação</span><h1>Notícias e comunicados</h1></section>
<section class="section news-list"><?php foreach ($news as $item): ?><article><small><?= e(date('d/m/Y', strtotime($item['published_at']))) ?></small><h2><?= e($item['title']) ?></h2><p><?= e($item['excerpt']) ?></p><p><?= e($item['content']) ?></p></article><?php endforeach ?></section>
