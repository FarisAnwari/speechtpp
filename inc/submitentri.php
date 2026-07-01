<?php
require "auth.php";
require "config.php";

$user_id = $_SESSION["user_id"];
$text = trim($_POST["description"] ?? "");

if ($text === "") {
    echo "Mohon isi deskripsi kegiatan";
    exit;
}

$stmt = $conn->prepare("INSERT INTO tpp_entri (user_id, description) VALUES (?, ?)");
$stmt->bind_param("is", $user_id, $text);
$stmt->execute();

$stmt->close();
$conn->close();

echo "Data berhasil disimpan.";
echo "<br><a href='../index.php'>Back</a>";