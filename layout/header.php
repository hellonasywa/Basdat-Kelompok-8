<?php
require_once __DIR__ . '/../config/db.php';
$page_title = $page_title ?? 'Bimbel Matematika SD';
$current_table = $current_table ?? '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($page_title) ?> — Bimbel Matematika SD</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; font-family: system-ui, -apple-system, Segoe UI, sans-serif;
               background: #f4f6f8; color: #222; line-height: 1.5; }
        nav { background: #1f2d3d; color: #fff; padding: 12px 24px; display: flex;
              gap: 20px; align-items: center; flex-wrap: wrap; }
        nav a, nav span { color: #fff; text-decoration: none; }
        nav .brand { font-weight: 700; font-size: 1.1em; margin-right: 8px; }
        nav select { padding: 6px 10px; border-radius: 4px; border: none;
                     font-size: .95em; min-width: 200px; }
        main { max-width: 1150px; margin: 24px auto; padding: 0 24px; }
        h1, h2 { margin-top: 0; }
        .breadcrumb { color: #667; font-size: .9em; margin-bottom: 16px; }
        .breadcrumb a { color: #2c7be5; text-decoration: none; }
        .card-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(230px, 1fr)); gap: 16px; }
        .card { display: block; background: #fff; padding: 18px; border-radius: 8px;
                text-decoration: none; color: inherit; box-shadow: 0 1px 3px rgba(0,0,0,.08);
                transition: transform .12s, box-shadow .12s; }
        .card:hover { transform: translateY(-2px); box-shadow: 0 4px 12px rgba(0,0,0,.15); }
        .card-title { font-weight: 600; font-size: 1.05em; display: block; margin-bottom: 4px; }
        .card-desc  { font-size: .85em; color: #666; }
        table { width: 100%; border-collapse: collapse; background: #fff; margin-top: 12px;
                border-radius: 8px; overflow: hidden; box-shadow: 0 1px 3px rgba(0,0,0,.08); }
        th, td { padding: 10px 12px; text-align: left; border-bottom: 1px solid #eef; }
        th { background: #eef1f6; font-weight: 600; font-size: .9em; }
        tr:last-child td { border-bottom: none; }
        td.actions a { margin-right: 8px; color: #2c7be5; text-decoration: none; }
        td.actions a.danger { color: #c33; }
        .btn { display: inline-block; padding: 8px 18px; background: #2c7be5; color: #fff;
               border-radius: 4px; text-decoration: none; border: none; cursor: pointer;
               font-size: .95em; }
        .btn:hover { background: #1f6bd8; }
        .btn-secondary { background: #889; }
        .btn-secondary:hover { background: #667; }
        .toolbar { margin: 16px 0; }
        .crud-form label { display: block; margin-bottom: 16px; font-weight: 500; }
        .crud-form input, .crud-form select, .crud-form textarea {
            display: block; width: 100%; max-width: 440px; margin-top: 4px;
            padding: 8px 10px; border: 1px solid #ccd; border-radius: 4px;
            font-size: 1em; font-family: inherit; font-weight: normal;
        }
        .crud-form textarea { height: 90px; resize: vertical; }
        .crud-form input[type=hidden] { display: none; }
        .form-actions { margin-top: 20px; display: flex; gap: 10px; }
        .alert { padding: 12px 16px; border-radius: 4px; margin-bottom: 16px; }
        .alert-error { background: #fee; color: #900; border: 1px solid #fcc; }
        footer { text-align: center; padding: 32px 24px; color: #889; font-size: .85em; }
    </style>
</head>
<body>
<nav>
    <span class="brand">🎓 Bimbel Matematika SD</span>
    <a href="<?= BASE_URL ?>/index.php">🏠 Beranda</a>
    <select onchange="if(this.value) location.href=this.value;">
    <option value="">— Pilih Tabel —</option>
    <?php foreach ($TABLES as $nav_key => $nav_table): ?>
        <option value="<?= BASE_URL ?>/crud/index.php?table=<?= urlencode($nav_key) ?>"
                <?= $current_table === $nav_key ? 'selected' : '' ?>>
            <?= htmlspecialchars($nav_table['label']) ?>
        </option>
    <?php endforeach; ?>
    </select>
</nav>
<main>