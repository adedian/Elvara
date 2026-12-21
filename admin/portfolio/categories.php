<?php
require dirname(__DIR__, 2) . '/includes/bootstrap.php';
require ELVARA_ROOT . '/includes/crud.php';

crud_run([
    'table' => 'portfolio_categories', 'title' => 'Kategori Portfolio', 'singular' => 'Kategori', 'menu' => 'portfolio-cat',
    'base' => 'admin/portfolio/categories.php', 'folder' => 'misc', 'label_field' => 'name', 'slug_from' => 'name',
    'select' => 't.*, (SELECT COUNT(*) FROM portfolios s WHERE s.category_id = t.id) AS total',
    'from' => 'portfolio_categories t',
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
        
        ['name' => 'sort_order', 'label' => 'Urutan', 'type' => 'number', 'default' => 0, 'group' => 'Kategori'],
    ],
]);
