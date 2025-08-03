<?php include('db.php'); ?>
<html>
<head>
    <title>All Feedback</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h2>📋 Submitted Feedback</h2>
    <table>
        <tr><th>Name</th><th>Email</th><th>Message</th><th>Action</th></tr>
        <?php
        $res = $conn->query("SELECT * FROM feedbacks");
        while ($row = $res->fetch_assoc()) {
            echo "<tr>
            <td>{$row['name']}</td>
            <td>{$row['email']}</td>
            <td>{$row['message']}</td>
            <td><a href='delete_feedback.php?id={$row['id']}'>❌ Delete</a></td>
            </tr>";
        }
        ?>
    </table>
    <a href="index.php" class="back-link">⬅️ Back to Form</a>
</div>
</body>
</html>