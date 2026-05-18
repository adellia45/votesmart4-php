<?php
include "db_connect.php";

 $kategori = $_GET["kategori"] ?? "";

if (!in_array($kategori, ["pilketos", "pilketum"])) {
    echo json_encode(["success" => false, "message" => "Kategori tidak valid"]);
    exit;
}

// Hitung total suara masuk di kategori ini
 $stmtTotal = $conn->prepare("SELECT COUNT(*) as total FROM votes WHERE kategori = ?");
 $stmtTotal->bind_param("s", $kategori);
 $stmtTotal->execute();
 $totalSuara = $stmtTotal->get_result()->fetch_assoc()["total"];

// Hitung suara per kandidat, urutkan dari terbanyak
 $stmt = $conn->prepare("
    SELECT k.id, k.nama, COUNT(v.id) as suara 
    FROM kandidat k 
    LEFT JOIN votes v ON k.id = v.kandidat_id AND v.kategori = ? 
    WHERE k.kategori = ? 
    GROUP BY k.id 
    ORDER BY suara DESC
");
 $stmt->bind_param("ss", $kategori, $kategori);
 $stmt->execute();
 $result = $stmt->get_result();

 $kandidat = [];
while ($row = $result->fetch_assoc()) {
    $kandidat[] = $row;
}

echo json_encode([
    "success" => true,
    "data" => [
        "total_suara" => intval($totalSuara),
        "kandidat" => $kandidat,
    ]
]);

 $stmtTotal->close();
 $stmt->close();
 $conn->close();
?>