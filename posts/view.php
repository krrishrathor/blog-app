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

    $totalPosts = $conn
        ->query("SELECT COUNT(*) AS total FROM posts")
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

<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:2rem;">
    <h2>All Posts</h2>

    <a href="create.php" class="btn">Create New Post</a>
</div>

<form method="GET" style="margin-bottom:2rem;display:flex;gap:10px;">

    <input
        type="text"
        name="search"
        placeholder="Search by title or content..."
        value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>"
        style="
            flex:1;
            padding:12px;
            border:1px solid #ddd;
            border-radius:8px;
        ">

    <button class="btn">
        Search
    </button>

    <?php if(isset($_GET['search']) && $_GET['search'] != ""): ?>

        <a href="view.php" class="btn btn-outline">
            Clear
        </a>

    <?php endif; ?>
    

</form>

<p class="post-meta">
    Showing <strong><?php echo $totalPosts; ?></strong>
    result<?php echo $totalPosts != 1 ? "s" : ""; ?>

    <?php if(!empty($search)): ?>
        for "<strong><?php echo htmlspecialchars($search); ?></strong>"
    <?php endif; ?>
</p>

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
        <p class="post-meta">
            <?php

            if(!empty($search))
                echo "No posts found for <strong>'".htmlspecialchars($search)."'</strong>.";
            else
                echo "No posts found.";

            ?>

        </p>
        <a href="create.php" class="btn">Be the first to post!</a>
    </div>
<?php endif; ?>

<?php if($totalPages > 1): ?>

<div style="
display:flex;
justify-content:center;
gap:8px;
margin-top:30px;
flex-wrap:wrap;
">

<?php if($page > 1): ?>

<a
class="btn btn-outline"
href="?page=<?php echo $page-1; ?>&search=<?php echo urlencode($search); ?>">
← Previous
</a>

<?php endif; ?>

<?php for($i=1;$i<=$totalPages;$i++): ?>

<a
class="btn <?php echo ($i==$page)?'':'btn-outline'; ?>"
style="<?php echo ($i==$page)?'background:#2563eb;color:white;':''; ?>"
href="?page=<?php echo $i; ?>&search=<?php echo urlencode($search); ?>">

<?php echo $i; ?>

</a>

<?php endfor; ?>

<?php if($page < $totalPages): ?>

<a
class="btn btn-outline"
href="?page=<?php echo $page+1; ?>&search=<?php echo urlencode($search); ?>">
Next →
</a>

<?php endif; ?>

</div>

<?php endif; ?>

<!--  -->


<?php require_once '../includes/footer.php'; ?>