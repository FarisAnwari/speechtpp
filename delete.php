<?php
require "inc/auth.php";
require "inc/config.php";

$id = $_GET["id"] ?? 0;
$user_id = $_SESSION["user_id"];

$stmt = $conn->prepare(
    "DELETE FROM tpp_entri
     WHERE id = ?
     AND user_id = ?"
);

$stmt->bind_param("ii", $id, $user_id);

$stmt->execute();

$stmt->close();

header("Location: history.php");
exit;