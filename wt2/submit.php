<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $_SESSION['formData'] = $_POST;

    header("Location: show.php");
    exit();
}

echo "Invalid Request!";
?>
