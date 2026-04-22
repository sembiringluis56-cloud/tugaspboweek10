<?php

class Pengunjung {

    public static $jumlah = 0;

    public function __construct() {
        self::$jumlah++;
    }

    public static function reset() {
        self::$jumlah = 0;
    }

    public static function tampilkan() {
        echo "Jumlah Pengunjung: " . self::$jumlah . "\n";
    }

}

// Buat 5 objek pengunjung
$p1 = new Pengunjung();
$p2 = new Pengunjung();
$p3 = new Pengunjung();
$p4 = new Pengunjung();
$p5 = new Pengunjung();

// Tampilkan sebelum reset
echo "=== SEBELUM RESET ===\n";
Pengunjung::tampilkan();

// Reset jumlah pengunjung
Pengunjung::reset();

// Tampilkan sesudah reset
echo "=== SESUDAH RESET ===\n";
Pengunjung::tampilkan();
