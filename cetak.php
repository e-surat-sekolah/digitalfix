
<?php
session_start();

if (!isset($_SESSION['admin_login'])) {
    header("Location: login.php");
    exit;
}

require_once "../config/koneksi.php";

// Memeriksa ID surat
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("ID surat tidak valid.");
}

$id = (int) $_GET['id'];

// Mengambil data surat yang sudah selesai
$stmt = mysqli_prepare(
    $koneksi,
    "SELECT * FROM surat WHERE id = ? AND status = 'Selesai'"
);

mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$data = mysqli_fetch_assoc($result);

mysqli_stmt_close($stmt);

if (!$data) {
    die("Data surat tidak ditemukan atau belum selesai.");
}

// Mengamankan data
function aman($nilai) {
    return htmlspecialchars($nilai ?? '', ENT_QUOTES, 'UTF-8');
}

// Format tanggal
$tanggal = !empty($data['tanggal_surat'])
    ? date('d-m-Y', strtotime($data['tanggal_surat']))
    : date('d-m-Y');
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Cetak Surat - E-Surat Sekolah</title>

<style>

* {
    box-sizing: border-box;
}

body {
    margin: 0;
    padding: 25px;
    background: #eaf4fb;
    font-family: Arial, sans-serif;
    color: #222;
}

/* Tombol */
.tombol {
    max-width: 800px;
    margin: 0 auto 20px;
    display: flex;
    justify-content: space-between;
}

.btn {
    padding: 10px 18px;
    border: none;
    border-radius: 5px;
    text-decoration: none;
    font-size: 14px;
    cursor: pointer;
}

.btn-kembali {
    background: #d5e9f7;
    color: #24577a;
}

.btn-cetak {
    background: #4b9bd3;
    color: white;
}

.btn-cetak:hover {
    background: #3185c1;
}

/* Kertas surat */
.surat {
    width: 100%;
    max-width: 800px;
    min-height: 1050px;
    padding: 55px 65px;
    margin: auto;
    background: white;
    border: 1px solid #ddd;
}

/* Kop surat */
.kop-surat {
    text-align: center;
}

.kop-surat h2 {
    font-size: 22px;
    margin: 0 0 8px;
}

.kop-surat p {
    margin: 4px 0;
    font-size: 13px;
}

.garis {
    border: 1px solid black;
    margin-top: 15px;
}

/* Judul */
.judul {
    text-align: center;
    margin: 30px 0;
}

.judul h3 {
    margin-bottom: 5px;
    text-decoration: underline;
    font-size: 17px;
}

.judul p {
    margin-top: 5px;
    font-size: 14px;
}

/* Isi surat */
.isi {
    font-size: 14px;
    line-height: 1.8;
    text-align: justify;
}

table {
    width: 100%;
    margin: 20px 0;
    font-size: 14px;
    line-height: 1.8;
}

td {
    padding: 3px;
    vertical-align: top;
}

td:first-child {
    width: 190px;
}

/* Tanda tangan */
.ttd {
    width: 250px;
    margin: 55px 0 0 auto;
    text-align: center;
    font-size: 14px;
    line-height: 1.5;
}

/* Pengaturan cetak */
@media print {

    body {
        padding: 0;
        background: white;
    }

    .tombol {
        display: none;
    }

    .surat {
        width: 100%;
        max-width: none;
        min-height: auto;
        padding: 0;
        border: none;
        margin: 0;
    }

    @page {
        size: A4;
        margin: 2cm;
    }
}

</style>
</head>

<body>

<div class="tombol">
    <a href="data_surat.php" class="btn btn-kembali">
        Kembali
    </a>

    <button onclick="window.print()" class="btn btn-cetak">
        Cetak Surat
    </button>
</div>

<div class="surat">

    <!-- KOP SURAT -->
    <div class="kop-surat">
        <h2>NAMA SEKOLAH</h2>
        <p>Alamat Lengkap Sekolah</p>
        <p>Telepon: 000000000</p>

        <hr class="garis">
    </div>

    <!-- JUDUL SURAT -->
    <div class="judul">
        <h3>SURAT KETERANGAN</h3>

        <p>
            Nomor:
            <?= aman($data['nomor_surat'] ?: '-'); ?>
        </p>
    </div>

    <!-- ISI SURAT -->
    <div class="isi">

        <p>
            Yang bertanda tangan di bawah ini menerangkan bahwa:
        </p>

        <table>
            <tr>
                <td>Nama</td>
                <td>: <?= aman($data['nama']); ?></td>
            </tr>

            <tr>
                <td>NISN</td>
                <td>: <?= aman($data['nisn']); ?></td>
            </tr>

            <tr>
                <td>Kelas</td>
                <td>: <?= aman($data['kelas']); ?></td>
            </tr>

            <tr>
                <td>Tempat, Tanggal Lahir</td>
                <td>:
                    <?= aman($data['tempat_lahir']); ?>,
                    <?= aman($data['tanggal_lahir']); ?>
                </td>
            </tr>

            <tr>
                <td>Alamat</td>
                <td>: <?= aman($data['alamat']); ?></td>
            </tr>

            <tr>
                <td>Nama Orang Tua/Wali</td>
                <td>: <?= aman($data['nama_wali']); ?></td>
            </tr>
        </table>

        <p>
            Dengan ini menerangkan bahwa siswa tersebut merupakan
            peserta didik di sekolah kami dan telah mengajukan
            pembuatan surat dengan jenis
            <strong><?= aman($data['jenis_surat']); ?></strong>.
        </p>

        <p>
            Surat ini dibuat untuk keperluan
            <strong><?= aman($data['keperluan']); ?></strong>
            dan ditujukan kepada
            <strong><?= aman($data['tujuan']); ?></strong>.
        </p>

        <p>
            Demikian surat keterangan ini dibuat agar dapat
            dipergunakan sebagaimana mestinya.
        </p>

    </div>

    <!-- TANDA TANGAN -->
    <div class="ttd">

        <p>
            <?= aman($data['tujuan']); ?>,
            <?= aman($tanggal); ?>
        </p>

        <p>Kepala Sekolah</p>

        <br><br><br>

        <p><strong>( ................................ )</strong></p>
        <p>NIP. ................................</p>

    </div>

</div>

</body>
</html>
