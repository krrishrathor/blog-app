<?php
session_start();

if(!isset($_SESSION['user'])){
    header("Location: auth/login.php");
    exit();
}

require_once 'includes/header.php';
?>

<div class="card" style="text-align: center; padding: 3rem 2rem;">
    <h2>Welcome to your Dashboard, <?php echo htmlspecialchars($_SESSION['user']); ?>!</h2>
    <p class="post-meta" style="margin-bottom: 2rem;">What would you like to do today?</p>
    
    <div style="display: flex; gap: 1rem; justify-content: center;">
        <a href="posts/create.php" class="btn">Create New Post</a>
        <a href="posts/view.php" class="btn btn-outline">View All Posts</a>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>