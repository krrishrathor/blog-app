<?php

session_start();

require_once "../config/db.php";

$message = "";

if($_SERVER["REQUEST_METHOD"] == "POST"){
    $username = trim($_POST["username"]);
    $password = $_POST["password"];
    $errors = [];

    /* Username Validation */

    if(empty($username)){
        $errors[] = "Username is required.";
    }
    elseif(strlen($username) < 3){
        $errors[] = "Username must be at least 3 characters.";
    }
    elseif(strlen($username) > 30){
        $errors[] = "Username cannot exceed 30 characters.";
    }
    elseif(!preg_match('/^[a-zA-Z0-9_]+$/', $username)){
        $errors[] = "Username can only contain letters, numbers, and underscores.";
    }

    /* Password Validation */

    if(empty($password)){
        $errors[] = "Password is required.";
    }
    elseif(strlen($password) < 6){
        $errors[] = "Password must be at least 6 characters.";
    }
    elseif(strlen($password) > 50){
        $errors[] = "Password cannot exceed 50 characters.";
    }

    if(empty($errors)){
        $stmt = $conn->prepare("SELECT * FROM users WHERE username=?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();
        if($result->num_rows == 1){

            $user = $result->fetch_assoc();

            if(password_verify($password, $user['password'])){
                $_SESSION['user'] = $user['username'];
                $_SESSION['role'] = $user['role'];
            
                header("Location: ../index.php");

                exit();

            } 
            else {
                $message = "Invalid username or password.";
            }

        } 

        else {
            $message = "Invalid username or password.";
        }
    }
}
?>

<?php require_once '../includes/header.php'; ?>

<div class="card" style="max-width: 420px; margin: 1rem auto;">
    <h2 style="text-align: center; margin-bottom: 0.5rem;">Welcome Back</h2>
    <p class="post-meta" style="text-align: center; margin-bottom: 1.75rem;">Sign in to continue to your account</p>
    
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
        <div class="message error">
            <?php echo htmlspecialchars($message); ?>
        </div>
    <?php endif; ?>

    <form method="POST" novalidate>
        <div class="form-group">
            <label for="username">Username</label>
            <input type="text" id="username" name="username" placeholder="Enter your username" required autofocus>
        </div>

        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" placeholder="Enter your password" required>
        </div>

        <button type="submit" class="btn" style="width: 100%; margin-top: 0.75rem; padding: 0.75rem;">Sign In</button>
    </form>

    <div style="text-align: center; margin-top: 1.75rem; padding-top: 1.25rem; border-top: 1px solid var(--border); color: var(--text-muted); font-size: 0.875rem;">
        Don't have an account? <a href="register.php" style="font-weight: 600;">Register here</a>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>