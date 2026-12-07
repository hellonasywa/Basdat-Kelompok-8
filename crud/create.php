<?php
require_once __DIR__ . '/../config/db.php';

$table = $_GET['table'] ?? '';
if (!valid_table($table)) {
    header('Location: ' . BASE_URL . '/crud/index.php');
    exit;
}
$t = tbl($table);
$current_table = $table;
$page_title    = 'Tambah ' . $t['label'];
$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $cols = []; $placeholders = []; $params = []; $i = 1;
    foreach ($t['fields'] as $name => $f) {
        $val = $_POST[$name] ?? '';
        if (is_array($val)) $val = '';
        $val = trim((string) $val);

        if ($val === '' && !empty($f['required'])) {
            $error = "Field «{$f['label']}» wajib diisi.";
            break;
        }
        $cols[]         = $name;
        $placeholders[] = '$' . $i;
        $params[]       = $val === '' ? null : $val;
        $i++;
    }

    if (!$error) {
        $sql = 'INSERT INTO ' . $table
             . ' (' . implode(', ', $cols) . ')'
             . ' VALUES (' . implode(', ', $placeholders) . ')';
        $res = @pg_query_params($conn, $sql, $params);
        if ($res) {
            header('Location: ' . BASE_URL . '/crud/index.php?table=' . urlencode($table));
            exit;
        }
        $error = pg_last_error($conn);
    }
}

require __DIR__ . '/../layout/header.php';
?>
<div class="breadcrumb">
    <a href="<?= BASE_URL ?>/index.php">Beranda</a> ›
    <a href="index.php?table=<?= urlencode($table) ?>"><?= htmlspecialchars($t['label']) ?></a> ›
    Tambah
</div>
<h2>Tambah <?= htmlspecialchars($t['label']) ?></h2>

<?php if ($error): ?>
    <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<form method="POST" class="crud-form">
    <?php foreach ($t['fields'] as $name => $f):
        $val = $_POST[$name] ?? ($f['default'] ?? null);
        echo render_field($name, $f, $val);
    endforeach; ?>
    <div class="form-actions">
        <button type="submit" class="btn">Simpan</button>
        <a href="index.php?table=<?= urlencode($table) ?>" class="btn btn-secondary">Batal</a>
    </div>
</form>

<?php require __DIR__ . '/../layout/footer.php';