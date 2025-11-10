<?php
session_start();

// Simple user authentication
$users = [
    'admin' => password_hash('admin123', PASSWORD_DEFAULT),
    'barista' => password_hash('coffee123', PASSWORD_DEFAULT),
    'user' => password_hash('user123', PASSWORD_DEFAULT)
];

$login_error = '';
$logout_message = '';

// Check if user was logged out
if (isset($_GET['logout']) && $_GET['logout'] == 'success') {
    $logout_message = "You have been successfully logged out!";
}

if (isset($_POST['login'])) {
    $input_username = $_POST['username'] ?? '';
    $input_password = $_POST['password'] ?? '';
    
    if (isset($users[$input_username]) && password_verify($input_password, $users[$input_username])) {
        $_SESSION['username'] = $input_username;
        $_SESSION['logged_in'] = true;
        header("Location: index.php");
        exit();
    } else {
        $login_error = "Invalid username or password!";
    }
}

// Redirect if already logged in
if (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true) {
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Blissful Brews ☕</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Pacifico&family=Quicksand:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <div class="login-page">
        <div class="login-container">
            <div class="login-logo">
                <div class="logo">Blissful Brews ☕</div>
                <p>Where every cup tells a story & laughter fills the air ✨</p>
            </div>
            
            <div class="login-card">
                <h2 class="section-title">Welcome Back! ☕</h2>
                <p class="section-subtitle">Sign in to access Blissful Brews</p>
                
                <?php if ($logout_message): ?>
                    <div class="logout-message">
                        <?php echo $logout_message; ?>
                    </div>
                <?php endif; ?>
                
                <?php if ($login_error): ?>
                    <div class="login-error">
                        <?php echo $login_error; ?>
                    </div>
                <?php endif; ?>
                
                <form method="POST" class="login-form">
                    <div class="form-group">
                        <label>Username</label>
                        <input type="text" name="username" required placeholder="Enter your username" value="<?php echo htmlspecialchars($_POST['username'] ?? ''); ?>">
                    </div>
                    
                    <div class="form-group">
                        <label>Password</label>
                        <input type="password" name="password" required placeholder="Enter your password">
                    </div>
                    
                    <button type="submit" name="login" class="btn btn-login">
                        ☕ Sign In
                    </button>
                </form>
                
                <div class="login-demo">
                    <h4>Demo Accounts:</h4>
                    <p><strong>Admin:</strong> admin / admin123</p>
                    <p><strong>Barista:</strong> barista / coffee123</p>
                    <p><strong>User:</strong> user / user123</p>
                </div>
                
                <div class="back-to-home">
                    <a href="index.php">← Back to Home</a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>