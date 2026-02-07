<?php
session_start();
include('config.php');

// If user is already logged in, redirect to dashboard
if (isset($_SESSION['log'])) {
    // Redirect admin to admin page, user to user dashboard
    if (isset($_SESSION['log1']) && $_SESSION['log1'] == 'admin') {
        header("location:admin.php");
    } else {
        header("location:dashboard.php");
    }
    exit();
}

$error_message = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = mysqli_real_escape_string($conn, $_POST['mail']);
    $pwd = $_POST['pass'];
    $passwrd = base64_encode($pwd);

    // Check for admin first
    if ($email == "admin@mail.com" && $pwd == "123456") {
        $_SESSION['log'] = "admin";
        $_SESSION['log1'] = "admin";
        header("location:admin.php");
        exit();
    }

    // Then check for regular user
    $qry = mysqli_query($conn, "SELECT * FROM user WHERE email='$email' AND password='$passwrd' ");
    
    if (mysqli_num_rows($qry) > 0) {
        $row = mysqli_fetch_array($qry);
        $_SESSION['log'] = $row;
        $_SESSION['log1'] = "user";
        header("location:dashboard.php");
        exit();
    } else {
        $error_message = "Invalid email or password.";
    }
}

include('header.php');
?>

<div class="form-container">
    <div class="form-wrapper">
        <h1 class="form-title">Sign In</h1>
        <p class="form-subtitle">Access your parking dashboard.</p>
        
        <?php if (!empty($error_message)): ?>
            <div class="error-banner"><?php echo $error_message; ?></div>
        <?php endif; ?>

        <form method="post" action="signin.php" class="modern-form">
            <div class="form-group">
                <label for="mail">Email</label>
                <input type="email" id="mail" name="mail" required>
            </div>
            <div class="form-group">
                <label for="pass">Password</label>
                <input type="password" id="pass" name="pass" required>
            </div>
            <div class="form-group">
                <button type="submit" class="button button-primary form-button">Sign In</button>
            </div>
        </form>
        <div class="form-footer">
            <p>Not a member? <a href="signup.php">Sign up now</a></p>
        </div>
    </div>
</div>

<?php
include('footer.php');
?>