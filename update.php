<?php
require "inc/auth.php";
require "inc/config.php";

$id = $_POST["id"];
$text = trim($_POST["description"] ?? "");
$user_id = $_SESSION["user_id"];

if ($text === "") {
    die("Harap tidak mengosongkan deskripsi.");
}

$sql = "UPDATE tpp_entri 
        SET description = ? 
        WHERE id = ? AND user_id = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("sii", $text, $id, $user_id);

$stmt->execute();

$stmt->close();

header("Location: history.php");
exit;