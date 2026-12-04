
<?php
session_start();

if (!isset($_SESSION['admin_login'])) {
    header("Location: login.php");
    exit;
}

require_once "../config/koneksi.php";

// Proses perubahan status surat
if (isset($_POST['simpan_status'])) {

    $id = (int) $_POST['id'];
    $status = $_POST['status'];
    $nomor = trim($_POST['nomor_surat']);

    $valid = ['Menunggu', 'Diproses', 'Selesai', 'Ditolak'];

    if (in_array($status, $valid, true)) {

        // Membuat nomor surat otomatis jika status Selesai
        if ($status === 'Selesai' && $nomor === '') {
            $nomor = "ES/" . date("Y") . "/" .
                str_pad($id, 3, "0", STR_PAD_LEFT);
        }

        $stmt = mysqli_prepare(
            $koneksi,
            "UPDATE surat SET status = ?, nomor_surat = ? WHERE id = ?"
        );

        mysqli_stmt_bind_param($stmt, "ssi", $status, $nomor, $id);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
    }

    header("Location: data_surat.php");
    exit;
}

// Mengambil seluruh data surat
$result = mysqli_query(
    $koneksi,
    "SELECT * FROM surat ORDER BY id DESC"
);

if (!$result) {
    die("Kesalahan mengambil data: " . mysqli_error($koneksi));
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Surat - E-Surat Sekolah</title>

    <link rel="stylesheet" href="../css/style.css">

    <style>
        .table-container {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
        }

        th, td {
            padding: 12px;
            border: 1px solid #dce6ed;
            text-align: left;
            font-size: 14px;
        }

        th {
            background: #dceefa;
            color: #24577a;
        }

        tr:nth-child(even) {
            background: #f7fbfe;
        }

        td form {
            display: flex;
            flex-direction: column;
            gap: 7px;
            min-width: 140px;
        }

        td input,
        td select {
            padding: 8px;
            border: 1px solid #cbdce8;
            border-radius: 5px;
            width: 100%;
        }

        td button {
            padding: 8px;
            border: none;
            border-radius: 5px;
            background: #4b9bd3;
            color: white;
            cursor: pointer;
        }

        td button:hover {
            background: #3185c1;
        }

        .btn-cetak {
            display: inline-block;
            margin-top: 8px;
            padding: 8px 12px;
            background: #d5e9f7;
            color: #24577a;
            text-decoration: none;
            border-radius: 5px;
            font-size: 13px;
        }

        .btn-cetak:hover {
            background: #b9dcf2;
        }

        .status-selesai {
            color: #218653;
            font-weight: bold;
        }

        .status-menunggu {
            color: #b7791f;
            font-weight: bold;
        }

        .status-diproses {
            color: #2875b5;
            font-weight: bold;
        }

        .status-ditolak {
            color: #c0392b;
            font-weight: bold;
        }

        .btn-cetak {
    display: inline-block;
    margin-top: 8px;
    padding: 10px 15px;
    background: #4b9bd3;
    color: white;
    text-decoration: none;
    border-radius: 5px;
    font-size: 13px;
}

.btn-cetak:hover {
    background: #3185c1;
}
    </style>
</head>

<body>

<div class="sidebar">
    <h2>E-SURAT</h2>
    <p>Sistem Pembuatan Surat Sekolah</p>

    <a href="dashboard.php">Dashboard</a>
    <a class="active" href="data_surat.php">Data Surat</a>
    <a class="logout-menu" href="logout.php">Logout</a>
</div>

<div class="main-content">

    <div class="topbar">
        <h2>Data Pembuatan Surat</h2>
        <span>Administrator</span>
    </div>

    <div class="content-box">

        <h3>Daftar Surat Siswa</h3>

        <div class="table-container">

            <table>
                <tr>
                    <th>No</th>
                    <th>Nama Siswa</th>
                    <th>Jenis Surat</th>
                    <th>Tujuan</th>
                    <th>Nomor Surat</th>
                    <th>Status</th>
                    <th>Pengaturan</th>
                </tr>

                <?php if (mysqli_num_rows($result) > 0): ?>

                    <?php $no = 1; ?>

                    <?php while ($data = mysqli_fetch_assoc($result)): ?>

                        <tr>
                            <td><?= $no++; ?></td>

                            <td>
                                <?= htmlspecialchars($data['nama']); ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($data['jenis_surat']); ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($data['tujuan']); ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($data['nomor_surat'] ?? '-'); ?>
                            </td>

                            <td>
                                <?php
                                $kelas_status = '';

                                if ($data['status'] === 'Selesai') {
                                    $kelas_status = 'status-selesai';
                                } elseif ($data['status'] === 'Menunggu') {
                                    $kelas_status = 'status-menunggu';
                                } elseif ($data['status'] === 'Diproses') {
                                    $kelas_status = 'status-diproses';
                                } elseif ($data['status'] === 'Ditolak') {
                                    $kelas_status = 'status-ditolak';
                                }
                                ?>

                                <span class="<?= $kelas_status; ?>">
                                    <?= htmlspecialchars($data['status']); ?>
                                </span>
                            </td>

                            <td>

                                <!-- Form ubah status -->
                                <form method="POST">

                                    <input
                                        type="hidden"
                                        name="id"
                                        value="<?= (int)$data['id']; ?>"
                                    >

                                    <input
                                        type="text"
                                        name="nomor_surat"
                                        placeholder="Nomor surat"
                                        value="<?= htmlspecialchars($data['nomor_surat'] ?? ''); ?>"
                                    >

                                    <select name="status" required>
                                        <?php foreach (
                                            ['Menunggu', 'Diproses', 'Selesai', 'Ditolak']
                                            as $pilihan
                                        ): ?>

                                            <option
                                                value="<?= $pilihan; ?>"
                                                <?= $data['status'] === $pilihan ? 'selected' : ''; ?>
                                            >
                                                <?= $pilihan; ?>
                                            </option>

                                        <?php endforeach; ?>
                                    </select>

                                    <button
                                        type="submit"
                                        name="simpan_status"
                                    >
                                        Simpan Status
                                    </button>

                                </form>

                                <!-- Tombol cetak hanya muncul jika Selesai -->
                                <?php if (trim($data['status']) == 'Selesai'): ?>

    <a
        href="cetak.php?id=<?= (int)$data['id']; ?>"
        target="_blank"
        class="btn-cetak"
    >
        Cetak Surat
    </a>

<?php else: ?>

    <span style="color:gray; font-size:12px;">
        Belum bisa dicetak
    </span>

<?php endif; ?>

                            </td>
                        </tr>

                    <?php endwhile; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="7" style="text-align:center;">
                            Belum ada data surat.
                        </td>
                    </tr>

                <?php endif; ?>

            </table>

        </div>
    </div>
</div>

</body>
</html>
