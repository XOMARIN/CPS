<?php
session_start();
include('config.php');
include('sessioncheck.php');
include('header.php');

$fee = isset($_POST['fee']) ? $_POST['fee'] : '';
$id = isset($_POST['id']) ? $_POST['id'] : '';

// Redirect if accessed directly without fee data
if (empty($fee) || empty($id)) {
// Ideally redirect or show error, but for now we'll just show the form empty or handle gracefully
}
?>

<div class="form-container">
    <div class="form-wrapper">
        <h1 class="form-title">Payment</h1>
        <p class="form-subtitle">Secure Payment Gateway</p>

        <form class="modern-form" method="post" action="paycomp.php">
            <div class="form-group">
                <label for="card">Card Number</label>
                <input type="text" id="card" name="card" placeholder="0000 0000 0000 0000" required />
            </div>

            <div class="form-group">
                <label for="fee">Total Amount</label>
                <input type="text" id="fee" name="fee" value="<?php echo htmlspecialchars($fee); ?>" readonly
                    style="background-color: #f0f0f0; cursor: not-allowed;" />
            </div>

            <input type="hidden" name="id" value="<?php echo htmlspecialchars($id); ?>">

            <div class="form-group">
                <button class="button button-primary form-button">Complete Payment</button>
            </div>
        </form>
    </div>
</div>

<?php include('footer.php'); ?>