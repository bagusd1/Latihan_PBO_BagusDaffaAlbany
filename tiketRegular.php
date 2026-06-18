<?php
require_once 'tiket.php';
// Pastikan abstract class Tiket sudah didefinisikan sebelumnya di file ini atau di-require

// ==========================================
// 1. SUBCLASS: TIKET REGULAR
// ==========================================
class tiketRegular extends Tiket {
    // Properti spesifik (enkapsulasi private)
    private $tipeAudio;
    private $lokasiBaris;

    public function __construct($id_tiket, $nama_film, $jadwal_tayang, $jumlah_kursi, $harga_dasar_tiket, $tipeAudio, $lokasiBaris) {
        // Memanggil constructor dari class induk (Tiket)
        parent::__construct($id_tiket, $nama_film, $jadwal_tayang, $jumlah_kursi, $harga_dasar_tiket);
        
        // Inisialisasi properti spesifik
        $this->tipeAudio = $tipeAudio;
        $this->lokasiBaris = $lokasiBaris;
    }

    // Implementasi metode abstrak
    // INI ADALAH OVERRIDING
    public function hitungTotalHarga() {
        return $this->jumlah_kursi * $this->harga_dasar_tiket; // Murni
    }

    public function tampilkanInfoFasilitas() {
        return "Studio Regular | Tipe Audio: {$this->tipeAudio} | Kursi: {$this->lokasiBaris}";
    }
}
?>