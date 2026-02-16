<?php
$message = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = htmlspecialchars($_POST["name"]);
    $email = htmlspecialchars($_POST["email"]);
    $msg = htmlspecialchars($_POST["message"]);

    if (!empty($name) && !empty($email) && !empty($msg)) {
        $to = "your@email.com"; // change this
        $subject = "Company Contact Form";
        $body = "Name: $name\nEmail: $email\n\nMessage:\n$msg";
        $headers = "From: $email";

        if (mail($to, $subject, $body, $headers)) {
            $message = "Message sent successfully!";
        } else {
            $message = "Message failed.";
        }
    } else {
        $message = "All fields are required.";
    }
}
?>
<?php include 'includes/header.php'; ?>
<br />
<br />
<br />

<section class="page">
<div class="contact-container">
    <h2>Contact Us</h2>
    <form action="#" method="POST">
        
        <div class="form-group">
            <label for="name">Full Name</label>
            <input type="text" id="name" name="name" required>
        </div>

        <div class="form-group">
            <label for="email">Email Address</label>
            <input type="email" id="email" name="email" required>
        </div>

        <div class="form-group">
            <label for="message">Your Message</label>
            <textarea id="message" name="message" rows="5" required></textarea>
        </div>

        <button type="submit">Send Message</button>

    </form>
</div>
    <br />
    <script src="script.js"></script>
    <?php include 'includes/footer.php'; ?>