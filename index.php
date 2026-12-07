
<?php
// Menentukan lokasi file data siswa.
$file = __DIR__ . '/data_siswa.json';

// Membuat file JSON jika belum tersedia.
if (!file_exists($file)) {
    file_put_contents($file, json_encode([]));
}

// Mengambil data siswa dari file JSON.
$data = json_decode(file_get_contents($file), true) ?: [];

// Membuat fungsi untuk mengamankan teks.
function e($teks) {
    return htmlspecialchars((string) $teks, ENT_QUOTES, 'UTF-8');
}

// Menyiapkan pesan kesalahan.
$error = '';

// Memeriksa pengiriman formulir.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Mengambil data dari formulir.
    $nama = trim($_POST['nama'] ?? '');
    $mtk = $_POST['mtk'] ?? '';
    $bahasa = $_POST['bahasa'] ?? '';
    $ipa = $_POST['ipa'] ?? '';

    // Memeriksa kelengkapan dan batas nilai.
    $valid = $nama !== '' &&
        $mtk !== '' && $bahasa !== '' && $ipa !== '' &&
        is_numeric($mtk) && is_numeric($bahasa) && is_numeric($ipa) &&
        $mtk >= 0 && $mtk <= 100 &&
        $bahasa >= 0 && $bahasa <= 100 &&
        $ipa >= 0 && $ipa <= 100;

    // Memproses data jika input benar.
    if ($valid) {

        // Menghitung total dan rata-rata nilai.
        $total = (float) $mtk + (float) $bahasa + (float) $ipa;
        $rata = round($total / 3, 2);

        // Menentukan status kelulusan.
        $status = $rata >= 70 ? 'Lulus' : 'Tidak Lulus';

        // Menambahkan data siswa.
        $data[] = [
            'id' => uniqid(),
            'nama' => $nama,
            'mtk' => (float) $mtk,
            'bahasa' => (float) $bahasa,
            'ipa' => (float) $ipa,
            'total' => $total,
            'rata' => $rata,
            'status' => $status
        ];

        // Menyimpan data ke file JSON.
        $tersimpan = file_put_contents(
            $file,
            json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE),
            LOCK_EX
        );

        // Kembali ke halaman utama jika berhasil.
        if ($tersimpan !== false) {
            header('Location: index.php');
            exit;
        }

        // Menampilkan pesan jika penyimpanan gagal.
        $error = 'Data gagal disimpan. Periksa izin folder.';
    } else {

        // Menampilkan pesan jika input tidak sesuai.
        $error = 'Lengkapi nama dan masukkan nilai antara 0 sampai 100.';
    }
}

// Menghitung jumlah siswa dan mengambil nilai rata-rata.
$jumlah = count($data);
$semuaRata = array_column($data, 'rata');

// Menentukan nilai rata-rata tertinggi dan terendah.
$tertinggi = $jumlah > 0 ? max($semuaRata) : 0;
$terendah = $jumlah > 0 ? min($semuaRata) : 0;
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <!-- Mengatur karakter dan ukuran halaman. -->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Memberikan judul halaman. -->
    <title>Pengolahan Nilai Siswa</title>

    <style>
        /* Mengatur dasar halaman dan warna website. */
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: Arial, sans-serif;
            background: #F8FAFC;
            color: #1E293B;
            padding: 25px 15px;
        }

        .container { max-width: 1100px; margin: auto; }

        /* Mengatur header, panel, dan kartu statistik. */
        header, .panel, .stat {
            background: white;
            border: 1px solid #E2E8F0;
            border-radius: 10px;
            padding: 22px;
            margin-bottom: 20px;
        }

        header { text-align: center; }
        header h2, .stat h3 { color: #1D4ED8; }
        header h2 { margin-bottom: 8px; }
        header p, .stat p { color: #64748B; font-size: 14px; }

        /* Mengatur statistik dan formulir. */
        .stats, .form-grid {
            display: grid;
            gap: 15px;
        }

        .stats { grid-template-columns: repeat(3, 1fr); }
        .form-grid { grid-template-columns: repeat(2, 1fr); }

        .stat h3 { font-size: 25px; margin-top: 8px; }

        /* Mengatur jarak judul panel dari isi formulir dan tabel. */
        .panel h3 { margin-bottom: 24px; }

        /* Mengatur label dan kotak input. */
        label {
            display: block;
            font-size: 13px;
            font-weight: bold;
            margin-bottom: 8px;
        }

        input {
            width: 100%;
            padding: 11px;
            border: 1px solid #CBD5E1;
            border-radius: 7px;
            outline: none;
        }

        input:focus { border-color: #2563EB; }

        /* Mengatur tombol dan tautan kembali. */
        button, .back {
            display: inline-block;
            background: #1D4ED8;
            color: white;
            border: none;
            padding: 11px 18px;
            border-radius: 7px;
            text-decoration: none;
            cursor: pointer;
            margin-top: 16px;
            font-size: 14px;
        }

        button:hover, .back:hover { background: #1E40AF; }

        /* Mengatur tabel dan judul kolom. */
        .table-wrap { overflow-x: auto; }

        table {
            width: 100%;
            min-width: 700px;
            border-collapse: collapse;
            font-size: 13px;
        }

        th, td {
            padding: 12px 10px;
            text-align: center;
            border-bottom: 1px solid #E2E8F0;
        }

        th { background: #EFF6FF; color: #1D4ED8; }

        /* Mengatur status kelulusan dan tautan detail. */
        .lulus, .tidak { font-weight: bold; }
        .lulus { color: #15803D; }
        .tidak, .error { color: #DC2626; }

        .detail-link {
            color: #1D4ED8;
            font-weight: bold;
            text-decoration: none;
        }

        .error { font-size: 13px; margin-top: 12px; }

        /* Menyesuaikan tampilan pada layar kecil. */
        @media (max-width: 600px) {
            .stats, .form-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>

<body>
    <!-- Membungkus seluruh konten halaman. -->
    <div class="container">

        <!-- Menampilkan judul website. -->
        <header>
            <h2>Pengolahan Nilai Siswa</h2>
            <p>Sistem Informasi Pengelolaan Nilai Siswa</p>
        </header>

        <!-- Menampilkan statistik siswa. -->
        <div class="stats">
            <div class="stat">
                <p>Jumlah Siswa</p>
                <h3><?= $jumlah ?></h3>
            </div>

            <div class="stat">
                <p>Nilai Tertinggi</p>
                <h3><?= $jumlah > 0 ? number_format($tertinggi, 2) : '-' ?></h3>
            </div>

            <div class="stat">
                <p>Nilai Terendah</p>
                <h3><?= $jumlah > 0 ? number_format($terendah, 2) : '-' ?></h3>
            </div>
        </div>

        <!-- Menampilkan formulir input data siswa. -->
        <div class="panel">
            <h3>Tambah Data Siswa</h3>

            <form method="POST">
                <div class="form-grid">

                    <!-- Input nama siswa. -->
                    <div>
                        <label for="nama">Nama Siswa</label>
                        <input type="text" id="nama" name="nama"
                            placeholder="Masukkan nama siswa" required>
                    </div>

                    <!-- Input nilai Matematika. -->
                    <div>
                        <label for="mtk">Nilai Matematika</label>
                        <input type="number" id="mtk" name="mtk"
                            min="0" max="100" step="any" required>
                    </div>

                    <!-- Input nilai Bahasa. -->
                    <div>
                        <label for="bahasa">Nilai Bahasa</label>
                        <input type="number" id="bahasa" name="bahasa"
                            min="0" max="100" step="any" required>
                    </div>

                    <!-- Input nilai IPA. -->
                    <div>
                        <label for="ipa">Nilai IPA</label>
                        <input type="number" id="ipa" name="ipa"
                            min="0" max="100" step="any" required>
                    </div>

                </div>

                <!-- Tombol menyimpan data siswa. -->
                <button type="submit">+ Tambah Data</button>
            </form>

            <!-- Menampilkan pesan kesalahan jika ada. -->
            <?php if ($error): ?>
                <p class="error"><?= e($error) ?></p>
            <?php endif; ?>
        </div>

        <!-- Menampilkan daftar nilai siswa. -->
        <div class="panel">
            <h3>Daftar Nilai Siswa</h3>

            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama</th>
                            <th>Matematika</th>
                            <th>Bahasa</th>
                            <th>IPA</th>
                            <th>Total</th>
                            <th>Rata-rata</th>
                            <th>Keterangan</th>
                            <th>Detail</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php if ($jumlah > 0): ?>
                            <?php foreach ($data as $i => $siswa): ?>
                                <tr>
                                    <td><?= $i + 1 ?></td>
                                    <td><?= e($siswa['nama']) ?></td>
                                    <td><?= e($siswa['mtk']) ?></td>
                                    <td><?= e($siswa['bahasa']) ?></td>
                                    <td><?= e($siswa['ipa']) ?></td>
                                    <td><?= e($siswa['total']) ?></td>
                                    <td><?= number_format($siswa['rata'], 2) ?></td>
                                    <td class="<?= $siswa['status'] === 'Lulus' ? 'lulus' : 'tidak' ?>">
                                        <?= e($siswa['status']) ?>
                                    </td>
                                    <td>
                                        <a class="detail-link"
                                           href="detail.php?id=<?= urlencode($siswa['id']) ?>">
                                            Detail
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="9">Belum ada data siswa.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</body>
</html>
