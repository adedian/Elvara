<?php
require dirname(__DIR__, 2) . '/includes/bootstrap.php';
require ELVARA_ROOT . '/includes/crud.php';

crud_run([
    'table' => 'services', 'title' => 'Layanan', 'singular' => 'Layanan', 'menu' => 'services',
    'base' => 'admin/services/index.php', 'folder' => 'services', 'label_field' => 'title', 'slug_from' => 'title', 'slug_prefix' => 'layanan/',
    'select' => 't.*, c.name AS category_name',
    'from' => 'services t LEFT JOIN service_categories c ON c.id = t.category_id',
    'order' => 't.sort_order ASC, t.id ASC',
    'search' => ['t.title', 't.short_description'],
    'cat_column' => 't.category_id', 'cat_sql' => 'SELECT id, name FROM service_categories ORDER BY sort_order, name',
    'public_url' => fn($r) => url('layanan/' . $r['slug']),
    'columns' => [
        ['key' => 'image', 'label' => 'Gambar', 'type' => 'image'],
        ['key' => 'title', 'label' => 'Layanan', 'type' => 'title', 'sub' => 'short_description', 'sub_prefix' => ''],
        ['key' => 'category_name', 'label' => 'Kategori', 'type' => 'badge'],
        ['key' => 'sort_order', 'label' => 'Urutan'],
        ['key' => 'is_active', 'label' => 'Aktif', 'type' => 'toggle'],
    ],
    'fields' => [
        ['name' => 'title', 'label' => 'Judul Layanan', 'type' => 'text', 'required' => true, 'max' => 180, 'group' => 'Informasi Layanan'],
        ['name' => 'slug', 'label' => 'Slug URL', 'type' => 'slug', 'group' => 'Informasi Layanan'],
        ['name' => 'short_description', 'label' => 'Deskripsi Singkat', 'type' => 'textarea', 'rows' => 3, 'max' => 400, 'group' => 'Informasi Layanan', 'hint' => 'Tampil pada kartu layanan di beranda dan halaman daftar.'],
        ['name' => 'description', 'label' => 'Deskripsi Lengkap', 'type' => 'richtext', 'group' => 'Informasi Layanan'],
        ['name' => 'benefits', 'label' => 'Manfaat / Keunggulan', 'type' => 'lines', 'rows' => 5, 'group' => 'Konten Tambahan', 'hint' => 'Satu poin per baris.'],
        ['name' => 'process', 'label' => 'Tahapan Layanan', 'type' => 'lines', 'rows' => 6, 'group' => 'Konten Tambahan', 'hint' => 'Satu tahap per baris dengan format: Judul | Penjelasan singkat'],
        ['name' => 'seo_title', 'label' => 'SEO Title', 'type' => 'text', 'max' => 180, 'group' => 'SEO', 'hint' => 'Kosongkan untuk memakai judul layanan.'],
        ['name' => 'seo_description', 'label' => 'SEO Description', 'type' => 'textarea', 'rows' => 3, 'max' => 320, 'group' => 'SEO'],
        ['name' => 'is_active', 'label' => 'Tampilkan di website', 'type' => 'bool', 'default' => 1, 'side' => true, 'group' => 'Publikasi'],
        ['name' => 'category_id', 'label' => 'Kategori', 'type' => 'select', 'options_sql' => 'SELECT id, name FROM service_categories ORDER BY sort_order, name', 'empty' => '— Tanpa kategori —', 'int' => true, 'side' => true, 'group' => 'Publikasi'],
        ['name' => 'icon', 'label' => 'Ikon', 'type' => 'icon', 'default' => 'sun', 'not_null' => true, 'side' => true, 'group' => 'Publikasi'],
        ['name' => 'sort_order', 'label' => 'Urutan Tampil', 'type' => 'number', 'default' => 0, 'side' => true, 'group' => 'Publikasi', 'hint' => 'Angka kecil tampil lebih dulu.'],
        ['name' => 'is_dummy', 'label' => 'Tandai sebagai konten contoh', 'type' => 'bool', 'side' => true, 'group' => 'Publikasi', 'hint' => 'Nonaktifkan setelah konten diganti data asli.'],
        ['name' => 'image', 'label' => 'Gambar Layanan', 'type' => 'image', 'side' => true, 'group' => 'Gambar', 'hint' => 'Rasio 4:3 atau 16:10 disarankan.'],
    ],
]);
