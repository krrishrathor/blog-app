<?php

session_start();

if(!isset($_SESSION['user'])){
    header("Location: ../auth/login.php");
    exit();
}

require_once "../config/db.php";

$message = "";

if($_SERVER["REQUEST_METHOD"] == "POST"){

    $title = $_POST["title"];
    $content = $_POST["content"];

    $stmt = $conn->prepare("INSERT INTO posts(title,content) VALUES(?,?)");

    $stmt->bind_param("ss", $title, $content);

    if($stmt->execute()){

        $message = "Post Created Successfully!";

    }
}
?>

<?php require_once '../includes/header.php'; ?>

<div class="card" style="max-width: 600px; margin: 0 auto;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
        <h2>Create Post</h2>
        <a href="view.php" style="font-size: 0.875rem; color: var(--text-muted);">Back to Posts</a>
    </div>
    
    <?php if($message): ?>
        <div class="message">
            <?php echo htmlspecialchars($message); ?>
        </div>
    <?php endif; ?>

    <form method="POST">
        <div>
            <label style="display: block; margin-bottom: 0.5rem; font-weight: 500;">Title</label>
            <input type="text" name="title" placeholder="Enter post title" required>
        </div>

        <div>
            <label style="display: block; margin-bottom: 0.5rem; font-weight: 500;">Content</label>
            <textarea name="content" placeholder="Write your post content here..." required></textarea>
        </div>

        <div style="display: flex; justify-content: flex-end; gap: 1rem; margin-top: 1rem;">
            <a href="../index.php" class="btn btn-outline">Cancel</a>
            <button type="submit">Publish Post</button>
        </div>
    </form>
</div>

<?php require_once '../includes/footer.php'; ?>