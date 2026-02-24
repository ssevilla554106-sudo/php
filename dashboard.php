<?php
session_start();

// Protect page
if (!isset($_SESSION["user"])) {
    header("Location: index.php");
    exit();
}

$message = "";

// When form is submitted (POST)
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $title = trim($_POST["title"]);
    $category = trim($_POST["category"]);
    $content = trim($_POST["content"]);

    // Simple validation (required fields)
    if (empty($title) || empty($category) || empty($content)) {
        $message = "All fields are required.";
    } else {

        // Save post in SESSION
        $_SESSION["post"] = [
            "title" => $title,
            "category" => $category,
            "content" => $content
        ];

        // Redirect using GET
        header("Location: dashboard.php?post=success");
        exit();
    }
}
?>

<link rel="stylesheet" href="style.css">

<div class="container">
    <h2>Dashboard</h2>

    <p>Welcome, <?php echo $_SESSION["user"]; ?>!</p>

    <?php
    // Show cookie
    if (isset($_COOKIE["remember_user"])) {
        echo "<p>Cookie: " . $_COOKIE["remember_user"] . "</p>";
    }

    // Show validation error
    if ($message != "") {
        echo "<p class='error'>$message</p>";
    }

    // Show success message using GET
    if (isset($_GET["post"])) {
        echo "<p class='success'>Post successfully created!</p>";
    }
    ?>

    <hr>

    <h3>Create a Post</h3>

    <form method="POST">
        <input type="text" name="title" placeholder="Post Title">
        <input type="text" name="category" placeholder="Category">
        <textarea name="content" placeholder="Write your content here..." style="width:100%; height:80px;"></textarea>
        <br><br>
        <button type="submit">Post</button>
    </form>

    <hr>

    <h3>View Post (Using GET)</h3>

    <?php
    // Display stored post
    if (isset($_SESSION["post"])) {
        echo "<p><strong>Title:</strong> " . $_SESSION["post"]["title"] . "</p>";
        echo "<p><strong>Category:</strong> " . $_SESSION["post"]["category"] . "</p>";
        echo "<p><strong>Content:</strong> " . $_SESSION["post"]["content"] . "</p>";
    } else {
        echo "<p>No post yet.</p>";
    }
    ?>

    <br>
    <a href="logout.php"><button>Logout</button></a>
</div>