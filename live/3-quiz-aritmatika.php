<?php
// ========== GAME MATEMATIKA (5 SOAL) ==========
echo "=====================================\n";
echo "     🧮 GAME MATEMATIKA (5 SOAL)\n";
echo "=====================================\n\n";

$level = [
    1 => ['min' => 1, 'max' => 10, 'nama' => 'Mudah'],
    2 => ['min' => 10, 'max' => 50, 'nama' => 'Sedang'],
    3 => ['min' => 50, 'max' => 100, 'nama' => 'Sulit'],
];

$skor = 0;
$TOTAL_SOAL = 5;
$soalDijawab = 0;

// Pilih Level
echo "Pilih Level:\n";
echo "1. " . $level[1]['nama'] . " (" . $level[1]['min'] . "-" . $level[1]['max'] . ")\n";
echo "2. " . $level[2]['nama'] . " (" . $level[2]['min'] . "-" . $level[2]['max'] . ")\n";
echo "3. " . $level[3]['nama'] . " (" . $level[3]['min'] . "-" . $level[3]['max'] . ")\n";

// Baca inputan dari user
$handle = fopen("php://stdin", "r");
echo "\nPilih Level: ";
$levelPilihan = (int) trim(fgets($handle));

if (!isset($level[$levelPilihan])) {
    $levelPilihan = 1;
}

$min = $level[$levelPilihan]['min'];
$max = $level[$levelPilihan]['max'];
echo "\nLevel: " . $level[$levelPilihan]['nama'] . " ($min-$max)\n";
echo "Kamu akan menjawab $TOTAL_SOAL soal!\n\n";

// Array untuk metnimpan history jawaban
$history = [];

while ($soalDijawab < $TOTAL_SOAL) {
    $soalDijawab++;

    // gnerate soal random
    $angka1 = rand($min, $max);
    $angka2 = rand($min, $max);
    $operator = rand(1, 4);

    switch ($operator) {
        case 1: // penjumlahan
            $hasil = $angka1 + $angka2;
            $operatorStr = '+';
            break;
        case 2: // pengurangan
            $hasil = $angka1 - $angka2;
            $operatorStr = '-';
            break;
        case 3: // perkalian
            $hasil = $angka1 * $angka2;
            $operatorStr = '*';
            break;
        case 4: // pembagian
            $hasil = $angka1 / $angka2;
            $operatorStr = '/';
            break;
    }
    echo "\n=====================================\n";
    echo "Soal #$soalDijawab dari $TOTAL_SOAL\n";
    echo "=====================================\n";
    echo "$angka1 $operatorStr $angka2 = ";

    $startTime = microtime(true);
    $handle = fopen("php://stdin", "r");
    $jawaban = trim(fgets($handle));
    $endTime = microtime(true);

    $waktu = round($endTime - $startTime, 2);

    if (!is_numeric($jawaban)) {
        echo "Masukkan Angka!\n";
        $soalDijawab--;
        continue;
    }

    $jawaban = (float) $jawaban;

    // simpan history
    $history[] = [
        'soal' => "$angka1 $operatorStr $angka2",
        'jawabanUser' => $jawaban,
        'jawabanBenar' => $hasil,
        'waktu' => $waktu,
        'status' => ($jawaban == $hasil) ? 'benar' : 'salah',
    ];

    if ($jawaban == $hasil) {
        // poin berdasar waktu (makin cepat makin besar)
        if ($waktu <= 3) {
            $poin = 10;
        } elseif ($waktu <= 5) {
            $poin = 8;
        } elseif ($waktu <= 10) {
            $poin = 5;
        } else {
            $poin = 3;
        }

        $skor += $poin;
        echo "BENAR! +$poin poin (waktu: {$waktu})s\n";
    } else {
        echo "SALAH! Jawaban yang benar adalah $hasil\n";
    }

    echo "Skor sementara: $skor\n";
}

echo "=====================================\n";
echo "             🧮 HASIL AKHIR\n";
echo "=====================================\n\n";

echo "Level: " . $level[$levelPilihan]['nama'] . "\n";
echo "Total Soal: " . $TOTAL_SOAL . "\n";
echo "Skor Akhir: " . $skor . "\n\n";

// hitung statistik
$benar = 0;
foreach ($history as $h) {
    if ($h['status'] == 'benar') {
        $benar++;
    }
}
$salah = $TOTAL_SOAL - $benar;
$persentase = ($benar / $TOTAL_SOAL) * 100;

echo "Benar : $benar soal\n";
echo "Salah : $salah soal\n";
echo "Nilai : $persentase%\n";

// Tampilkan history
echo "=====================================\n";
echo "             🧮 Rincian Jawaban\n";
echo "=====================================\n\n";
foreach ($history as $index => $h) {
    $statusIcon = ($h['status'] == 'benar') ? '✅' : '❌';
    echo "Soal " . ($index + 1) . ": $statusIcon";
    echo $h['soal'] . " = " . $h['jawabanUser'];
    if ($h['status'] == 'salah') {
        echo " (seharusnya " . $h['jawabanBenar'] . ")";
    }
    echo " - {$h['waktu']}s\n";
}