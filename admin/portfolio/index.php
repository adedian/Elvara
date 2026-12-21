<?php
require dirname(__DIR__, 2) . '/includes/bootstrap.php';
require ELVARA_ROOT . '/includes/crud.php';

crud_run([
    'table' => 'portfolios', 'title' => 'Portfolio', 'singular' => 'Proyek', 'menu' => 'portfolio',
    'base' => 'admin/portfolio/index.php', 'folder' => 'portfolio', 'label_field' => 'title', 'slug_from' => 'title', 'slug_prefix' => 'portfolio/',
    'select' => 't.*, c.name AS category_name',
    'from' => 'portfolios t LEFT JOIN portfolio_categories c ON c.id = t.category_id',
    'order' => 't.sort_order ASC, t.id ASC',
    'search' => ['t.title', 't.location', 't.client'],
    'cat_column' => 't.category_id', 'cat_sql' => 'SELECT id, name FROM portfolio_categories ORDER BY sort_order, name',
    'public_url' => fn($r) => url('portfolio/' . $r['slug']),
    'gallery' => ['table' => 'portfolio_images', 'fk' => 'portfolio_id', 'folder' => 'portfolio', 'label' => 'Galeri Proyek'],
    'columns' => [
        ['key' => 'cover_image', 'label' => 'Cover', 'type' => 'image'],
        ['key' => 'title', 'label' => 'Proyek', 'type' => 'title', 'sub' => 'location'],
        ['key' => 'category_name', 'label' => 'Kategori', 'type' => 'badge'],
        ['key' => 'year', 'label' => 'Tahun'],
        ['key' => 'is_published', 'label' => 'Terbit', 'type' => 'toggle'],
    ],
    'fields' => [
        ['name' => 'title', 'label' => 'Judul Proyek', 'type' => 'text', 'required' => true, 'max' => 200, 'group' => 'Informasi Proyek'],
        ['name' => 'slug', 'label' => 'Slug URL', 'type' => 'slug', 'group' => 'Informasi Proyek'],
        ['name' => 'short_description', 'label' => 'Deskripsi Singkat', 'type' => 'textarea', 'rows' => 3, 'max' => 400, 'group' => 'Informasi Proyek'],
        ['name' => 'description', 'label' => 'Deskripsi Lengkap', 'type' => 'richtext', 'group' => 'Informasi Proyek'],
        ['name' => 'location', 'label' => 'Lokasi', 'type' => 'text', 'max' => 200, 'group' => 'Detail Proyek'],
        ['name' => 'client', 'label' => 'Klien', 'type' => 'text', 'max' => 200, 'group' => 'Detail Proyek'],
        ['name' => 'capacity', 'label' => 'Kapasitas', 'type' => 'text', 'max' => 60, 'group' => 'Detail Proyek', 'hint' => 'Contoh: 250 kWp. Isi hanya bila data proyek sudah pasti.'],
        ['name' => 'year', 'label' => 'Tahun', 'type' => 'text', 'max' => 10, 'group' => 'Detail Proyek'],
        ['name' => 'seo_title', 'label' => 'SEO Title', 'type' => 'text', 'max' => 180, 'group' => 'SEO'],
        ['name' => 'seo_description', 'label' => 'SEO Description', 'type' => 'textarea', 'rows' => 3, 'max' => 320, 'group' => 'SEO'],
        ['name' => 'is_published', 'label' => 'Terbitkan di website', 'type' => 'bool', 'default' => 1, 'side' => true, 'group' => 'Publikasi'],
        ['name' => 'is_featured', 'label' => 'Proyek unggulan (beranda)', 'type' => 'bool', 'side' => true, 'group' => 'Publikasi'],
        ['name' => 'category_id', 'label' => 'Kategori', 'type' => 'select', 'options_sql' => 'SELECT id, name FROM portfolio_categories ORDER BY sort_order, name', 'empty' => '— Tanpa kategori —', 'int' => true, 'side' => true, 'group' => 'Publikasi'],
        ['name' => 'sort_order', 'label' => 'Urutan Tampil', 'type' => 'number', 'default' => 0, 'side' => true, 'group' => 'Publikasi'],
        ['name' => 'is_dummy', 'label' => 'Tandai sebagai konten contoh', 'type' => 'bool', 'side' => true, 'group' => 'Publikasi'],
        ['name' => 'cover_image', 'label' => 'Gambar Cover', 'type' => 'image', 'side' => true, 'group' => 'Cover', 'hint' => 'Tampil pada kartu dan banner halaman detail.'],
    ],
]);
