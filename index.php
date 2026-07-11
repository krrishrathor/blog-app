<?php
session_start();

if(!isset($_SESSION['user'])){
    header("Location: auth/login.php");
    exit();
}

require_once 'includes/header.php';
?>

<div class="card" style="text-align: center; padding: 3.5rem 2rem;">
    <h2 style="font-size: 1.75rem; margin-bottom: 1.25rem;">Welcome back, <?php echo htmlspecialchars($_SESSION['user']); ?>!</h2>
    <p class="post-meta" style="max-width: 480px; margin: 0 auto 2.5rem; font-size: 0.95rem;">
        Manage your blog posts, explore what others have published, or create new content directly from your dashboard.
    </p>
    
    <div style="display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap;">
        <a href="posts/create.php" class="btn" style="padding: 0.75rem 1.5rem;">+ Create New Post</a>
        <a href="posts/view.php" class="btn btn-outline" style="padding: 0.75rem 1.5rem;">Explore All Posts</a>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>