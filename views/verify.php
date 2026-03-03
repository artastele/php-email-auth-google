<?php include 'views/templates/header.php'; ?>

<h2>Email Verification</h2>

<?php
if ($message === true) {
    echo "<h2>Email verified successfully!</h2>";
    echo "<a href='index.php?action=login'>Login Now</a>";
} else {
    echo "<h2>Invalid or expired verification link.</h2>";
}
?>

<?php include 'views/templates/footer.php'; ?>