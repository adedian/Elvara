<?php
require dirname(__DIR__, 2) . '/includes/bootstrap.php';
require ELVARA_ROOT . '/includes/crud.php';

crud_run([
    'table' => 'product_categories', 'title' => 'Kategori Produk', 'singular' => 'Kategori', 'menu' => 'products-cat',
    'base' => 'admin/products/categories.php', 'folder' => 'misc', 'label_field' => 'name', 'slug_from' => 'name',
    'select' => 't.*, (SELECT COUNT(*) FROM products s WHERE s.category_id = t.id) AS total',
    'from' => 'product_categories t',
    'order' => 't.sort_order ASC, t.name ASC',
    'search' => ['t.name'],
    'columns' => [
        ['key' => 'name', 'label' => 'Nama', 'type' => 'title'],
        ['key' => 'slug', 'label' => 'Slug'],
        ['key' => 'total', 'label' => 'Jumlah Item'],
        ['key' => 'sort_order', 'label' => 'Urutan'],
    ],
    'fields' => [
        ['name' => 'name', 'label' => 'Nama Kategori', 'type' => 'text', 'required' => true, 'max' => 120, 'group' => 'Kategori'],
        ['name' => 'slug', 'label' => 'Slug URL', 'type' => 'slug', 'group' => 'Kategori'],
        ['name' => 'description', 'label' => 'Deskripsi', 'type' => 'text', 'max' => 400, 'group' => 'Kategori'],
        ['name' => 'icon', 'label' => 'Ikon', 'type' => 'icon', 'default' => 'box', 'not_null' => true, 'group' => 'Kategori'],
        ['name' => 'sort_order', 'label' => 'Urutan', 'type' => 'number', 'default' => 0, 'group' => 'Kategori'],
    ],
]);
