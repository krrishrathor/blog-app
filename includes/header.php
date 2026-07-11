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
    <link rel="stylesheet" href="<?php echo $base_url; ?>/css/style.css?v=<?php echo file_exists(__DIR__ . '/../css/style.css') ? filemtime(__DIR__ . '/../css/style.css') : time(); ?>">
</head>
<body>
    <div class="container">
        <header class="top-nav">
            <div style="display: flex; align-items: center; gap: 2rem;">
                <h1><a href="<?php echo $base_url; ?>/index.php"><span class="logo-dot"></span>My Blog</a></h1>
                <nav class="nav-links" style="display: flex; align-items: center; gap: 1.25rem;">
                    <a href="<?php echo $base_url; ?>/index.php">Dashboard</a>
                    <a href="<?php echo $base_url; ?>/posts/view.php">All Posts</a>
                </nav>
            </div>
            <nav class="nav-links" style="display: flex; align-items: center; gap: 0.85rem;">
                <?php if(isset($_SESSION['user'])): ?>
                    <span style="color: var(--text-main); font-weight: 500; display: inline-flex; align-items: center; gap: 0.35rem;">
                        Hi, <?php echo htmlspecialchars($_SESSION['user']); ?>
                        <?php if(isset($_SESSION['role'])): ?>
                            <span style="color: var(--text-muted);">:</span>
                            <span style="color: var(--primary); font-weight: 600;"><?php echo htmlspecialchars($_SESSION['role']); ?></span>
                        <?php endif; ?>
                    </span>
                    <a href="<?php echo $base_url; ?>/auth/logout.php" class="btn btn-outline" style="padding: 0.4rem 0.85rem; font-size: 0.85rem; margin-left: 0.25rem;">Logout</a>
                <?php else: ?>
                    <a href="<?php echo $base_url; ?>/auth/login.php">Login</a>
                    <a href="<?php echo $base_url; ?>/auth/register.php" class="btn" style="padding: 0.45rem 1rem;">Register</a>
                <?php endif; ?>
            </nav>
        </header>
        <main>
