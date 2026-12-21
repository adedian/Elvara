<?php
require dirname(__DIR__, 2) . '/includes/bootstrap.php';
require ELVARA_ROOT . '/includes/crud.php';

crud_run([
    'table' => 'blog_categories', 'title' => 'Kategori Blog', 'singular' => 'Kategori', 'menu' => 'blog-cat',
    'base' => 'admin/blog/categories.php', 'folder' => 'misc', 'label_field' => 'name', 'slug_from' => 'name',
    'select' => 't.*, (SELECT COUNT(*) FROM blog_posts s WHERE s.category_id = t.id) AS total',
    'from' => 'blog_categories t',
    'order' => 't.name ASC',
    'search' => ['t.name'],
    'columns' => [
        ['key' => 'name', 'label' => 'Nama', 'type' => 'title'],
        ['key' => 'slug', 'label' => 'Slug'],
        ['key' => 'total', 'label' => 'Jumlah Artikel'],
    ],
    'fields' => [
        ['name' => 'name', 'label' => 'Nama Kategori', 'type' => 'text', 'required' => true, 'max' => 120, 'group' => 'Kategori'],
        ['name' => 'slug', 'label' => 'Slug URL', 'type' => 'slug', 'group' => 'Kategori'],
        
        
    ],
]);
