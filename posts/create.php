<?php

session_start();

if(!isset($_SESSION['user'])){
    header("Location: ../auth/login.php");
    exit();
}

require_once "../config/db.php";

$message = "";

if($_SERVER["REQUEST_METHOD"] == "POST"){

    $title = trim($_POST["title"]);
    $content = trim($_POST["content"]);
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

        $stmt = $conn->prepare("INSERT INTO posts(title,content) VALUES(?,?)");

        $stmt->bind_param(
            "ss",
            $title,
            $content
        );

        if($stmt->execute()){
            $message = "Post Created Successfully!";
            
        }
        else{
            $message = "Something went wrong while creating the post.";
        }

    }
}
?>

<?php require_once '../includes/header.php'; ?>

<div class="card" style="max-width: 650px; margin: 1rem auto;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.75rem; padding-bottom: 1rem; border-bottom: 1px solid var(--border);">
        <h2 style="margin-bottom: 0;">Create New Post</h2>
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

    <?php if($message): ?>
        <div class="message <?php echo strpos(strtolower($message), 'wrong') !== false ? 'error' : ''; ?>">
            <?php echo htmlspecialchars($message); ?>
        </div>
    <?php endif; ?>

    <form method="POST" novalidate>
        <div class="form-group">
            <label for="title">Post Title</label>
            <input type="text" id="title" name="title" placeholder="Enter an engaging title for your post..." value="<?php echo isset($_POST['title']) && empty($message) ? htmlspecialchars($_POST['title']) : ''; ?>" required autofocus>
        </div>

        <div class="form-group">
            <label for="content">Post Content</label>
            <textarea id="content" name="content" placeholder="Write your post content here..." required><?php echo isset($_POST['content']) && empty($message) ? htmlspecialchars($_POST['content']) : ''; ?></textarea>
        </div>

        <div style="display: flex; justify-content: flex-end; gap: 0.75rem; margin-top: 1.75rem; padding-top: 1.25rem; border-top: 1px solid var(--border);">
            <a href="view.php" class="btn btn-outline">Cancel</a>
            <button type="submit" class="btn">Publish Post</button>
        </div>
    </form>
</div>

<?php require_once '../includes/footer.php'; ?>