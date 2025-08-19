<?php
session_start();
require_once __DIR__ . "/config/db.php";
$stmt = $pdo->query("SELECT p.*, u.username FROM posts p JOIN users u ON p.user_id = u.id ORDER BY created_at DESC");
$posts = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Blog - Home</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-4">
    <h1 class="text-center mb-4">📰 My Blog</h1>
    <div class="d-flex justify-content-between mb-3">
        <a href="posts/create.php" class="btn btn-primary">+ Create Post</a>
        <a href="dashboard.php" class="btn btn-secondary">🏠 Dashboard</a>
    </div>
    <?php foreach($posts as $post): ?>
        <div class="card mb-3 shadow-sm">
            <div class="card-body">
                <h2 class="card-title"><?= htmlspecialchars($post['title']) ?></h2>
                <p class="card-text"><?= nl2br(htmlspecialchars(substr($post['content'], 0, 200))) ?>...</p>
                <small class="text-muted">By <?= htmlspecialchars($post['username']) ?> on <?= $post['created_at'] ?></small>
                <div class="mt-3">
                    <a href="posts/edit.php?id=<?= $post['id'] ?>" class="btn btn-warning btn-sm">✏️ Edit</a>
                    <a href="posts/delete.php?id=<?= $post['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?')">🗑 Delete</a>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>
</body>
</html>
