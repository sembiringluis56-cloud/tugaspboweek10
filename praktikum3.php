<?php

// ============================================================
//  CLASS PRODUK  —  static variable + method
// ============================================================
class Produk {

    public static $jumlahProduk = 0;

    public string $nama;
    public float  $harga;

    public function __construct(string $nama, float $harga) {
        $this->nama  = $nama;
        $this->harga = $harga;
        self::tambahProduk();
    }

    public static function tambahProduk(): void {
        self::$jumlahProduk++;
    }

    public function info(): string {
        return sprintf("%-20s Rp %s", $this->nama, number_format($this->harga, 0, ',', '.'));
    }

}

// ============================================================
//  CLASS TRANSAKSI  —  final method prosesTransaksi()
// ============================================================
class Transaksi {

    private array $keranjang = [];

    public function tambahKeKeranjang(Produk $produk, int $qty = 1): void {
        $this->keranjang[] = ['produk' => $produk, 'qty' => $qty];
    }

    final public function prosesTransaksi(): void {
        echo "\n========================================\n";
        echo "         STRUK TRANSAKSI\n";
        echo "========================================\n";

        $total = 0;
        foreach ($this->keranjang as $item) {
            $subtotal = $item['produk']->harga * $item['qty'];
            $total   += $subtotal;
            printf("%-20s x%d  Rp %s\n",
                $item['produk']->nama,
                $item['qty'],
                number_format($subtotal, 0, ',', '.')
            );
        }

        echo "----------------------------------------\n";
        echo "TOTAL               Rp " . number_format($total, 0, ',', '.') . "\n";
        echo "========================================\n";
        echo "Transaksi berhasil diproses!\n";
    }

}

// ============================================================
//  MAIN PROGRAM
// ============================================================

// Buat 3 produk
$produk1 = new Produk("Laptop Asus",      8_500_000);
$produk2 = new Produk("Mouse Wireless",     150_000);
$produk3 = new Produk("Keyboard Mekanikal", 750_000);

echo "========================================\n";
echo "         DAFTAR PRODUK\n";
echo "========================================\n";
echo $produk1->info() . "\n";
echo $produk2->info() . "\n";
echo $produk3->info() . "\n";
echo "----------------------------------------\n";
echo "Total Produk Terdaftar: " . Produk::$jumlahProduk . " produk\n";

// Simulasi transaksi
$transaksi = new Transaksi();
$transaksi->tambahKeKeranjang($produk1, 1);
$transaksi->tambahKeKeranjang($produk2, 2);
$transaksi->tambahKeKeranjang($produk3, 1);
$transaksi->prosesTransaksi();
