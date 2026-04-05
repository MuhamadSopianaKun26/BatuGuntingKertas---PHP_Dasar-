<?php

/**
 * Game Batu Gunting Kertas (RPS) - CLI Version
 * Implementasi PHP Dasar untuk Tugas Chapter 6
 * Creator : Muhamad Sopiana Argiansah
 */

// Inisialisasi State Game
$scores = [
    'player' => 0,
    'computer' => 0,
    'draw' => 0
];

$history = []; // Menyimpan riwayat permainan
$stats = [
    'total_games' => 0,
    'current_streak' => 0,
    'max_streak' => 0
];

/**
 * Fungsi untuk mengambil input dari user
 */
function getInput($prompt)
{
    echo $prompt;
    $handle = fopen("php://stdin", "r");
    $input = fgets($handle);
    return trim($input);
}

/**
 * Fungsi Utama Game
 */
function playGame(&$scores, &$history, &$stats)
{
    echo "\n" . str_repeat("=", 40) . "\n";
    echo "Pilih senjata:\n";
    echo "1. Batu 🪨\n";
    echo "2. Gunting ✂️\n";
    echo "3. Kertas 📄\n";

    $choices = [1 => "Batu 🪨", 2 => "Gunting ✂️", 3 => "Kertas 📄"];
    $playerInput = getInput("Pilihan (1-3): ");

    if (!isset($choices[$playerInput])) {
        echo "❌ Pilihan tidak valid! Kembali ke menu.\n";
        return;
    }

    $playerChoice = $choices[$playerInput];
    $computerInput = rand(1, 3);
    $computerChoice = $choices[$computerInput];

    echo "\nKamu memilih: $playerChoice\n";
    echo "Komputer memilih: $computerChoice\n";

    // Tentukan Pemenang
    // 1: Batu, 2: Gunting, 3: Kertas
    // Aturan: 1 > 2, 2 > 3, 3 > 1
    $result = "";
    if ($playerInput == $computerInput) {
        $result = "SERI";
        $scores['draw']++;
        $stats['current_streak'] = 0;
    } elseif (
        ($playerInput == 1 && $computerInput == 2) ||
        ($playerInput == 2 && $computerInput == 3) ||
        ($playerInput == 3 && $computerInput == 1)
    ) {
        $result = "MENANG";
        $scores['player']++;
        $stats['current_streak']++;
        if ($stats['current_streak'] > $stats['max_streak']) {
            $stats['max_streak'] = $stats['current_streak'];
        }
    } else {
        $result = "KALAH";
        $scores['computer']++;
        $stats['current_streak'] = 0;
    }

    echo "\n🎉 HASIL: KAMU $result!\n";

    // Update History (Minimal 5 terakhir)
    $historyEntry = [
        'waktu' => date('H:i:s'),
        'player' => $playerChoice,
        'computer' => $computerChoice,
        'hasil' => $result
    ];
    array_unshift($history, $historyEntry);
    if (count($history) > 5) {
        array_pop($history);
    }

    $stats['total_games']++;

    getInput("\nTekan Enter untuk melanjutkan...");
}

/**
 * Fungsi Menampilkan Statistik
 */
function showStats($scores, $history, $stats)
{
    echo "\n" . str_repeat("=", 40) . "\n";
    echo " STATISTIK PERMAINAN\n";
    echo str_repeat("=", 40) . "\n";

    $total = $stats['total_games'];
    echo "Total Permainan  : $total\n";
    echo "Menang           : {$scores['player']}\n";
    echo "Kalah            : {$scores['computer']}\n";
    echo "Seri             : {$scores['draw']}\n";

    $winRate = $total > 0 ? round(($scores['player'] / $total) * 100, 2) : 0;
    echo "Win Rate         : $winRate%\n";
    echo "Streak Tertinggi : {$stats['max_streak']}\n";

    echo "\n 5 RIWAYAT TERAKHIR:\n";
    if (empty($history)) {
        echo "- Belum ada data -\n";
    } else {
        foreach ($history as $h) {
            echo "[{$h['waktu']}] {$h['player']} vs {$h['computer']} -> {$h['hasil']}\n";
        }
    }

    getInput("\nTekan Enter untuk kembali ke menu...");
}

/**
 * Fungsi Reset Game
 */
function resetGame(&$scores, &$history, &$stats)
{
    echo "\n! KONFIRMASI RESET\n";
    $confirm = getInput("Apakah Anda yakin ingin meriset semua skor? (y/n): ");

    if (strtolower($confirm) === 'y') {
        $scores = ['player' => 0, 'computer' => 0, 'draw' => 0];
        $history = [];
        $stats = ['total_games' => 0, 'current_streak' => 0, 'max_streak' => 0];
        echo "✅ Game berhasil direset!\n";
    } else {
        echo "❌ Reset dibatalkan.\n";
    }
    sleep(1);
}

// Loop Utama Menu
while (true) {
    // Bersihkan layar (opsional, bisa gunakan system('clear') atau system('cls'))
    // echo chr(27).chr(91).chr(72).chr(27).chr(91).chr(74); 

    echo "\n" . str_repeat("=", 40) . "\n";
    echo "---- BATU GUNTING KERTAS ----\n";
    echo str_repeat("=", 40) . "\n\n";

    echo "SKOR: Player {$scores['player']} - {$scores['computer']} Komputer (Seri: {$scores['draw']})\n\n";

    echo "1. Main Game\n";
    echo "2. Lihat Statistik\n";
    echo "3. Reset Game\n";
    echo "4. Keluar\n\n";

    $choice = getInput("Pilih menu (1-4): ");

    switch ($choice) {
        case '1':
            playGame($scores, $history, $stats);
            break;
        case '2':
            showStats($scores, $history, $stats);
            break;
        case '3':
            resetGame($scores, $history, $stats);
            break;
        case '4':
            echo "\nTerima kasih sudah bermain! Sampai jumpa lagi! 👋\n";
            exit;
        default:
            echo "❌ Pilihan tidak valid! Silakan pilih 1-4.\n";
            sleep(1);
    }
}
