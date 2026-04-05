<?php
// ========== GAME TEBAK ANGKA ==========
echo "=====================================\n";
echo "       🎮 GAME TEBAK ANGKA\n";
echo "=====================================\n\n";

// Generate angka tandom 1-100
$angkaRahasia = rand(1, 100);
$percobaan = 0;
$tebakan = 0;
$MAKS_PERCOBAAN = 7;

echo "Komputer telah mmemilih angka antara 1-100\n";
echo "Kamu punya $MAKS_PERCOBAAN kali kesempatan!\n\n";

while ($percobaan < $MAKS_PERCOBAAN) {
    $percobaan++;
    echo "Percobaan ke-$percobaan: ";

    // Baca inputan dari user
    $handle = fopen("php://stdin", "r");
    $tebakan = trim(fgets($handle));

    // Validasi input
    if (!is_numeric($tebakan)) {
        echo "❌ Masukkan angka yang valid!\n";
        $percobaan--;
        continue;
    }

    $tebakan = (int) $tebakan;

    // Cek tebakan
    if ($tebakan < 1 || $tebakan > 100) {
        echo "⚠️ Masukkan angka yang antara 1 - 100!\n";
        $percobaan--;
        continue;
    }

    if ($tebakan === $angkaRahasia) {
        echo "SELAMAT! Kamu berhasil menebak anga $angkaRahasia dalam $percobaan percobaan!\n";
        break;
    } elseif ($tebakan < $angkaRahasia) {
        echo "Angka terlalu kecil! Coba Lagi!\n";
    } else {
        echo "Angka terlalu besar! Coba Lagi!\n";
    }

    // kasih hint percobaan ke 3
    if ($percobaan === 3) {
        $hint = $angkaRahasia % 2 === 0 ? "genap" : "ganjil";
        echo "Hint: Angka rahasia adalah bilangan $hint\n";
    }

    // kasih hint percobaan ke 3
    if ($percobaan === 5) {
        if ($angkaRahasia > 50) {
            echo "Hint: Angka lebih besar dari 50\n";
        } else {
            echo "Hint: Angka lebih kecil dari 50\n";
        }
    }

    echo "Sisa percobaan " . ($MAKS_PERCOBAAN - $percobaan) . "\n\n";
}

if ($tebakan != $angkaRahasia) {
    echo "\n Game Over! Angka rahasianya adalah $angkaRahasia\n";
}

echo "\n=====================================\n";