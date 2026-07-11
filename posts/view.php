<?php

session_start();

if(!isset($_SESSION['user'])){
    header("Location: ../auth/login.php");
    exit();
}

require_once "../config/db.php";

$limit = 5;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;

if($page < 1) $page = 1;

$offset = ($page -1) * $limit;

$search = "";
if(isset($_GET['search']) && $_GET['search'] != ""){

    $search = trim($_GET['search']);

    $keyword = "%".$search."%";

    // Total matching posts
    $countStmt = $conn->prepare(
        "SELECT COUNT(*) AS total
         FROM posts
         WHERE title LIKE ?
         OR content LIKE ?"
    );

    $countStmt->bind_param(
        "ss",
        $keyword,
        $keyword
    );

    $countStmt->execute();

    $totalPosts = $countStmt
        ->get_result()
        ->fetch_assoc()['total'];

    // Search + Pagination
    $stmt = $conn->prepare(
        "SELECT *
         FROM posts
         WHERE title LIKE ?
         OR content LIKE ?
         ORDER BY created_at DESC
         LIMIT ?
         OFFSET ?"
    );

    $stmt->bind_param(
        "ssii",
        $keyword,
        $keyword,
        $limit,
        $offset
    );

    $stmt->execute();

    $result = $stmt->get_result();

}else{

    $countStmt = $conn->prepare(
        "SELECT COUNT(*) AS total FROM posts"
    );

    $countStmt->execute();

    $totalPosts = $countStmt
        ->get_result()
        ->fetch_assoc()['total'];

    $stmt = $conn->prepare(
        "SELECT *
         FROM posts
         ORDER BY created_at DESC
         LIMIT ?
         OFFSET ?"
    );

    $stmt->bind_param(
        "ii",
        $limit,
        $offset
    );

    $stmt->execute();

    $result = $stmt->get_result();

}

$totalPages = ceil($totalPosts / $limit);

?>

<?php require_once '../includes/header.php'; ?>

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
    <h2>All Posts</h2>
    <a href="create.php" class="btn">+ Create New Post</a>
</div>

<?php if(isset($_SESSION['error'])): ?>
    <div class="message error">
        <?php 
        echo htmlspecialchars($_SESSION['error']);
        unset($_SESSION['error']);
        ?>
    </div>
<?php endif; ?>

<form method="GET" class="search-form">
    <input
        type="text"
        name="search"
        placeholder="Search posts by title or content..."
        value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>">
    <button type="submit" class="btn">Search</button>
    <?php if(isset($_GET['search']) && $_GET['search'] !== ""): ?>
        <a href="view.php" class="btn btn-outline" style="padding: 0.625rem 1rem;">Clear</a>
    <?php endif; ?>
</form>

<p class="post-meta" style="margin-bottom: 1.75rem;">
    Showing <strong><?php echo (int)$totalPosts; ?></strong> result<?php echo $totalPosts != 1 ? "s" : ""; ?>
    <?php if(!empty($search)): ?>
        for "<strong><?php echo htmlspecialchars($search); ?></strong>"
    <?php endif; ?>
</p>

<?php if($result->num_rows > 0): ?>
    <?php while($row = $result->fetch_assoc()): ?>
        <div class="card" style="padding: 1.25rem 1.5rem; margin-bottom: 1.25rem;">
            <h3 style="margin-bottom: 0.25rem; font-size: 1.2rem;"><?php echo htmlspecialchars($row['title']); ?></h3>
            <div class="post-meta" style="margin-bottom: 0.75rem; font-size: 0.825rem;">
                Published on <?php echo date('F j, Y \a\t g:i a', strtotime($row['created_at'])); ?>
            </div>
            
            <div class="post-content" style="margin-bottom: 0.85rem; white-space: normal; line-height: 1.6;"><?php echo nl2br(htmlspecialchars(trim($row['content']))); ?></div>

            <div class="post-actions" style="margin-top: 0.85rem; padding-top: 0.75rem;">
                <a href="edit.php?id=<?php echo $row['id']; ?>" class="btn btn-outline" style="padding: 0.35rem 0.85rem; font-size: 0.85rem;">Edit</a>
                <?php if(isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                    <a
                        href="delete.php?id=<?php echo $row['id']; ?>"
                        class="btn btn-danger"
                        style="padding: 0.35rem 0.85rem; font-size: 0.85rem;"
                        onclick="return confirm('Are you sure you want to permanently delete this post?');">
                        Delete
                    </a>
                <?php endif; ?>
            </div>
        </div>
    <?php endwhile; ?>
<?php else: ?>
    <div class="card" style="text-align: center; padding: 3.5rem 2rem;">
        <p class="post-meta" style="font-size: 1rem; margin-bottom: 1.5rem;">
            <?php
            if(!empty($search)) {
                echo "No posts found for <strong>'".htmlspecialchars($search)."'</strong>.";
            } else {
                echo "No posts published yet.";
            }
            ?>
        </p>
        <?php if(empty($search)): ?>
            <a href="create.php" class="btn">+ Publish Your First Post</a>
        <?php else: ?>
            <a href="view.php" class="btn btn-outline">View All Posts</a>
        <?php endif; ?>
    </div>
<?php endif; ?>

<?php if($totalPages > 1): ?>
    <div class="pagination" style="display: flex; justify-content: center; align-items: center; gap: 0.625rem; margin: 3.5rem auto 2rem; width: 100%; text-align: center; flex-wrap: wrap;">
        <?php if($page > 1): ?>
            <a class="page-link" href="?page=<?php echo $page - 1; ?>&search=<?php echo urlencode($search); ?>" title="Previous page" style="padding: 0 1rem;">← Prev</a>
        <?php endif; ?>

        <?php for($i = 1; $i <= $totalPages; $i++): ?>
            <a
                class="page-link <?php echo ($i == $page) ? 'active' : ''; ?>"
                href="?page=<?php echo $i; ?>&search=<?php echo urlencode($search); ?>">
                <?php echo $i; ?>
            </a>
        <?php endfor; ?>

        <?php if($page < $totalPages): ?>
            <a class="page-link" href="?page=<?php echo $page + 1; ?>&search=<?php echo urlencode($search); ?>" title="Next page" style="padding: 0 1rem;">Next →</a>
        <?php endif; ?>
    </div>
<?php endif; ?>

<?php require_once '../includes/footer.php'; ?>