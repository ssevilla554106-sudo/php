<?php
session_start();
$message = "";

if (isset($_GET["registered"])) {
    $message = "Registration successful! Please login.";
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = $_POST["username"];
    $password = $_POST["password"];

    if (!empty($username) && !empty($password)) {

        if ($username == $_SESSION["registered_user"] &&
            $password == $_SESSION["registered_pass"]) {

            $_SESSION["user"] = $username;

            // Cookie (1 hour)
            setcookie("remember_user", $username, time()+3600, "/");

            header("Location: dashboard.php");
            exit();
        } else {
            $message = "Invalid credentials.";
        }
    } else {
        $message = "All fields required.";
    }
}
?>

<link rel="stylesheet" href="style.css">

<div class="container">
    <h2>Login</h2>

    <?php if ($message != "") echo "<p class='error'>$message</p>"; ?>

    <form method="POST">
        <input type="text" name="username" placeholder="Username"
        value="<?php echo isset($_COOKIE['remember_user']) ? $_COOKIE['remember_user'] : ''; ?>">
        
        <input type="password" name="password" placeholder="Password">
        <button type="submit">Login</button>
    </form>

    <p>No account? <a href="signup.php">Signup</a></p>
</div>