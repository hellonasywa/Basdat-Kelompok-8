<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . '/config/db.php';
$page_title = 'Beranda';
require __DIR__ . '/layout/header.php';
?>
<h1>🎓 Bimbel Matematika SD</h1>
<p>Pilih tabel yang ingin dikelola:</p>

<div class="card-grid">
    <?php foreach ($TABLES as $nav_key => $nav_table): ?>
        <a class="card" href="<?= BASE_URL ?>/crud/index.php?table=<?= urlencode($nav_key) ?>">
            <span class="card-title"><?= htmlspecialchars($nav_table['label']) ?></span>
            <span class="card-desc"><?= htmlspecialchars($nav_table['desc'] ?? '') ?></span>
        </a>
    <?php endforeach; ?>
</div>

<?php require __DIR__ . '/layout/footer.php';