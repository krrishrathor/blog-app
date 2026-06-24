<?php

session_start();

if(!isset($_SESSION['user'])){
    header("Location: ../auth/login.php");
    exit();
}

require_once "../config/db.php";

$id = $_GET['id'];

if($_SERVER['REQUEST_METHOD']=="POST"){

    $title = $_POST['title'];
    $content = $_POST['content'];

    $stmt = $conn->prepare(
        "UPDATE posts
         SET title=?, content=?
         WHERE id=?"
    );

    $stmt->bind_param(
        "ssi",
        $title,
        $content,
        $id
    );

    $stmt->execute();

    header("Location: view.php");

    exit();
}

$stmt = $conn->prepare("SELECT * FROM posts WHERE id=?");

$stmt->bind_param(
    "i",
    $id
);

$stmt->execute();

$post = $stmt->get_result()->fetch_assoc();

?>

<?php require_once '../includes/header.php'; ?>

<div class="card" style="max-width: 600px; margin: 0 auto;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
        <h2>Edit Post</h2>
        <a href="view.php" style="font-size: 0.875rem; color: var(--text-muted);">Back to Posts</a>
    </div>

    <form method="POST">
        <div>
            <label style="display: block; margin-bottom: 0.5rem; font-weight: 500;">Title</label>
            <input type="text" name="title" value="<?php echo htmlspecialchars($post['title']); ?>" required>
        </div>

        <div>
            <label style="display: block; margin-bottom: 0.5rem; font-weight: 500;">Content</label>
            <textarea name="content" required><?php echo htmlspecialchars($post['content']); ?></textarea>
        </div>

        <div style="display: flex; justify-content: flex-end; gap: 1rem; margin-top: 1rem;">
            <a href="view.php" class="btn btn-outline">Cancel</a>
            <button type="submit">Update Post</button>
        </div>
    </form>
</div>

<?php require_once '../includes/footer.php'; ?>