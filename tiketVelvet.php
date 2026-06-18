<?php
require_once 'tiket.php';
// ==========================================
// 3. SUBCLASS: TIKET VELVET
// ==========================================
class TiketVelvet extends Tiket {
    // Properti spesifik
    private $bantalSelimutPack;
    private $layananButler;

    public function __construct($id_tiket, $nama_film, $jadwal_tayang, $jumlah_kursi, $harga_dasar_tiket, $bantalSelimutPack, $layananButler) {
        parent::__construct($id_tiket, $nama_film, $jadwal_tayang, $jumlah_kursi, $harga_dasar_tiket);
        $this->bantalSelimutPack = $bantalSelimutPack;
        $this->layananButler = $layananButler;
    }

    // INI JUGA OVERRIDING DENGAN RUMUS BERBEDA
    public function hitungTotalHarga() {
        $totalDasar = $this->jumlah_kursi * $this->harga_dasar_tiket;
        return $totalDasar * 1.50; // Dikali 1.50 (Surcharge 50%)
    }

    public function tampilkanInfoFasilitas() {
        // Mengubah nilai boolean menjadi teks yang mudah dibaca
        $statusBantal = $this->bantalSelimutPack ? "Tersedia" : "Tidak Tersedia";
        $statusButler = $this->layananButler ? "Tersedia" : "Tidak Tersedia";
        
        return "Studio Velvet | Bantal & Selimut: {$statusBantal} | Layanan Butler: {$statusButler}";
    }
}
?>