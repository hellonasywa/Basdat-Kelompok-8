<?php
require_once __DIR__ . '/../config/db.php';

$table = $_GET['table'] ?? '';
if (!valid_table($table)) {
    header('Location: ' . BASE_URL . '/crud/index.php');
    exit;
}

$pk = get_pk_values($table);
if ($pk) {
    $where = []; $params = []; $i = 1;
    foreach ($pk as $col => $val) {
        $where[]  = "$col = \$$i";
        $params[] = $val;
        $i++;
    }
    @pg_query_params($conn, "DELETE FROM $table WHERE " . implode(' AND ', $where), $params);
    // FK cascade / restrict sudah diatur di skema:
    //  - orders-style cascade berlaku untuk presensi_siswa & progres_siswa (klik FK ON DELETE CASCADE)
    //  - tabel dengan ON DELETE RESTRICT akan menolak delete → error ditelan di sini,
    //    baris tetap ada. Buka list lagi untuk verifikasi.
}

header('Location: ' . BASE_URL . '/index.php?table=' . urlencode($table));
exit;