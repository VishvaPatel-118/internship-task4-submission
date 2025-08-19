<?php
include("../config/db.php");

if (isset($_GET["id"])) {
    $id = $_GET["id"];

    // prepare with $pdo (not $conn)
    $stmt = $pdo->prepare("DELETE FROM posts WHERE id = ?");
    $stmt->execute([$id]);

    header("Location: ../index.php");
    exit;
} else {
    echo "Invalid request!";
}
?>
