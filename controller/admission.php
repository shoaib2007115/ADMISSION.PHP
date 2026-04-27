<?php
// controller/admission.php

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // 1. Sanitize Data
    $name    = filter_input(INPUT_POST, 'name', FILTER_SANITIZE_SPECIAL_CHARS);
    $email   = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
    $phone   = filter_input(INPUT_POST, 'phone', FILTER_SANITIZE_NUMBER_INT);
    $dob     = $_POST['dob'];
    $age     = filter_input(INPUT_POST, 'age', FILTER_VALIDATE_INT);
    $address = filter_input(INPUT_POST, 'address', FILTER_SANITIZE_SPECIAL_CHARS);
    $payment = $_POST['payment_gateway'] ?? '';
    $trx_id  = filter_input(INPUT_POST, 'trx_id', FILTER_SANITIZE_SPECIAL_CHARS);

    $errors = [];

    // 2. Strict Validation Logic
    if (empty($name) || strlen($name) < 3) {
        $errors[] = "Name is too short (minimum 3 characters).";
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Please enter a valid email address.";
    }

    if (empty($phone) || strlen($phone) < 11) {
        $errors[] = "Phone number must be at least 11 digits.";
    }

    if (!$age || $age < 5 || $age > 100) {
        $errors[] = "Age must be between 5 and 100.";
    }

    if (empty($dob)) {
        $errors[] = "Date of Birth is required.";
    }

    // Payment Logic
    if ($payment === 'bkash' && empty($trx_id)) {
        $errors[] = "Transaction ID is required for bKash payments.";
    }

    // 3. Result Display
    echo "<!DOCTYPE html><html><head><link href='https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css' rel='stylesheet'></head><body class='p-5 container'>";
    
    if (empty($errors)) {
        echo "<div class='alert alert-success'><h4>Admission Validated!</h4>";
        echo "Data for <strong>$name</strong> is ready for processing.</div>";
        echo "<ul class='list-group mt-3'>";
        echo "<li class='list-group-item'><strong>Method:</strong> " . ucfirst($payment) . "</li>";
        if ($payment === 'bkash') echo "<li class='list-group-item'><strong>TrxID:</strong> $trx_id</li>";
        echo "</ul>";
        echo "<p class='mt-3'><a href='../index.php' class='btn btn-outline-primary'>New Admission</a></p>";
    } else {
        echo "<div class='alert alert-danger'><h4>Please Fix the Following:</h4><ul>";
        foreach ($errors as $error) {
            echo "<li>$error</li>";
        }
        echo "</ul></div>";
        echo "<a href='javascript:history.back()' class='btn btn-secondary'>Go Back</a>";
    }

    echo "</body></html>";

} else {
    // If someone tries to access this file directly via URL
    header("Location: ../index.php");
    exit();
}