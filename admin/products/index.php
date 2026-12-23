<?php
require dirname(__DIR__, 2) . '/includes/bootstrap.php';
require ELVARA_ROOT . '/includes/crud.php';

crud_run([
    'table' => 'products', 'title' => 'Produk', 'singular' => 'Produk', 'menu' => 'products',
    'base' => 'admin/products/index.php', 'folder' => 'products', 'label_field' => 'name', 'slug_from' => 'name', 'slug_prefix' => 'produk/',
    'select' => 't.*, c.name AS category_name',
    'from' => 'products t LEFT JOIN product_categories c ON c.id = t.category_id',
    'order' => 't.sort_order ASC, t.id ASC',
    'search' => ['t.name', 't.short_description'],
    'cat_column' => 't.category_id', 'cat_sql' => 'SELECT id, name FROM product_categories ORDER BY sort_order, name',
    'public_url' => fn($r) => url('produk/' . $r['slug']),
    'gallery' => ['table' => 'product_images', 'fk' => 'product_id', 'folder' => 'products', 'label' => 'Galeri Produk'],
    'columns' => [
        ['key' => 'image', 'label' => 'Gambar', 'type' => 'image'],
        ['key' => 'name', 'label' => 'Produk', 'type' => 'title', 'sub' => 'short_description'],
        ['key' => 'category_name', 'label' => 'Kategori', 'type' => 'badge'],
        ['key' => 'is_featured', 'label' => 'Unggulan', 'type' => 'toggle'],
        ['key' => 'is_active', 'label' => 'Aktif', 'type' => 'toggle'],
    ],
    'fields' => [
        ['name' => 'name', 'label' => 'Nama Produk', 'type' => 'text', 'required' => true, 'max' => 200, 'group' => 'Informasi Produk'],
        ['name' => 'slug', 'label' => 'Slug URL', 'type' => 'slug', 'group' => 'Informasi Produk'],
        ['name' => 'short_description', 'label' => 'Deskripsi Singkat', 'type' => 'textarea', 'rows' => 3, 'max' => 400, 'group' => 'Informasi Produk'],
        ['name' => 'description', 'label' => 'Deskripsi Lengkap', 'type' => 'richtext', 'group' => 'Informasi Produk'],
        ['name' => 'specifications', 'label' => 'Spesifikasi', 'type' => 'lines', 'rows' => 8, 'group' => 'Spesifikasi', 'hint' => 'Satu spesifikasi per baris dengan format: Label | Nilai. Isi hanya data yang benar-benar tersedia dari produsen/datasheet.'],
        ['name' => 'datasheet', 'label' => 'Datasheet (PDF)', 'type' => 'document', 'folder' => 'datasheets', 'max' => 255, 'group' => 'Datasheet', 'hint' => 'Unggah file PDF atau tempel tautan PDF resmi dari produsen. Bila kosong, tombol di website menjadi “Minta datasheet”.'],
        ['name' => 'seo_title', 'label' => 'SEO Title', 'type' => 'text', 'max' => 180, 'group' => 'SEO'],
        ['name' => 'seo_description', 'label' => 'SEO Description', 'type' => 'textarea', 'rows' => 3, 'max' => 320, 'group' => 'SEO'],
        ['name' => 'is_active', 'label' => 'Tampilkan di website', 'type' => 'bool', 'default' => 1, 'side' => true, 'group' => 'Publikasi'],
        ['name' => 'is_featured', 'label' => 'Produk unggulan (beranda)', 'type' => 'bool', 'side' => true, 'group' => 'Publikasi'],
        ['name' => 'category_id', 'label' => 'Kategori', 'type' => 'select', 'options_sql' => 'SELECT id, name FROM product_categories ORDER BY sort_order, name', 'empty' => '— Tanpa kategori —', 'int' => true, 'side' => true, 'group' => 'Publikasi'],
        ['name' => 'sort_order', 'label' => 'Urutan Tampil', 'type' => 'number', 'default' => 0, 'side' => true, 'group' => 'Publikasi'],
        ['name' => 'is_dummy', 'label' => 'Tandai sebagai konten contoh', 'type' => 'bool', 'side' => true, 'group' => 'Publikasi'],
        ['name' => 'image', 'label' => 'Gambar Utama', 'type' => 'image', 'side' => true, 'group' => 'Gambar Utama', 'hint' => 'Tampil pada kartu & sampul detail produk.'],
    ],
]);
