<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Contact Page</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <nav class="navbar">
        <a href="index.html">Home</a>
        <a href="about.html">About Me</a>
        <a href="contact.php">Contact</a>
    </nav>

    <h1>Contact Me</h1>
    <form id="contactForm" method="POST" onsubmit="return validateForm()">
        <label>Name:</label><br>
        <input type="text" id="name" name="userName"><br>
        
        <label>Email:</label><br>
        <input type="text" id="email" name="userEmail"><br>
        
        <label>Message:</label><br>
        <textarea name="userMsg"></textarea><br>
        
        <input type="submit" value="Send Message">
    </form>

    <div class="php-output">
        <?php
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $name = $_POST['userName'];
            $email = $_POST['userEmail'];
            echo "<h3>Form Submission Received:</h3>";
            echo "Name: " . htmlspecialchars($name) . "<br>";
            echo "Email: " . htmlspecialchars($email);
        }
        ?>
    </div>

    <script src="script.js"></script>
</body>
</html>