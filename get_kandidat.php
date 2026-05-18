<?php
include "db_connect.php";

 $kategori = $_GET["kategori"] ?? "";

if (!in_array($kategori, ["pilketos", "pilketum"])) {
    echo json_encode(["success" => false, "message" => "Kategori tidak valid"]);
    exit;
}

// Ambil semua kandidat berdasarkan kategori
 $stmt = $conn->prepare("SELECT id, nama, foto, visi FROM kandidat WHERE kategori = ? ORDER BY id ASC");
 $stmt->bind_param("s", $kategori);
 $stmt->execute();
 $result = $stmt->get_result();

 $kandidat = [];
while ($row = $result->fetch_assoc()) {
    $id = $row["id"];

    // Ambil misi untuk kandidat ini
    $stmtMisi = $conn->prepare("SELECT isi FROM misi WHERE kandidat_id = ? ORDER BY id ASC");
    $stmtMisi->bind_param("i", $id);
    $stmtMisi->execute();
    $misiResult = $stmtMisi->get_result();

    $misiList = [];
    while ($misiRow = $misiResult->fetch_assoc()) {
        $misiList[] = $misiRow["isi"];
    }
    $stmtMisi->close();

    $kandidat[] = [
        "id" => $id,
        "nama" => $row["nama"],
        "foto" => $row["foto"],
        "visi" => $row["visi"],
        "misi" => $misiList,
    ];
}

echo json_encode(["success" => true, "data" => $kandidat]);

 $stmt->close();
 $conn->close();
?>