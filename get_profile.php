<?php
include "db_connect.php";

 $userId = intval($_GET["user_id"] ?? 0);

if ($userId === 0) {
    echo json_encode(["success" => false, "message" => "User ID tidak valid"]);
    exit;
}

// Ambil data user
 $stmt = $conn->prepare("SELECT id, username, nis_nuptk FROM users WHERE id = ?");
 $stmt->bind_param("i", $userId);
 $stmt->execute();
 $userResult = $stmt->get_result();
 $user = $userResult->fetch_assoc();

if (!$user) {
    echo json_encode(["success" => false, "message" => "User tidak ditemukan"]);
    exit;
}

// Ambil riwayat voting
 $stmt2 = $conn->prepare("
    SELECT v.kategori, k.nama AS kandidat_nama, v.created_at 
    FROM votes v 
    JOIN kandidat k ON v.kandidat_id = k.id 
    WHERE v.user_id = ? 
    ORDER BY v.created_at DESC
");
 $stmt2->bind_param("i", $userId);
 $stmt2->execute();
 $voteResult = $stmt2->get_result();

 $votes = [];
while ($row = $voteResult->fetch_assoc()) {
    $votes[] = $row;
}

 $totalVotes = count($votes);
 $lastVoteDate = $totalVotes > 0 ? $votes[0]["created_at"] : null;

echo json_encode([
    "success" => true,
    "data" => [
        "username" => $user["username"],
        "nis_nuptk" => $user["nis_nuptk"],
        "sudah_voting" => $totalVotes > 0,
        "total_votes" => $totalVotes,
        "last_vote_date" => $lastVoteDate,
        "votes" => $votes,
    ]
]);

 $stmt->close();
 $stmt2->close();
 $conn->close();
?>