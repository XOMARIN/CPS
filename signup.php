<?php
session_start();
include('config.php');

// If user is already logged in, redirect to dashboard
if (isset($_SESSION['log'])) {
    header("location:dashboard.php");
    exit();
}

$error_message = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Sanitize and retrieve POST data
    $name = htmlspecialchars(ucfirst($_POST['name']), ENT_QUOTES, 'UTF-8');
    $email = htmlspecialchars($_POST['email'], ENT_QUOTES, 'UTF-8');
    $address = htmlspecialchars($_POST['address'], ENT_QUOTES, 'UTF-8');
    $aadhar = htmlspecialchars($_POST['aadhar'], ENT_QUOTES, 'UTF-8');
    $contact = htmlspecialchars($_POST['contact'], ENT_QUOTES, 'UTF-8');
    $pass = $_POST['pass'];
    $repass = $_POST['repass'];

    if (empty($name) || empty($email) || empty($pass) || empty($contact) || empty($aadhar) || empty($address)) {
        $error_message = "All fields are required.";
    }
    else if ($pass != $repass) {
        $error_message = "Passwords do not match.";
    } else {
        $qry = mysqli_query($conn, "SELECT * FROM user WHERE email='$email'");
        if (mysqli_num_rows($qry) > 0) {
            $error_message = "An account with this email already exists.";
        } else {
            // Generate new user ID from count.txt
            $file = 'count.txt';
            $uniq = file_get_contents($file);
            $uid = $uniq + 1;
            
            $passwrd = base64_encode($pass);

            $sql = mysqli_query($conn, "INSERT INTO user (name, email, password, contact, aadhar, address, useruid) VALUES ('$name', '$email', '$passwrd', '$contact', '$aadhar', '$address', '$uid')");

            if ($sql) {
                file_put_contents($file, $uid); // Update count only on successful insert
                
                // Automatically log the user in
                $qry_login = mysqli_query($conn, "SELECT * FROM user WHERE email='$email'");
                $row = mysqli_fetch_array($qry_login);
                $_SESSION['log'] = $row;
                $_SESSION['log1'] = "user";
                header("location:dashboard.php");
                exit();
            } else {
                $error_message = "Registration failed. Please try again.";
            }
        }
    }
}

include('header.php');
?>

<div class="form-container">
    <div class="form-wrapper">
        <h1 class="form-title">Create Account</h1>
        <p class="form-subtitle">Get started with seamless parking.</p>
        
        <?php if (!empty($error_message)): ?>
            <div class="error-banner"><?php echo $error_message; ?></div>
        <?php endif; ?>

        <form method="post" action="signup.php" class="modern-form">
            <div class="form-group">
                <label for="name">Full Name</label>
                <input type="text" id="name" name="name" required>
            </div>
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" required>
            </div>
            <div class="form-group">
                <label for="contact">Contact Number</label>
                <input type="text" id="contact" name="contact" required>
            </div>
            <div class="form-group">
                <label for="address">Address</label>
                <input type="text" id="address" name="address" required>
            </div>
            <div class="form-group">
                <label for="aadhar">Aadhar Number</label>
                <input type="text" id="aadhar" name="aadhar" required>
            </div>
            <div class="form-group">
                <label for="pass">Password</label>
                <input type="password" id="pass" name="pass" required>
            </div>
            <div class="form-group">
                <label for="repass">Repeat Password</label>
                <input type="password" id="repass" name="repass" required>
            </div>
            <div class="form-group">
                <button type="submit" class="button button-primary form-button">Sign Up</button>
            </div>
        </form>
        <div class="form-footer">
            <p>Already have an account? <a href="signin.php">Sign in</a></p>
        </div>
    </div>
</div>

<?php
include('footer.php');
?>