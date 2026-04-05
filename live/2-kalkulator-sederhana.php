<?php
// ========== KALKULATOR SEDERHANA ==========
echo "=====================================\n";
echo "        🧮 KALKULATOR PHP\n";
echo "=====================================\n\n";

$history = [];

function tampilkanHistory($history)
{
    if (empty($history)) {
        echo "Belum ada history!\n";
    } else {
        echo "History Perhitungan:\n";
        foreach ($history as $index => $h) {
            echo ($index + 1) . ". $h\n";
        }
    }
    echo "\n";
}

while (true) {
    echo "Menu\n";
    echo "1. Penjumlahan (+)\n";
    echo "2. Pengurangan (-)\n";
    echo "3. Perkalian (*)\n";
    echo "4. Pembagian (/)\n";
    echo "5. Lihat History\n";
    echo "6. Keluar\n\n";

    echo "Pilih menu (1-6): ";
    // Baca inputan dari user
    $handle = fopen("php://stdin", "r");
    $menu = trim(fgets($handle));

    if ($menu == 6) {
        echo "\nTerimakasih telah menggunakan kalkulator!\n";
        break;
    }

    if ($menu == 5) {
        tampilkanHistory($history);
        continue;
    }

    if (!in_array($menu, ['1', '2', '3', '4'])) {
        echo "Pilihan tidak valid\n\n";
        continue;
    }

    // Input angka
    echo "Masukkan angka pertama: ";
    $angka1 = trim(fgets($handle));

    echo "Masukkan angka kedua: ";
    $angka2 = trim(fgets($handle));

    // Validasi angka
    if (!is_numeric($angka1) || !is_numeric($angka2)) {
        echo "Input harus berupa angka!\n\n";
        continue;
    }

    $angka1 = (float) $angka1;
    $angka2 = (float) $angka2;
    $hasil = 0;
    $operator = '';

    switch ($menu) {
        case '1':
            $hasil = $angka1 + $angka2;
            $operator = '+';
            break;
        case '2':
            $hasil = $angka1 - $angka2;
            $operator = '-';
            break;
        case '3':
            $hasil = $angka1 * $angka2;
            $operator = '*';
            break;
        case '4':
            if ($angka2 == 0) {
                echo "WARNING: Tidak boleh membagi dengan nol!\n";
                continue 2;
            }
            $hasil = $angka1 % $angka2;
            $operator = '/';
            break;
    }

    // Tampilkan hasilnya
    echo "\nHASIL: $angka1 $operator $angka2 = $hasil\n\n";

    $history[] = "$angka1 $operator $angka2 = $hasil";

    if (count($history) > 10) {
        array_shift($history);
    }
}