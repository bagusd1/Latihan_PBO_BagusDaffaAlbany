<?php
// 1. Panggil semua file yang dibutuhkan
require_once 'koneksi.php';
require_once 'tiket.php';
require_once 'tiketRegular.php';
require_once 'tiketIMAX.php';
require_once 'tiketVelvet.php';

// 2. Ambil data dari database
$sql = "SELECT * FROM tiket ORDER BY jadwal_tayang ASC";
$result = $conn->query($sql);

// 3. Siapkan Array untuk mengelompokkan objek PBO
$listRegular = [];
$listIMAX = [];
$listVelvet = [];

// 4. Looping data dari database dan jadikan Objek (Instansiasi Dinamis)
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        if ($row['jenis_studio'] == 'regular') {
            $listRegular[] = new TiketRegular($row['id_tiket'], $row['nama_film'], $row['jadwal_tayang'], $row['jumlah_kursi'], $row['harga_dasar_tiket'], $row['tipe_audio'], $row['lokasi_baris']);
        } elseif ($row['jenis_studio'] == 'imax') {
            $listIMAX[] = new TiketIMAX($row['id_tiket'], $row['nama_film'], $row['jadwal_tayang'], $row['jumlah_kursi'], $row['harga_dasar_tiket'], $row['kacamata_3d_id'], $row['efek_gerak_fitur']);
        } elseif ($row['jenis_studio'] == 'velvet') {
            $listVelvet[] = new TiketVelvet($row['id_tiket'], $row['nama_film'], $row['jadwal_tayang'], $row['jumlah_kursi'], $row['harga_dasar_tiket'], $row['bantal_selimut_pack'], $row['layanan_butler']);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Pemesanan Tiket Bioskop (OOP)</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; background-color: #f4f4f9; }
        h1 { text-align: center; color: #333; }
        h2 { color: #0056b3; border-bottom: 2px solid #0056b3; padding-bottom: 5px; margin-top: 30px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; background-color: #fff; }
        th, td { padding: 12px; border: 1px solid #ddd; text-align: left; }
        th { background-color: #0056b3; color: white; }
        tr:hover { background-color: #f1f1f1; }
        .harga { font-weight: bold; color: #d9534f; }
    </style>
</head>
<body>

    <h1>Daftar Pemesanan Tiket Penonton</h1>

    <h2>Kategori: Studio Regular</h2>
    <table>
        <tr>
            <th>Nama Film</th>
            <th>Jadwal Tayang</th>
            <th>Jml Kursi</th>
            <th>Fasilitas & Detail Lokasi</th>
            <th>Total Harga</th>
        </tr>
        <?php foreach ($listRegular as $tiket): ?>
        <tr>
            <td><?= $tiket->getNamaFilm() ?></td>
            <td><?= $tiket->getJadwalTayang() ?></td>
            <td><?= $tiket->getJumlahKursi() ?></td>
            <td><?= $tiket->tampilkanInfoFasilitas() ?></td>
            <td class="harga">Rp <?= number_format($tiket->hitungTotalHarga(), 0, ',', '.') ?></td>
        </tr>
        <?php endforeach; ?>
    </table>

    <h2>Kategori: Studio IMAX</h2>
    <table>
        <tr>
            <th>Nama Film</th>
            <th>Jadwal Tayang</th>
            <th>Jml Kursi</th>
            <th>Fasilitas & Detail Lokasi</th>
            <th>Total Harga</th>
        </tr>
        <?php foreach ($listIMAX as $tiket): ?>
        <tr>
            <td><?= $tiket->getNamaFilm() ?></td>
            <td><?= $tiket->getJadwalTayang() ?></td>
            <td><?= $tiket->getJumlahKursi() ?></td>
            <td><?= $tiket->tampilkanInfoFasilitas() ?></td>
            <td class="harga">Rp <?= number_format($tiket->hitungTotalHarga(), 0, ',', '.') ?></td>
        </tr>
        <?php endforeach; ?>
    </table>

    <h2>Kategori: Studio Velvet Premium</h2>
    <table>
        <tr>
            <th>Nama Film</th>
            <th>Jadwal Tayang</th>
            <th>Jml Kursi</th>
            <th>Fasilitas & Detail Lokasi</th>
            <th>Total Harga</th>
        </tr>
        <?php foreach ($listVelvet as $tiket): ?>
        <tr>
            <td><?= $tiket->getNamaFilm() ?></td>
            <td><?= $tiket->getJadwalTayang() ?></td>
            <td><?= $tiket->getJumlahKursi() ?></td>
            <td><?= $tiket->tampilkanInfoFasilitas() ?></td>
            <td class="harga">Rp <?= number_format($tiket->hitungTotalHarga(), 0, ',', '.') ?></td>
        </tr>
        <?php endforeach; ?>
    </table>

</body>
</html>