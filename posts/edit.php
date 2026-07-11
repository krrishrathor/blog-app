<?php

session_start();

if(!isset($_SESSION['user'])){
    header("Location: ../auth/login.php");
    exit();
}

require_once "../config/db.php";

$id = $_GET['id'];

if($_SERVER['REQUEST_METHOD']=="POST"){

    $title = trim($_POST['title']);
    $content = trim($_POST['content']);
    
    $errors = [];

    /* Title Validation */

    if(empty($title)){
        $errors[] = "Title is required.";
    }
    elseif(strlen($title) < 3){
        $errors[] = "Title must be at least 3 characters.";
    }
    elseif(strlen($title) > 255){
        $errors[] = "Title cannot exceed 255 characters.";
    }

    /* Content Validation */

    if(empty($content)){
        $errors[] = "Content is required.";
    }
    elseif(strlen($content) < 5){
        $errors[] = "Content must be at least 5 characters.";
    }
    elseif(strlen($content) > 5000){
        $errors[] = "Content cannot exceed 5000 characters.";
    }

    if(empty($errors)){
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

<div class="card" style="max-width: 650px; margin: 1rem auto;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.75rem; padding-bottom: 1rem; border-bottom: 1px solid var(--border);">
        <h2 style="margin-bottom: 0;">Edit Post</h2>
        <a href="view.php" class="btn btn-outline" style="padding: 0.4rem 0.85rem; font-size: 0.85rem;">← Back to Posts</a>
    </div>

    <?php if(!empty($errors)): ?>
        <div class="message error">
            <ul>
                <?php foreach($errors as $error): ?>
                    <li><?php echo htmlspecialchars($error); ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="POST" novalidate>
        <div class="form-group">
            <label for="title">Post Title</label>
            <input type="text" id="title" name="title" value="<?php echo htmlspecialchars($post['title'] ?? ''); ?>" required autofocus>
        </div>

        <div class="form-group">
            <label for="content">Post Content</label>
            <textarea id="content" name="content" required><?php echo htmlspecialchars($post['content'] ?? ''); ?></textarea>
        </div>

        <div style="display: flex; justify-content: flex-end; gap: 0.75rem; margin-top: 1.75rem; padding-top: 1.25rem; border-top: 1px solid var(--border);">
            <a href="view.php" class="btn btn-outline">Cancel</a>
            <button type="submit" class="btn">Update Post</button>
        </div>
    </form>
</div>

<?php require_once '../includes/footer.php'; ?>