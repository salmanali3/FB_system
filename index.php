<?php include('db.php'); ?>
<html>
<head>
    <title>Feedback Form</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h2>🌟 Feedback Form</h2>
    <p>Please fill out the form below to send us your valuable feedback.</p>
    <form method="post" action="save_feedback.php">
        <input type="text" name="name" placeholder="Your Name" required>
        <input type="email" name="email" placeholder="Your Email" required>
        <textarea name="message" placeholder="Your Feedback" rows="5" required></textarea>
        <button type="submit">Submit Feedback</button>
    </form>
    <a href="view_feedback.php" class="view-link">📋 View All Feedback</a>
</div>
</body>
</html>