<?php
include "db_connect.php";


// user_id dikirim via GET
 $userId = intval($_GET["user_id"] ?? 0);

if ($userId === 0) {
    echo json_encode(["success" => false, "message" => "User ID tidak valid"]);
    exit;
}

// Cek apakah user sudah voting pilketos
 $stmt1 = $conn->prepare("SELECT id FROM votes WHERE user_id = ? AND kategori = 'pilketos'");
 $stmt1->bind_param("i", $userId);
 $stmt1->execute();
 $sudahPilketos = $stmt1->get_result()->num_rows > 0;

// Cek apakah user sudah voting pilketum
 $stmt2 = $conn->prepare("SELECT id FROM votes WHERE user_id = ? AND kategori = 'pilketum'");
 $stmt2->bind_param("i", $userId);
 $stmt2->execute();
 $sudahPilketum = $stmt2->get_result()->num_rows > 0;

echo json_encode([
    "success" => true,
    "data" => [
        "pilketos" => $sudahPilketos,
        "pilketum" => $sudahPilketum,
    ]
]);

 $stmt1->close();
 $stmt2->close();
 $conn->close();
?>