<?php
session_start();
include("../config/db.php");

if (isset($_GET["id"])) {
    $id = $_GET["id"];
    $stmt = $pdo->prepare("SELECT * FROM posts WHERE id = ?");
    $stmt->execute([$id]);
    $post = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$post) { echo "Post not found!"; exit; }
} else { echo "Invalid request!"; exit; }

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = $_POST["title"];
    $content = $_POST["content"];
    $stmt = $pdo->prepare("UPDATE posts SET title = ?, content = ? WHERE id = ?");
    $stmt->execute([$title, $content, $id]);
    $_SESSION["message"] = "Post updated successfully!";
    header("Location: ../index.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Post</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <div class="card shadow-lg p-4">
        <h2 class="text-center mb-4">✏️ Edit Post</h2>
        <form method="POST">
            <div class="mb-3">
                <label class="form-label">Post Title</label>
                <input type="text" name="title" class="form-control" value="<?= htmlspecialchars($post['title']); ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Post Content</label>
                <textarea name="content" class="form-control" rows="6" required><?= htmlspecialchars($post['content']); ?></textarea>
            </div>
            <div class="d-flex justify-content-between">
                <a href="../index.php" class="btn btn-secondary">⬅ Back</a>
                <button type="submit" class="btn btn-success">💾 Update</button>
            </div>
        </form>
    </div>
</div>
</body>
</html>
