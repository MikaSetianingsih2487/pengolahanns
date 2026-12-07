
<?php
// Menentukan lokasi file data siswa.
$file = __DIR__ . '/data_siswa.json';

// Memeriksa ketersediaan file data.
if (!file_exists($file)) {
    die('Data siswa belum tersedia.');
}

// Mengambil data siswa dari file JSON.
$data = json_decode(file_get_contents($file), true) ?: [];

// Membuat fungsi untuk mengamankan teks.
function e($teks) {
    return htmlspecialchars((string) $teks, ENT_QUOTES, 'UTF-8');
}

// Mengambil ID siswa dari alamat halaman.
$id = $_GET['id'] ?? '';

// Menyiapkan data detail siswa.
$detail = null;

// Mencari data siswa berdasarkan ID.
foreach ($data as $siswa) {
    if ($siswa['id'] === $id) {
        $detail = $siswa;
        break;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <!-- Mengatur karakter dan ukuran halaman. -->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Memberikan judul halaman. -->
    <title>Detail Nilai Siswa</title>

    <style>
        /* Mengatur dasar halaman. */
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: Arial, sans-serif;
            background: #F8FAFC;
            color: #1E293B;
            padding: 30px 16px;
        }

        .container { max-width: 850px; margin: auto; }

        /* Mengatur header dan panel. */
        header, .panel {
            background: white;
            border: 1px solid #E2E8F0;
            border-radius: 10px;
            padding: 22px;
            margin-bottom: 20px;
        }

        header { text-align: center; }
        header h2 { color: #1D4ED8; margin-bottom: 8px; }
        header p { color: #64748B; font-size: 14px; }

        /* Mengatur nama siswa. */
        .nama-siswa { font-size: 20px; margin-bottom: 20px; }

        /* Mengatur tabel detail. */
        .table-wrap { overflow-x: auto; }

        table {
            width: 100%;
            min-width: 600px;
            border-collapse: collapse;
            font-size: 14px;
        }

        th, td {
            padding: 13px 10px;
            text-align: center;
            border-bottom: 1px solid #E2E8F0;
        }

        th { background: #EFF6FF; color: #1D4ED8; }

        /* Mengatur status kelulusan. */
        .lulus, .tidak { font-weight: bold; }
        .lulus { color: #15803D; }
        .tidak, .not-found { color: #DC2626; }

        /* Mengatur tombol kembali. */
        .back {
            display: inline-block;
            background: #1D4ED8;
            color: white;
            padding: 11px 18px;
            border-radius: 7px;
            text-decoration: none;
            margin-top: 20px;
        }

        .back:hover { background: #1E40AF; }

        /* Menyesuaikan tampilan layar kecil. */
        @media (max-width: 600px) {
            body { padding: 16px 10px; }
        }
    </style>
</head>

<body>
    <!-- Membungkus seluruh konten halaman. -->
    <div class="container">

        <!-- Menampilkan judul halaman detail. -->
        <header>
            <h2>Detail Nilai Siswa</h2>
            <p>Informasi hasil penilaian siswa</p>
        </header>

        <!-- Menampilkan informasi siswa. -->
        <div class="panel">

            <?php if ($detail): ?>

                <!-- Menampilkan nama siswa. -->
                <h3 class="nama-siswa"><?= e($detail['nama']) ?></h3>

                <!-- Menampilkan rincian nilai siswa. -->
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>Nama</th>
                                <th>Matematika</th>
                                <th>Bahasa</th>
                                <th>IPA</th>
                                <th>Total</th>
                                <th>Rata-rata</th>
                                <th>Keterangan</th>
                            </tr>
                        </thead>

                        <tbody>
                            <tr>
                                <td><?= e($detail['nama']) ?></td>
                                <td><?= e($detail['mtk']) ?></td>
                                <td><?= e($detail['bahasa']) ?></td>
                                <td><?= e($detail['ipa']) ?></td>
                                <td><?= e($detail['total']) ?></td>
                                <td><?= number_format($detail['rata'], 2) ?></td>
                                <td class="<?= $detail['status'] === 'Lulus' ? 'lulus' : 'tidak' ?>">
                                    <?= e($detail['status']) ?>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

            <?php else: ?>

                <!-- Menampilkan pesan jika siswa tidak ditemukan. -->
                <p class="not-found">Data siswa tidak ditemukan.</p>

            <?php endif; ?>

            <!-- Tombol kembali ke halaman utama. -->
            <a href="index.php" class="back">Kembali</a>

        </div>
    </div>
</body>
</html>
