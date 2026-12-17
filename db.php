<?php
$conn = mysqli_connect("localhost", "root", "", "BloodDonation");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>
