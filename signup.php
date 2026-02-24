<?php
session_start();
$errors = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = trim($_POST["username"]);
    $email = trim($_POST["email"]);
    $password = $_POST["password"];
    $confirmPassword = $_POST["confirm_password"];

    // 1. Required fields
    if (empty($username) || empty($email) || empty($password) || empty($confirmPassword)) {
        $errors[] = "All fields are required.";
    }

    // 2. Email validation
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email format.";
    }

    // 3. Password length
    if (strlen($password) < 6) {
        $errors[] = "Password must be at least 6 characters.";
    }

    // 4. Password confirmation
    if ($password !== $confirmPassword) {
        $errors[] = "Passwords do not match.";
    }

    if (empty($errors)) {
        $_SESSION["registered_user"] = $username;
        $_SESSION["registered_pass"] = $password;

        header("Location: index.php?registered=success");
        exit();
    }
}
?>

<link rel="stylesheet" href="style.css">

<div class="container">
    <h2>Signup</h2>

    <?php
    foreach ($errors as $error) {
        echo "<p class='error'>$error</p>";
    }
    ?>

    <form method="POST">
        <input type="text" name="username" placeholder="Username">
        <input type="text" name="email" placeholder="Email">
        <input type="password" name="password" placeholder="Password">
        <input type="password" name="confirm_password" placeholder="Confirm Password">
        <button type="submit">Register</button>
    </form>

    <p>Already have an account? <a href="index.php">Login</a></p>
</div>