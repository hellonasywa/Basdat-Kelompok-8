<?php
/* =========================================================
   DATABASE CONNECTION
   ========================================================= */
$DB_HOST   = 'localhost';
$DB_PORT   = 5432;
$DB_NAME   = 'postgres';
$DB_SCHEMA = 'public';
$DB_USER   = 'postgres';
$DB_PASS   = 'postgres';

$conn = @pg_connect(sprintf(
    'host=%s port=%s dbname=%s user=%s password=%s',
    $DB_HOST, $DB_PORT, $DB_NAME, $DB_USER, $DB_PASS
));
if (!$conn) {
    die('Koneksi database gagal. Periksa config/db.php.');
}

pg_query($conn, "SET search_path TO " . pg_escape_identifier($conn, $DB_SCHEMA));

$project_root = realpath(dirname(__DIR__));
$doc_root     = realpath($_SERVER['DOCUMENT_ROOT'] ?? '');
$rel = ($doc_root && str_starts_with($project_root, $doc_root))
     ? str_replace('\\', '/', substr($project_root, strlen($doc_root)))
     : '';
define('BASE_URL', rtrim($rel, '/'));

$TABLES = [

    'siswa' => [
        'label' => 'Siswa', 'desc' => 'Data siswa bimbel',
        'pk' => ['id_siswa'],
        'fields' => [
            'id_siswa'    => ['label' => 'ID Siswa',    'type' => 'text',   'required' => true, 'maxlength' => 10, 'placeholder' => 'Contoh: SIS001'],
            'nama_siswa'  => ['label' => 'Nama Siswa',  'type' => 'text',   'required' => true, 'maxlength' => 100],
            'kelas_siswa' => ['label' => 'Kelas (1-6)', 'type' => 'number', 'required' => true, 'min' => 1, 'max' => 6],
        ],
        'list_sql' => 'SELECT * FROM siswa ORDER BY id_siswa',
        'list_columns' => ['id_siswa' => 'ID', 'nama_siswa' => 'Nama', 'kelas_siswa' => 'Kelas'],
    ],

    'wali_siswa' => [
        'label' => 'Wali Siswa', 'desc' => 'Data wali siswa',
        'pk' => ['id_wali'],
        'fields' => [
            'id_wali'    => ['label' => 'ID Wali',   'type' => 'text',   'required' => true, 'maxlength' => 10, 'placeholder' => 'Contoh: WAL001'],
            'id_siswa'   => ['label' => 'Siswa',     'type' => 'select', 'required' => true,
                             'ref' => ['table' => 'siswa', 'value' => 'id_siswa',
                                       'label' => "id_siswa || ' - ' || nama_siswa"]],
            'no_hp_wali' => ['label' => 'No HP Wali','type' => 'text',   'required' => true, 'maxlength' => 15],
        ],
        'list_sql' => 'SELECT w.id_wali, w.id_siswa, s.nama_siswa, w.no_hp_wali
                       FROM wali_siswa w JOIN siswa s ON s.id_siswa = w.id_siswa
                       ORDER BY w.id_wali',
        'list_columns' => ['id_wali' => 'ID Wali', 'id_siswa' => 'ID Siswa',
                           'nama_siswa' => 'Nama Siswa', 'no_hp_wali' => 'No HP'],
    ],

    'pengajar' => [
        'label' => 'Pengajar', 'desc' => 'Data pengajar (superclass)',
        'pk' => ['id_pengajar'],
        'fields' => [
            'id_pengajar'    => ['label' => 'ID Pengajar', 'type' => 'text', 'required' => true, 'maxlength' => 10, 'placeholder' => 'Contoh: PGJ001'],
            'nama_pengajar'  => ['label' => 'Nama',        'type' => 'text', 'required' => true, 'maxlength' => 100],
            'no_hp_pengajar' => ['label' => 'No HP',       'type' => 'text', 'required' => true, 'maxlength' => 15],
        ],
        'list_sql' => 'SELECT * FROM pengajar ORDER BY id_pengajar',
        'list_columns' => ['id_pengajar' => 'ID', 'nama_pengajar' => 'Nama', 'no_hp_pengajar' => 'No HP'],
    ],

    'pengajar_tetap' => [
        'label' => 'Pengajar Tetap', 'desc' => 'Pengajar tetap + gaji pokok',
        'pk' => ['id_pengajar'],
        'fields' => [
            'id_pengajar' => ['label' => 'Pengajar (belum terdaftar sbg subclass)', 'type' => 'select', 'required' => true,
                              'ref' => ['table' => 'pengajar', 'value' => 'id_pengajar',
                                        'label' => "id_pengajar || ' - ' || nama_pengajar",
                                        'where' => "id_pengajar NOT IN (SELECT id_pengajar FROM pengajar_tetap)
                                                AND id_pengajar NOT IN (SELECT id_pengajar FROM pengajar_honorer)"]],
            'gaji_pokok'  => ['label' => 'Gaji Pokok (Rp)', 'type' => 'number', 'required' => true, 'min' => 0, 'step' => '0.01'],
        ],
        'list_sql' => 'SELECT pt.id_pengajar, p.nama_pengajar, p.no_hp_pengajar, pt.gaji_pokok
                       FROM pengajar_tetap pt JOIN pengajar p ON p.id_pengajar = pt.id_pengajar
                       ORDER BY pt.id_pengajar',
        'list_columns' => ['id_pengajar' => 'ID', 'nama_pengajar' => 'Nama',
                           'no_hp_pengajar' => 'No HP', 'gaji_pokok' => 'Gaji Pokok'],
    ],

    'pengajar_honorer' => [
        'label' => 'Pengajar Honorer', 'desc' => 'Pengajar honorer + honor per jam',
        'pk' => ['id_pengajar'],
        'fields' => [
            'id_pengajar'   => ['label' => 'Pengajar (belum terdaftar sbg subclass)', 'type' => 'select', 'required' => true,
                                'ref' => ['table' => 'pengajar', 'value' => 'id_pengajar',
                                          'label' => "id_pengajar || ' - ' || nama_pengajar",
                                          'where' => "id_pengajar NOT IN (SELECT id_pengajar FROM pengajar_tetap)
                                                  AND id_pengajar NOT IN (SELECT id_pengajar FROM pengajar_honorer)"]],
            'honor_per_jam' => ['label' => 'Honor / Jam (Rp)', 'type' => 'number', 'required' => true, 'min' => 0, 'step' => '0.01'],
        ],
        'list_sql' => 'SELECT ph.id_pengajar, p.nama_pengajar, p.no_hp_pengajar, ph.honor_per_jam
                       FROM pengajar_honorer ph JOIN pengajar p ON p.id_pengajar = ph.id_pengajar
                       ORDER BY ph.id_pengajar',
        'list_columns' => ['id_pengajar' => 'ID', 'nama_pengajar' => 'Nama',
                           'no_hp_pengajar' => 'No HP', 'honor_per_jam' => 'Honor/Jam'],
    ],

    'paket_belajar' => [
        'label' => 'Paket Belajar', 'desc' => 'Paket belajar yang ditawarkan',
        'pk' => ['id_paket'],
        'fields' => [
            'id_paket'         => ['label' => 'ID Paket',          'type' => 'text',   'required' => true, 'maxlength' => 10, 'placeholder' => 'Contoh: PKT001'],
            'nama_paket'       => ['label' => 'Nama Paket',        'type' => 'text',   'required' => true, 'maxlength' => 100],
            'harga_paket'      => ['label' => 'Harga (Rp)',        'type' => 'number', 'required' => true, 'min' => 0, 'step' => '0.01'],
            'jumlah_pertemuan' => ['label' => 'Jumlah Pertemuan',  'type' => 'number', 'required' => true, 'min' => 1],
            'tingkat_kelas'    => ['label' => 'Tingkat Kelas (1-6)','type' => 'number','required' => true, 'min' => 1, 'max' => 6],
        ],
        'list_sql' => 'SELECT * FROM paket_belajar ORDER BY id_paket',
        'list_columns' => ['id_paket' => 'ID', 'nama_paket' => 'Nama', 'harga_paket' => 'Harga',
                           'jumlah_pertemuan' => 'Pertemuan', 'tingkat_kelas' => 'Tingkat'],
    ],

    'pendaftaran' => [
        'label' => 'Pendaftaran', 'desc' => 'Pendaftaran siswa ke paket',
        'pk' => ['id_pendaftaran'],
        'fields' => [
            'id_pendaftaran' => ['label' => 'ID Pendaftaran', 'type' => 'text',   'required' => true, 'maxlength' => 12, 'placeholder' => 'Contoh: REG20[00-99]001'],
            'id_siswa'       => ['label' => 'Siswa',          'type' => 'select', 'required' => true,
                                 'ref' => ['table' => 'siswa', 'value' => 'id_siswa',
                                           'label' => "id_siswa || ' - ' || nama_siswa"]],
            'id_paket'       => ['label' => 'Paket',          'type' => 'select', 'required' => true,
                                 'ref' => ['table' => 'paket_belajar', 'value' => 'id_paket',
                                           'label' => "id_paket || ' - ' || nama_paket"]],
            'tanggal_daftar' => ['label' => 'Tanggal Daftar', 'type' => 'date',   'required' => true, 'default' => 'today'],
            'status_aktif'   => ['label' => 'Status Aktif',   'type' => 'enum',   'required' => true,
                                 'values' => ['Pending','Aktif','Selesai','Non-Aktif'], 'default' => 'Pending'],
        ],
        'list_sql' => 'SELECT d.id_pendaftaran, d.id_siswa, s.nama_siswa,
                              d.id_paket, p.nama_paket, d.tanggal_daftar, d.status_aktif
                       FROM pendaftaran d
                       JOIN siswa s ON s.id_siswa = d.id_siswa
                       JOIN paket_belajar p ON p.id_paket = d.id_paket
                       ORDER BY d.id_pendaftaran',
        'list_columns' => ['id_pendaftaran' => 'ID Daftar', 'id_siswa' => 'ID Siswa',
                           'nama_siswa' => 'Siswa', 'nama_paket' => 'Paket',
                           'tanggal_daftar' => 'Tgl Daftar', 'status_aktif' => 'Status'],
    ],

    'pembayaran' => [
        'label' => 'Pembayaran', 'desc' => 'Pembayaran pendaftaran',
        'pk' => ['id_pembayaran'],
        'fields' => [
            'id_pembayaran'     => ['label' => 'ID Pembayaran', 'type' => 'text',   'required' => true, 'maxlength' => 12, 'placeholder' => 'Contoh: BYR001'],
            'id_pendaftaran'    => ['label' => 'Pendaftaran',   'type' => 'select', 'required' => true,
                                    'ref' => ['table' => 'pendaftaran', 'value' => 'id_pendaftaran',
                                              'label' => "id_pendaftaran || ' - ' || id_siswa"]],
            'tanggal_bayar'     => ['label' => 'Tanggal Bayar', 'type' => 'date',   'required' => true, 'default' => 'today'],
            'jumlah_bayar'      => ['label' => 'Jumlah (Rp)',   'type' => 'number', 'required' => true, 'min' => 1, 'step' => '0.01'],
            'status_verifikasi' => ['label' => 'Status Verifikasi', 'type' => 'enum', 'required' => true,
                                    'values' => ['Menunggu','Terverifikasi','Ditolak'], 'default' => 'Menunggu'],
        ],
        'list_sql' => 'SELECT b.id_pembayaran, b.id_pendaftaran, s.nama_siswa,
                              b.tanggal_bayar, b.jumlah_bayar, b.status_verifikasi
                       FROM pembayaran b
                       JOIN pendaftaran d ON d.id_pendaftaran = b.id_pendaftaran
                       JOIN siswa s ON s.id_siswa = d.id_siswa
                       ORDER BY b.id_pembayaran',
        'list_columns' => ['id_pembayaran' => 'ID Bayar', 'id_pendaftaran' => 'ID Daftar',
                           'nama_siswa' => 'Siswa', 'tanggal_bayar' => 'Tgl Bayar',
                           'jumlah_bayar' => 'Jumlah', 'status_verifikasi' => 'Status'],
    ],

    'kelas' => [
        'label' => 'Kelas', 'desc' => 'Kelas yang diajar pengajar',
        'pk' => ['id_kelas'],
        'fields' => [
            'id_kelas'    => ['label' => 'ID Kelas',    'type' => 'text',   'required' => true, 'maxlength' => 10, 'placeholder' => 'Contoh: KLS001'],
            'id_pengajar' => ['label' => 'Pengajar',    'type' => 'select', 'required' => true,
                              'ref' => ['table' => 'pengajar', 'value' => 'id_pengajar',
                                        'label' => "id_pengajar || ' - ' || nama_pengajar"]],
            'nama_kelas'  => ['label' => 'Nama Kelas',  'type' => 'text',   'required' => true, 'maxlength' => 50],
            'jadwal_hari' => ['label' => 'Hari',        'type' => 'enum',   'required' => true,
                              'values' => ['Senin','Selasa','Rabu','Kamis','Jumat','Sabtu']],
            'jam_mulai'   => ['label' => 'Jam Mulai',   'type' => 'text',   'required' => true, 'maxlength' => 8],
        ],
        'list_sql' => 'SELECT k.id_kelas, k.nama_kelas, k.id_pengajar, p.nama_pengajar,
                              k.jadwal_hari, k.jam_mulai
                       FROM kelas k JOIN pengajar p ON p.id_pengajar = k.id_pengajar
                       ORDER BY k.id_kelas',
        'list_columns' => ['id_kelas' => 'ID', 'nama_kelas' => 'Nama Kelas',
                           'nama_pengajar' => 'Pengajar',
                           'jadwal_hari' => 'Hari', 'jam_mulai' => 'Jam'],
    ],

    'presensi_siswa' => [
        'label' => 'Presensi Siswa', 'desc' => 'Kehadiran siswa per pertemuan',
        'pk' => ['id_kelas', 'id_siswa', 'tanggal_pertemuan'],
        'fields' => [
            'id_kelas'          => ['label' => 'Kelas', 'type' => 'select', 'required' => true,
                                    'ref' => ['table' => 'kelas', 'value' => 'id_kelas',
                                              'label' => "id_kelas || ' - ' || nama_kelas"]],
            'id_siswa'          => ['label' => 'Siswa', 'type' => 'select', 'required' => true,
                                    'ref' => ['table' => 'siswa', 'value' => 'id_siswa',
                                              'label' => "id_siswa || ' - ' || nama_siswa"]],
            'tanggal_pertemuan' => ['label' => 'Tanggal Pertemuan', 'type' => 'date', 'required' => true],
            'status_kehadiran'  => ['label' => 'Status Kehadiran',  'type' => 'enum', 'required' => true,
                                    'values' => ['Hadir','Izin','Sakit','Alpha']],
        ],
        'list_sql' => 'SELECT ps.id_kelas, k.nama_kelas, ps.id_siswa, s.nama_siswa,
                              ps.tanggal_pertemuan, ps.status_kehadiran
                       FROM presensi_siswa ps
                       JOIN kelas k ON k.id_kelas = ps.id_kelas
                       JOIN siswa s ON s.id_siswa = ps.id_siswa
                       ORDER BY ps.id_kelas, ps.id_siswa, ps.tanggal_pertemuan',
        'list_columns' => ['id_kelas' => 'ID Kelas', 'nama_kelas' => 'Kelas',
                           'nama_siswa' => 'Siswa', 'tanggal_pertemuan' => 'Tanggal',
                           'status_kehadiran' => 'Status'],
    ],

    'progres_siswa' => [
        'label' => 'Progres Siswa', 'desc' => 'Catatan progres siswa di kelas',
        'pk' => ['id_kelas', 'id_siswa'],
        'fields' => [
            'id_kelas'        => ['label' => 'Kelas', 'type' => 'select', 'required' => true,
                                  'ref' => ['table' => 'kelas', 'value' => 'id_kelas',
                                            'label' => "id_kelas || ' - ' || nama_kelas"]],
            'id_siswa'        => ['label' => 'Siswa', 'type' => 'select', 'required' => true,
                                  'ref' => ['table' => 'siswa', 'value' => 'id_siswa',
                                            'label' => "id_siswa || ' - ' || nama_siswa"]],
            'catatan_progres' => ['label' => 'Catatan Progres', 'type' => 'textarea', 'required' => false],
        ],
        'list_sql' => 'SELECT pr.id_kelas, k.nama_kelas, pr.id_siswa, s.nama_siswa, pr.catatan_progres
                       FROM progres_siswa pr
                       JOIN kelas k ON k.id_kelas = pr.id_kelas
                       JOIN siswa s ON s.id_siswa = pr.id_siswa
                       ORDER BY pr.id_kelas, pr.id_siswa',
        'list_columns' => ['id_kelas' => 'ID Kelas', 'nama_kelas' => 'Kelas',
                           'nama_siswa' => 'Siswa', 'catatan_progres' => 'Catatan'],
    ],

    'modul_matematika' => [
        'label' => 'Modul Matematika', 'desc' => 'Modul materi matematika',
        'pk' => ['kode_modul'],
        'fields' => [
            'kode_modul'   => ['label' => 'Kode Modul',   'type' => 'text', 'required' => true, 'maxlength' => 10, 'placeholder' => 'Contoh: MDL-SD[1-6]-01'],
            'judul_modul'  => ['label' => 'Judul Modul',  'type' => 'text', 'required' => true, 'maxlength' => 100],
            'topik_materi' => ['label' => 'Topik Materi', 'type' => 'text', 'required' => true, 'maxlength' => 150],
        ],
        'list_sql' => 'SELECT * FROM modul_matematika ORDER BY kode_modul',
        'list_columns' => ['kode_modul' => 'Kode', 'judul_modul' => 'Judul', 'topik_materi' => 'Topik'],
    ],

    'evaluasi_modul' => [
        'label' => 'Evaluasi Modul', 'desc' => 'Hasil evaluasi modul per siswa',
        'pk' => ['id_siswa', 'kode_modul'],
        'fields' => [
            'id_siswa'         => ['label' => 'Siswa', 'type' => 'select', 'required' => true,
                                   'ref' => ['table' => 'siswa', 'value' => 'id_siswa',
                                             'label' => "id_siswa || ' - ' || nama_siswa"]],
            'kode_modul'       => ['label' => 'Modul', 'type' => 'select', 'required' => true,
                                   'ref' => ['table' => 'modul_matematika', 'value' => 'kode_modul',
                                             'label' => "kode_modul || ' - ' || judul_modul"]],
            'tanggal_evaluasi' => ['label' => 'Tanggal Evaluasi', 'type' => 'date',   'required' => true, 'default' => 'today'],
            'skor_nilai'       => ['label' => 'Skor Nilai (0-100)', 'type' => 'number', 'required' => true,
                                   'min' => 0, 'max' => 100, 'step' => '0.01'],
        ],
        'list_sql' => 'SELECT em.id_siswa, s.nama_siswa, em.kode_modul, m.judul_modul,
                              em.tanggal_evaluasi, em.skor_nilai
                       FROM evaluasi_modul em
                       JOIN siswa s ON s.id_siswa = em.id_siswa
                       JOIN modul_matematika m ON m.kode_modul = em.kode_modul
                       ORDER BY em.id_siswa, em.kode_modul',
        'list_columns' => ['id_siswa' => 'ID Siswa', 'nama_siswa' => 'Siswa',
                           'judul_modul' => 'Modul', 'tanggal_evaluasi' => 'Tgl Evaluasi',
                           'skor_nilai' => 'Skor'],
    ],
];

function tbl(string $name): ?array {
    global $TABLES;
    return $TABLES[$name] ?? null;
}

function valid_table(string $name): bool {
    global $TABLES;
    return isset($TABLES[$name]);
}

/** Ambil nilai PK dari $_GET (key_<col>) untuk tabel tsb. Null jika tidak lengkap. */
function get_pk_values(string $table): ?array {
    $t = tbl($table);
    $vals = [];
    foreach ($t['pk'] as $col) {
        $k = 'key_' . $col;
        if (!isset($_GET[$k])) return null;
        $vals[$col] = $_GET[$k];
    }
    return $vals;
}

/** Bangun array ['key_<col>' => value] untuk dipakai di query string. */
function build_pk_params(string $table, array $row): array {
    $t = tbl($table);
    $params = [];
    foreach ($t['pk'] as $col) {
        $params['key_' . $col] = $row[$col];
    }
    return $params;
}

/** Ambil opsi dropdown FK (dengan filter opsional). */
function fetch_dropdown(array $ref): array {
    global $conn;
    $where = !empty($ref['where']) ? ' WHERE ' . $ref['where'] : '';
    $sql = "SELECT {$ref['value']} AS v, {$ref['label']} AS l
            FROM {$ref['table']}$where
            ORDER BY 1";
    $res = @pg_query($conn, $sql);
    if (!$res) return [];
    $rows = [];
    while ($r = pg_fetch_assoc($res)) $rows[] = $r;
    return $rows;
}

/** Render satu field form. */
function render_field(string $name, array $f, $value = null, bool $is_pk = false, bool $is_edit = false): string {
    $label = htmlspecialchars($f['label']);
    $req   = !empty($f['required']) ? ' required' : '';

    // PK saat edit → readonly + hidden
    if ($is_edit && $is_pk) {
        $val = htmlspecialchars((string) $value);
        return "<label>{$label}<br><strong>{$val}</strong>"
             . "<input type='hidden' name='{$name}' value='{$val}'></label>";
    }

    // date → jika default 'today' atau value 'today', isi dengan tanggal hari ini
    if ($f['type'] === 'date') {
        if ($value === 'today' || ($value === null && ($f['default'] ?? null) === 'today')) {
            $value = date('Y-m-d');
        }
        $val = htmlspecialchars((string) $value);
        return "<label>{$label}<br><input type='date' name='{$name}' value='{$val}'{$req}></label>";
    }

    // FK dropdown
    if ($f['type'] === 'select') {
        $opts = "<option value=''>-- Pilih --</option>";
        foreach (fetch_dropdown($f['ref']) as $r) {
            $sel = (string) $r['v'] === (string) $value ? ' selected' : '';
            $opts .= "<option value='" . htmlspecialchars($r['v']) . "'{$sel}>"
                   . htmlspecialchars($r['l']) . "</option>";
        }
        return "<label>{$label}<br><select name='{$name}'{$req}>{$opts}</select></label>";
    }

    // ENUM dropdown
    if ($f['type'] === 'enum') {
        $opts = "<option value=''>-- Pilih --</option>";
        foreach ($f['values'] as $v) {
            $sel = $v === $value ? ' selected' : '';
            $opts .= "<option value='" . htmlspecialchars($v) . "'{$sel}>"
                   . htmlspecialchars($v) . "</option>";
        }
        return "<label>{$label}<br><select name='{$name}'{$req}>{$opts}</select></label>";
    }

    // textarea
    if ($f['type'] === 'textarea') {
        $val = htmlspecialchars((string) $value);
        return "<label>{$label}<br><textarea name='{$name}'{$req}>{$val}</textarea></label>";
    }

    // text / number / dst
    $val = htmlspecialchars((string) $value);
    $extra = '';
    if (isset($f['min']))         $extra .= " min='{$f['min']}'";
    if (isset($f['max']))         $extra .= " max='{$f['max']}'";
    if (isset($f['maxlength']))   $extra .= " maxlength='{$f['maxlength']}'";
    if (isset($f['step']))        $extra .= " step='{$f['step']}'";
    
    // Tambahkan baris ini untuk placeholder:
    if (isset($f['placeholder'])) $extra .= " placeholder='" . htmlspecialchars($f['placeholder']) . "'";

    return "<label>{$label}<br><input type='{$f['type']}' name='{$name}' value='{$val}'{$req}{$extra}></label>";
}