<?php
/** Privacy Policy / Terms & Conditions (content editable in Admin › Pengaturan › Footer & Legal) */
page_meta(['title' => $title, 'description' => $title . ' ' . setting('site_name', 'Elvara') . '.', 'nav' => '', 'nav_solid' => true, 'noindex' => false]);
require ELVARA_ROOT . '/includes/header.php';
?>
<section class="section" style="padding-top:calc(var(--nav-h) + 3.5rem)">
  <div class="container">
    <div class="legal">
      <span class="eyebrow">Informasi Hukum</span>
      <h1 class="h-1" style="margin-bottom:2rem"><?= e($title) ?></h1>
      <div class="prose"><?= setting($key) ?: '<p>Konten akan segera diperbarui.</p>' ?></div>
    </div>
  </div>
</section>
<?php require ELVARA_ROOT . '/includes/footer.php'; ?>
