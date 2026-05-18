<?php
include "db_connect.php";

 $data = json_decode(file_get_contents("php://input"), true);

 $username = $data["username"] ?? "";
 $nis = $data["nis_nuptk"] ?? "";
 $role = $data["role"] ?? "pemilih";

if (empty($username) || empty($nis)) {
    echo json_encode(["success" => false, "message" => "Semua field wajib diisi"]);
    exit;
}

 $stmt = $conn->prepare("INSERT INTO users (username, nis_nuptk, role) VALUES (?, ?, ?)");
 $stmt->bind_param("sss", $username, $nis, $role);

if ($stmt->execute()) {
    echo json_encode(["success" => true, "message" => "User berhasil ditambahkan"]);
} else {
    echo json_encode(["success" => false, "message" => "Gagal menambahkan user"]);
}

 $stmt->close();
 $conn->close();
?>