<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
// Determine the base URL so that assets and links work from any directory depth
$base_url = '/blog-app'; 
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP Blog App</title>
    <!-- Google Fonts: Inter -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo $base_url; ?>/css/style.css">
</head>
<body>
    <div class="container">
        <header class="top-nav">
            <h1><a href="<?php echo $base_url; ?>/index.php">My Blog</a></h1>
            <nav class="nav-links">
                <?php if(isset($_SESSION['user'])): ?>
                    <span style="margin-right: 1rem; color: var(--text-muted);">Hi, <?php echo htmlspecialchars($_SESSION['user']); ?></span>
                    <a href="<?php echo $base_url; ?>/index.php">Dashboard</a>
                    <a href="<?php echo $base_url; ?>/posts/view.php">All Posts</a>
                    <a href="<?php echo $base_url; ?>/auth/logout.php" class="btn btn-outline" style="margin-left: 1rem;">Logout</a>
                <?php else: ?>
                    <a href="<?php echo $base_url; ?>/auth/login.php">Login</a>
                    <a href="<?php echo $base_url; ?>/auth/register.php" class="btn">Register</a>
                <?php endif; ?>
            </nav>
        </header>
        <main>
