<?php

session_start();

require_once "../config/db.php";

$message = "";

if($_SERVER["REQUEST_METHOD"] == "POST"){
    $username = $_POST["username"];
    $password = $_POST["password"];

    $stmt = $conn->prepare("SELECT * FROM users WHERE username=?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();
    if($result->num_rows == 1){

        $user = $result->fetch_assoc();

        if(password_verify($password, $user['password'])){
            $_SESSION['user'] = $user['username'];
            
            header("Location: ../index.php");

            exit();

        } 
        else {
            $message = "Invalid Password";
        }

    } 

    else {
        $message = "User Not Found";
    }
}
?>

<?php require_once '../includes/header.php'; ?>

<div class="card" style="max-width: 400px; margin: 0 auto;">
    <h2 style="text-align: center; margin-bottom: 1.5rem;">Welcome Back</h2>
    
    <?php if($message): ?>
        <div class="message <?php echo strpos(strtolower($message), 'invalid') !== false || strpos(strtolower($message), 'not found') !== false ? 'error' : ''; ?>">
            <?php echo htmlspecialchars($message); ?>
        </div>
    <?php endif; ?>

    <form method="POST">
        <div>
            <label style="display: block; margin-bottom: 0.5rem; font-weight: 500;">Username</label>
            <input type="text" name="username" placeholder="Enter your username" required>
        </div>

        <div>
            <label style="display: block; margin-bottom: 0.5rem; font-weight: 500;">Password</label>
            <input type="password" name="password" placeholder="Enter your password" required>
        </div>

        <button type="submit" style="width: 100%; margin-top: 1rem;">Login</button>
    </form>

    <div style="text-align: center; margin-top: 1.5rem; color: var(--text-muted); font-size: 0.875rem;">
        Don't have an account? <a href="register.php">Register here</a>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>