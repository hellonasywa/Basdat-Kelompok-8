<?php
require_once __DIR__ . '/../config/db.php';

$table = $_GET['table'] ?? '';
if (!valid_table($table)) {
    header('Location: ' . BASE_URL . '/crud/index.php');
    exit;
}
$t  = tbl($table);
$pk = get_pk_values($table);
if (!$pk) {
    header('Location: ' . BASE_URL . '/crud/index.php?table=' . urlencode($table));
    exit;
}
$current_table = $table;
$page_title    = 'Edit ' . $t['label'];
$error = null;

/* WHERE clause PK (dipakai untuk SELECT dan UPDATE) */
function pk_where(array $pk, array &$params, int &$i): string {
    $parts = [];
    foreach ($pk as $col => $val) {
        $parts[] = "$col = \$$i";
        $params[] = $val;
        $i++;
    }
    return implode(' AND ', $parts);
}

/* Ambil baris yang akan diedit */
$params = []; $i = 1;
$sel = @pg_query_params(
    $conn,
    "SELECT * FROM $table WHERE " . pk_where($pk, $params, $i),
    $params
);
$row = $sel ? pg_fetch_assoc($sel) : null;
if (!$row) {
    header('Location: ' . BASE_URL . '/crud/index.php?table=' . urlencode($table));
    exit;
}

/* Proses UPDATE */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $sets = []; $params = []; $i = 1;
    foreach ($t['fields'] as $name => $f) {
        if (in_array($name, $t['pk'], true)) continue;   // PK tidak boleh berubah

        $val = $_POST[$name] ?? '';
        if (is_array($val)) $val = '';
        $val = trim((string) $val);

        if ($val === '' && !empty($f['required'])) {
            $error = "Field «{$f['label']}» wajib diisi.";
            break;
        }
        $sets[]   = "$name = \$$i";
        $params[] = $val === '' ? null : $val;
        $i++;
    }

    if (!$error) {
        if (empty($sets)) {
            $error = 'Tidak ada kolom yang dapat diubah.';
        } else {
            $where = pk_where($pk, $params, $i);
            $sql   = "UPDATE $table SET " . implode(', ', $sets) . " WHERE $where";
            $res   = @pg_query_params($conn, $sql, $params);
            if ($res) {
                header('Location: ' . BASE_URL . '/crud/index.php?table=' . urlencode($table));
                exit;
            }
            $error = pg_last_error($conn);
        }
    }
}

require __DIR__ . '/../layout/header.php';
?>
<div class="breadcrumb">
    <a href="<?= BASE_URL ?>/index.php">Beranda</a> ›
    <a href="index.php?table=<?= urlencode($table) ?>"><?= htmlspecialchars($t['label']) ?></a> ›
    Edit
</div>
<h2>Edit <?= htmlspecialchars($t['label']) ?></h2>

<?php if ($error): ?>
    <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<form method="POST" class="crud-form">
    <?php foreach ($t['fields'] as $name => $f):
        $is_pk = in_array($name, $t['pk'], true);
        $val   = $_POST[$name] ?? $row[$name] ?? null;
        echo render_field($name, $f, $val, $is_pk, true);
    endforeach; ?>
    <div class="form-actions">
        <button type="submit" class="btn">Update</button>
        <a href="index.php?table=<?= urlencode($table) ?>" class="btn btn-secondary">Batal</a>
    </div>
</form>

<?php require __DIR__ . '/../layout/footer.php';