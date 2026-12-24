<?php
/** Blog — detail (/blog/{slug}) */
$b = get_post($slug);
if (!$b) {
    not_found();
}
session_boot();
if (empty($_SESSION['viewed'][$b['id']])) {
    db_exec('UPDATE blog_posts SET views = views + 1 WHERE id = ?', [$b['id']]);
    $_SESSION['viewed'][$b['id']] = 1;
}
$related = get_related_posts($b, 3);
$cats = get_blog_categories();
$link = abs_url('blog/' . $b['slug']);
page_meta([
    'title' => $b['seo_title'] ?: $b['title'],
    'description' => $b['seo_description'] ?: ($b['excerpt'] ?: excerpt($b['content'], 155)),
    'nav' => 'blog',
    'image' => $b['thumbnail'],
    'og_type' => 'article',
    'schema' => [[
        '@context' => 'https://schema.org', '@type' => 'BlogPosting', 'headline' => $b['title'], 'description' => $b['excerpt'],
        'image' => media_abs($b['thumbnail']), 'datePublished' => date('c', strtotime($b['published_at'])), 'dateModified' => date('c', strtotime($b['updated_at'])),
        'author' => ['@type' => 'Person', 'name' => $b['author'] ?: setting('site_name', 'Elvara')],
        'publisher' => ['@type' => 'Organization', 'name' => setting('site_name', 'Elvara'), 'logo' => ['@type' => 'ImageObject', 'url' => media_abs(setting('logo'))]],
        'mainEntityOfPage' => $link,
    ]],
]);
require ELVARA_ROOT . '/includes/header.php';
?>
<section class="banner">
  <div class="banner__bg" data-parallax="0.12"><?= img_tag($b['thumbnail'], '', ['lazy' => false, 'priority' => true, 'w' => 1600, 'h' => 1000]) ?></div>
  <div class="container">
    <div class="banner__inner">
      <nav aria-label="Breadcrumb" data-hero-fade><ol class="breadcrumb"><li><a href="<?= e(url()) ?>">Beranda</a></li><li><a href="<?= e(url('blog')) ?>">Artikel</a></li><li aria-current="page"><?= e(mb_strimwidth($b['title'], 0, 48, '…')) ?></li></ol></nav>
      <?php if ($b['category_name']): ?><a class="eyebrow" data-hero-fade href="<?= e(url('blog?kategori=' . $b['category_slug'])) ?>"><?= e($b['category_name']) ?></a><?php endif; ?>
      <h1 data-split><?= e($b['title']) ?></h1>
      <div class="article__meta" data-hero-fade>
        <span><?= icon('calendar') ?> <?= e(format_date_id($b['published_at'])) ?></span>
        <span><?= icon('user') ?> <?= e($b['author'] ?: 'Tim Elvara') ?></span>
        <span><?= icon('clock') ?> <?= reading_time($b['content']) ?> menit baca</span>
      </div>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <article class="article">
      <div class="article__cover img-reveal"><?= img_tag($b['thumbnail'], $b['title'], ['lazy' => false, 'w' => 1200, 'h' => 675]) ?></div>
      <div class="prose" data-reveal><?= $b['content'] ?></div>
      <div class="share" data-reveal>
        <strong>Bagikan:</strong>
        <a href="https://wa.me/?text=<?= e(rawurlencode($b['title'] . ' ' . $link)) ?>" target="_blank" rel="noopener" aria-label="Bagikan ke WhatsApp"><?= icon('whatsapp') ?></a>
        <a href="https://www.facebook.com/sharer/sharer.php?u=<?= e(rawurlencode($link)) ?>" target="_blank" rel="noopener" aria-label="Bagikan ke Facebook"><?= icon('facebook') ?></a>
        <a href="https://www.linkedin.com/sharing/share-offsite/?url=<?= e(rawurlencode($link)) ?>" target="_blank" rel="noopener" aria-label="Bagikan ke LinkedIn"><?= icon('linkedin') ?></a>
        <a href="https://twitter.com/intent/tweet?text=<?= e(rawurlencode($b['title'])) ?>&amp;url=<?= e(rawurlencode($link)) ?>" target="_blank" rel="noopener" aria-label="Bagikan ke X"><?= icon('twitter') ?></a>
        <button type="button" data-copy="<?= e($link) ?>" aria-label="Salin tautan"><?= icon('share') ?></button>
      </div>
    </article>
  </div>
</section>

<?php if ($related): ?>
<section class="section section--soft">
  <div class="container">
    <div class="section-head section-head--split">
      <div><span class="eyebrow" data-reveal>Artikel terkait</span><h2 class="h-2" data-split>Baca juga</h2></div>
      <a class="link-arrow" href="<?= e(url('blog')) ?>" data-reveal>Lihat semua artikel <?= icon('arrow-right', '', 18) ?></a>
    </div>
    <div class="posts" style="grid-template-columns:repeat(auto-fill,minmax(min(100%,320px),1fr))" data-stagger>
      <?php foreach ($related as $r) render_post_card($r); ?>
    </div>
  </div>
</section>
<?php endif; ?>
<?php render_cta(); ?>
<?php require ELVARA_ROOT . '/includes/footer.php'; ?>
