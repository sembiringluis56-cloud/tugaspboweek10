<?php

class Matematika {

    public static function kali($a, $b) {
        return $a * $b;
    }

    public static function bagi($a, $b) {
        if ($b == 0) return "Error: Pembagi tidak boleh 0";
        return $a / $b;
    }

    public static function tambah($a, $b) {
        return $a + $b;
    }

    public static function kurang($a, $b) {
        return $a - $b;
    }

    public static function luasPersegi($sisi) {
        return $sisi * $sisi;
    }

}

// Ambil nilai dari GET jika ada
$a     = isset($_GET['a'])    ? (float)$_GET['a']    : 0;
$b     = isset($_GET['b'])    ? (float)$_GET['b']    : 0;
$sisi  = isset($_GET['sisi']) ? (float)$_GET['sisi'] : 0;
$op    = isset($_GET['op'])   ? $_GET['op']           : '';

$hasil = null;
if ($op === 'tambah')        $hasil = Matematika::tambah($a, $b);
elseif ($op === 'kurang')    $hasil = Matematika::kurang($a, $b);
elseif ($op === 'kali')      $hasil = Matematika::kali($a, $b);
elseif ($op === 'bagi')      $hasil = Matematika::bagi($a, $b);
elseif ($op === 'persegi')   $hasil = Matematika::luasPersegi($sisi);

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kalkulator Matematika Statis</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f0f0f0; display: flex; justify-content: center; padding: 40px; }
        .card { background: white; border-radius: 12px; padding: 32px; width: 420px; box-shadow: 0 4px 16px rgba(0,0,0,0.12); }
        h2 { color: #6a0572; margin-bottom: 24px; text-align: center; }
        label { display: block; margin-top: 14px; font-weight: bold; color: #444; }
        input[type=number] { width: 100%; padding: 8px 12px; border: 1px solid #ccc; border-radius: 6px; margin-top: 4px; font-size: 15px; box-sizing: border-box; }
        .btn-group { display: flex; flex-wrap: wrap; gap: 8px; margin-top: 18px; }
        button { flex: 1; padding: 10px; border: none; border-radius: 6px; cursor: pointer; font-size: 14px; font-weight: bold; color: white; background: #6a0572; transition: background 0.2s; }
        button:hover { background: #a0008f; }
        .hasil { margin-top: 20px; background: #f9e6ff; border-left: 4px solid #6a0572; padding: 14px 18px; border-radius: 6px; font-size: 18px; color: #333; }
        .divider { border: none; border-top: 1px solid #eee; margin: 20px 0; }
    </style>
</head>
<body>
<div class="card">
    <h2>🧮 Kalkulator Matematika</h2>

    <form method="GET">
        <label>Angka A:</label>
        <input type="number" name="a" value="<?= htmlspecialchars($a) ?>" step="any">

        <label>Angka B:</label>
        <input type="number" name="b" value="<?= htmlspecialchars($b) ?>" step="any">

        <div class="btn-group">
            <button type="submit" name="op" value="tambah">➕ Tambah</button>
            <button type="submit" name="op" value="kurang">➖ Kurang</button>
            <button type="submit" name="op" value="kali">✖ Kali</button>
            <button type="submit" name="op" value="bagi">➗ Bagi</button>
        </div>

        <hr class="divider">

        <label>Sisi Persegi:</label>
        <input type="number" name="sisi" value="<?= htmlspecialchars($sisi) ?>" step="any" min="0">

        <div class="btn-group">
            <button type="submit" name="op" value="persegi">📐 Luas Persegi</button>
        </div>
    </form>

    <?php if ($hasil !== null): ?>
    <div class="hasil">
        <?php
        $label = [
            'tambah'  => "$a + $b",
            'kurang'  => "$a - $b",
            'kali'    => "$a × $b",
            'bagi'    => "$a ÷ $b",
            'persegi' => "Luas persegi (sisi=$sisi)",
        ][$op] ?? '';
        echo "<strong>$label</strong><br>= <span style='font-size:22px;color:#6a0572;'>$hasil</span>";
        ?>
    </div>
    <?php endif; ?>
</div>
</body>
</html>
