<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once "../config/db.php";

$message = "";

if($_SERVER["REQUEST_METHOD"] == "POST"){
    $username = $_POST["username"];
    $password = password_hash($_POST["password"], PASSWORD_DEFAULT);
    $sql = "INSERT INTO users(username, password) VALUES(?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $username, $password);

    $check = $conn->prepare(
    "SELECT id FROM users WHERE username=?"
);

    $check->bind_param(
        "s",
        $username
    );

    $check->execute();

    $result = $check->get_result();

    if($result->num_rows > 0){

        $message = "Username already exists!";

    } else {

        $password = password_hash(
            $_POST["password"],
            PASSWORD_DEFAULT
        );

        $stmt = $conn->prepare(
            "INSERT INTO users(username,password)
            VALUES(?,?)"
        );

        $stmt->bind_param(
            "ss",
            $username,
            $password
        );

        $stmt->execute();

        $message = "Registration Successful!";
    }
}

?>

<?php require_once '../includes/header.php'; ?>

<div class="card" style="max-width: 400px; margin: 0 auto;">
    <h2 style="text-align: center; margin-bottom: 1.5rem;">Create an Account</h2>
    
    <?php if($message): ?>
        <div class="message <?php echo strpos(strtolower($message), 'exists') !== false ? 'error' : ''; ?>">
            <?php echo htmlspecialchars($message); ?>
        </div>
    <?php endif; ?>

    <form method="POST">
        <div>
            <label style="display: block; margin-bottom: 0.5rem; font-weight: 500;">Username</label>
            <input type="text" name="username" placeholder="Choose a username" required>
        </div>

        <div>
            <label style="display: block; margin-bottom: 0.5rem; font-weight: 500;">Password</label>
            <input type="password" name="password" placeholder="Choose a password" required>
        </div>

        <button type="submit" style="width: 100%; margin-top: 1rem;">Register</button>
    </form>

    <div style="text-align: center; margin-top: 1.5rem; color: var(--text-muted); font-size: 0.875rem;">
        Already have an account? <a href="login.php">Login here</a>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>