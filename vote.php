<?php
include "db_connect.php";



 $data = json_decode(file_get_contents("php://input"), true);

 $userId = intval($data["user_id"] ?? 0);
 $kandidatId = intval($data["kandidat_id"] ?? 0);
 $kategori = $data["kategori"] ?? "";

if ($userId === 0 || $kandidatId === 0 || empty($kategori)) {
    echo json_encode(["success" => false, "message" => "Data tidak lengkap"]);
    exit;
}

if (!in_array($kategori, ["pilketos", "pilketum"])) {
    echo json_encode(["success" => false, "message" => "Kategori tidak valid"]);
    exit;
}

try {
    // Insert vote — kalau user_id + kategori sudah ada, MySQL bakal REJECT
    // karena UNIQUE KEY unik_vote (user_id, kategori)
    $stmt = $conn->prepare("INSERT INTO votes (user_id, kandidat_id, kategori) VALUES (?, ?, ?)");
    $stmt->bind_param("iis", $userId, $kandidatId, $kategori);
    $stmt->execute();

    echo json_encode([
        "success" => true,
        "message" => "Vote berhasil disimpan!"
    ]);

} catch (mysqli_sql_exception $e) {
    // Error code 1062 = duplicate entry (sudah voting)
    if ($e->getCode() == 1062) {
        echo json_encode([
            "success" => false,
            "message" => "Kamu sudah memilih di kategori ini!"
        ]);
    } else {
        echo json_encode([
            "success" => false,
            "message" => "Terjadi kesalahan: " . $e->getMessage()
        ]);
    }
}

 $stmt->close();
 $conn->close();
?>