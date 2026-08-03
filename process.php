<?php
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$subject = trim($_POST['subject'] ?? '');
$message = trim($_POST['message'] ?? '');
$errors = [];

if ($name === '') {
    $errors[] = 'Please enter your name.';
}

if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'Please enter a valid email address.';
}

if ($subject === '') {
    $errors[] = 'Please enter a subject.';
}

if ($message === '') {
    $errors[] = 'Please enter your message.';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Form Result</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <div class="glass-form">
            <?php if (!empty($errors)): ?>
                <h1>Oops!</h1>
                <ul>
                    <?php foreach ($errors as $error): ?>
                        <li><?php echo htmlspecialchars($error); ?></li>
                    <?php endforeach; ?>
                </ul>
                <a class="link-btn" href="index.php">Try again</a>
            <?php else: ?>
                <?php
                $stmt = $conn->prepare('INSERT INTO contacts (name, email, subject, message) VALUES (?, ?, ?, ?)');
                $stmt->bind_param('ssss', $name, $email, $subject, $message);

                if ($stmt->execute()) {
                    echo '<h1>Thank You!</h1>';
                    echo '<p>Your message has been sent successfully.</p>';
                    echo '<p><strong>Name:</strong> ' . htmlspecialchars($name) . '</p>';
                    echo '<p><strong>Email:</strong> ' . htmlspecialchars($email) . '</p>';
                    echo '<p><strong>Subject:</strong> ' . htmlspecialchars($subject) . '</p>';
                    echo '<a class="link-btn" href="index.php">Send another message</a>';
                } else {
                    echo '<h1>Submission failed</h1>';
                    echo '<p>Unable to save your message right now.</p>';
                    echo '<a class="link-btn" href="index.php">Try again</a>';
                }
                $stmt->close();
                $conn->close();
                ?>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
