<?php

session_start();

if(!isset($_SESSION['user'])){
    header("Location: ../auth/login.php");
    exit();
}

require_once "../config/db.php";

$result = $conn->query("SELECT * FROM posts ORDER BY created_at DESC");

?>

<?php require_once '../includes/header.php'; ?>

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
    <h2>All Posts</h2>
    <a href="create.php" class="btn">Create New Post</a>
</div>

<?php if($result->num_rows > 0): ?>
    <?php while($row = $result->fetch_assoc()): ?>
        <div class="card">
            <h3><?php echo htmlspecialchars($row['title']); ?></h3>
            <div class="post-meta">
                Posted on <?php echo date('F j, Y, g:i a', strtotime($row['created_at'])); ?>
            </div>
            
            <div style="margin-bottom: 1.5rem; white-space: pre-wrap;">
                <?php echo htmlspecialchars($row['content']); ?>
            </div>

            <div class="post-actions">
                <a href="edit.php?id=<?php echo $row['id']; ?>" class="btn btn-outline" style="padding: 0.25rem 0.75rem; font-size: 0.875rem;">Edit</a>
                <a href="delete.php?id=<?php echo $row['id']; ?>" class="btn btn-danger" style="padding: 0.25rem 0.75rem; font-size: 0.875rem;" onclick="return confirm('Are you sure you want to delete this post?');">Delete</a>
            </div>
        </div>
    <?php endwhile; ?>
<?php else: ?>
    <div class="card" style="text-align: center; padding: 3rem;">
        <p class="post-meta">No posts found.</p>
        <a href="create.php" class="btn">Be the first to post!</a>
    </div>
<?php endif; ?>

<?php require_once '../includes/footer.php'; ?>