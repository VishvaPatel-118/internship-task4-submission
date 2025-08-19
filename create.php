<?php
session_start();
include("../config/db.php");

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] == "user") {
    die("Access Denied: Only Admins & Editors can create posts.");
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = trim($_POST["title"]);
    $content = trim($_POST["content"]);
    $user_id = $_SESSION["user_id"];

    if (empty($title) || empty($content)) {
        $error = "All fields are required.";
    } else {
        $stmt = $pdo->prepare("INSERT INTO posts (title, content, user_id) VALUES (?, ?, ?)");
        $stmt->execute([$title, $content, $user_id]);
        header("Location: ../index.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Create Post</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <div class="card shadow-lg p-4">
        <h2 class="text-center mb-4">✍️ Create Post</h2>
        <?php if (!empty($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>
        <form method="post">
            <div class="mb-3">
                <label class="form-label">Title</label>
                <input type="text" name="title" class="form-control">
            </div>
            <div class="mb-3">
                <label class="form-label">Content</label>
                <textarea name="content" class="form-control" rows="6"></textarea>
            </div>
            <button type="submit" class="btn btn-success w-100">💾 Save Post</button>
        </form>
    </div>
</div>
</body>
</html>
