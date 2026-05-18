<?php
include "db_connect.php";

 $data = json_decode(file_get_contents("php://input"), true);

 $username = $data["username"] ?? "";
 $nis = $data["nis_nuptk"] ?? "";

if (empty($username) || empty($nis)) {
    echo json_encode(["success" => false, "message" => "Semua field wajib diisi"]);
    exit;
}

// Cek apakah user ada di database
 $stmt = $conn->prepare("SELECT * FROM users WHERE username = ? AND nis_nuptk = ?");
 $stmt->bind_param("ss", $username, $nis);
 $stmt->execute();
 $result = $stmt->get_result();

if ($result->num_rows > 0) {
    $user = $result->fetch_assoc();
    echo json_encode([
        "success" => true,
        "message" => "Login berhasil",
        "data" => [
            "id" => $user["id"],
            "username" => $user["username"],
            "role" => $user["role"]
        ]
    ]);
} else {
    echo json_encode(["success" => false, "message" => "Username atau NIS/NUPTK salah"]);
}

 $stmt->close();
 $conn->close();
?>