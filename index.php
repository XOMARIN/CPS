<?php
session_start();
include('config.php');
include('header.php'); // Includes the new Apple-style header
?>

<section class="hero-section">
    <div class="hero-content">
        <h1 class="hero-title">The Future of Parking.</h1>
        <h2 class="hero-subtitle">Simple, smart, and seamless. Right from your phone.</h2>
        <div class="hero-cta">
            <a href="signup.php" class="button button-primary">Get Started</a>

        </div>
    </div>
</section>

<section class="features-section">
    <div class="feature">
        <h3>Intelligent Slot Detection</h3>
        <p>Our smart sensors find you the best available spot in real-time.</p>
    </div>
    <div class="feature">
        <h3>Seamless Payments</h3>
        <p>Pay with your saved card, right from the app. No cash, no hassle.</p>
    </div>
    <div class="feature">
        <h3>Total Security</h3>
        <p>24/7 monitoring and OTP-based access ensure your vehicle is always safe.</p>
    </div>
</section>

<?php
include('footer.php'); // Includes the new Apple-style footer
?>