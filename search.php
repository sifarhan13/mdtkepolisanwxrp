<?php
// search.php
include 'config.php';

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

if(!isset($_GET['query']) || !isset($_GET['type'])) {
    echo json_encode([]);
    exit;
}

$type = $_GET['type'];
$query = $_GET['query'];

/** * CATATAN: 
 * Saya mengasumsikan kolom nama karakter adalah 'name' 
 * dan kolom UCP di tabel karakter adalah 'ucp'.
 * Silakan ganti 'name' atau 'ucp' jika nama kolom di phpMyAdmin kamu berbeda.
 */

if ($type === 'ic') {
    // Cari berdasarkan nama Karakter
    $stmt = $conn->prepare("SELECT name, ucp FROM player_characters WHERE name LIKE ? LIMIT 10");
} else {
    // Cari berdasarkan nama UCP
    $stmt = $conn->prepare("SELECT name, ucp FROM player_characters WHERE ucp LIKE ? LIMIT 10");
}

$searchTerm = "%$query%";
$stmt->bind_param("s", $searchTerm);
$stmt->execute();
$result = $stmt->get_result();

$players = [];
while($row = $result->fetch_assoc()) {
    $players[] = [
        'icName' => $row['player_characters'], // Ganti 'name' jika kolom nama karaktermu berbeda
        'ucpName' => $row['playerucp'], // Ganti 'ucp' jika kolom nama UCP-mu berbeda
    ];
}

echo json_encode($players);
?>