<?php
session_start();
if (!isset($_SESSION["user_id"])) {
    header("Location: auth/login.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <div class="card shadow-lg p-4">
        <h1 class="text-center">📊 Welcome to Dashboard</h1>
        <div class="text-center mt-4">
            <?php if ($_SESSION["role"] == "admin" || $_SESSION["role"] == "editor"): ?>
                <a href="posts/create.php" class="btn btn-primary m-2">✍️ Create Post</a>
            <?php endif; ?>
            <a href="index.php" class="btn btn-info m-2">📄 View Posts</a>
            <a href="auth/logout.php" class="btn btn-danger m-2">🚪 Logout</a>
        </div>
    </div>
</div>
</body>
</html>
