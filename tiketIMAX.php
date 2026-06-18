<?php
require_once 'tiket.php';
// ==========================================
// 2. SUBCLASS: TIKET IMAX
// ==========================================
class TiketIMAX extends Tiket {
    // Properti spesifik
    private $kacamata3dId;
    private $efekGerakFitur;

    public function __construct($id_tiket, $nama_film, $jadwal_tayang, $jumlah_kursi, $harga_dasar_tiket, $kacamata3dId, $efekGerakFitur) {
        parent::__construct($id_tiket, $nama_film, $jadwal_tayang, $jumlah_kursi, $harga_dasar_tiket);
        $this->kacamata3dId = $kacamata3dId;
        $this->efekGerakFitur = $efekGerakFitur;
    }

    // INI JUGA OVERRIDING DENGAN RUMUS BERBEDA
    public function hitungTotalHarga() {
        $totalDasar = $this->jumlah_kursi * $this->harga_dasar_tiket;
        return $totalDasar + 35000; // Ditambah 35 ribu
    }

    public function tampilkanInfoFasilitas() {
        // Mengubah nilai boolean menjadi teks yang mudah dibaca
        $statusEfek = $this->efekGerakFitur ? "Aktif" : "Tidak Tersedia";
        $idKacamata = $this->kacamata3dId ? $this->kacamata3dId : "Tidak memakai 3D";
        
        return "Studio IMAX | Kacamata 3D: {$idKacamata} | Efek Gerak: {$statusEfek}";
    }
}
?>