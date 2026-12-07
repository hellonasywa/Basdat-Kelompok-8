<?php
require_once __DIR__ . '/../config/db.php';

$table = $_GET['table'] ?? '';
if (!valid_table($table)) {
    header('Location: ' . BASE_URL . '/index.php');
    exit;
}
$t = tbl($table);
$current_table = $table;
$page_title    = 'Daftar ' . $t['label'];

require __DIR__ . '/../layout/header.php';
?>
<div class="breadcrumb">
    <a href="<?= BASE_URL ?>/index.php">Beranda</a> › <?= htmlspecialchars($t['label']) ?>
</div>
<h2><?= htmlspecialchars($t['label']) ?></h2>

<div class="toolbar">
    <a class="btn" href="create.php?table=<?= urlencode($table) ?>">➕ Tambah <?= htmlspecialchars($t['label']) ?></a>
</div>

<?php
$res = @pg_query($conn, $t['list_sql']);
if (!$res) {
    echo '<div class="alert alert-error">' . htmlspecialchars(pg_last_error($conn)) . '</div>';
} else {
    echo '<table><thead><tr>';
    foreach ($t['list_columns'] as $label) {
        echo '<th>' . htmlspecialchars($label) . '</th>';
    }
    echo '<th>Aksi</th></tr></thead><tbody>';

    while ($row = pg_fetch_assoc($res)) {
        echo '<tr>';
        foreach (array_keys($t['list_columns']) as $col) {
            echo '<td>' . htmlspecialchars((string)($row[$col] ?? '')) . '</td>';
        }
        $pk_params = build_pk_params($table, $row);
        $edit_url  = BASE_URL . '/crud/edit.php?'   . http_build_query(['table' => $table] + $pk_params);
        $del_url   = BASE_URL . '/crud/delete.php?' . http_build_query(['table' => $table] + $pk_params);
        echo '<td class="actions">'
           . '<a href="' . htmlspecialchars($edit_url) . '">Edit</a>'
           . '<a class="danger" href="' . htmlspecialchars($del_url) . '"'
           . ' onclick="return confirm(\'Yakin ingin menghapus data ini?\');">Hapus</a>'
           . '</td>';
        echo '</tr>';
    }
    echo '</tbody></table>';
}

require __DIR__ . '/../layout/footer.php';