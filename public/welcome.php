<?php
require __DIR__ . '/common.php';

if (!isset($_SESSION['name'])) {
    redirect('index.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    checkForm();
    $_SESSION = [];
    session_destroy();
    redirect('index.php');
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Welcome</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<main class="card welcome">
    <h1>Welcome, <span><?= escape($_SESSION['name']) ?></span>!</h1>
    <p class="message success" role="status">You logged in successfully.</p>
    <form method="post">
        <input type="hidden" name="token" value="<?= escape($_SESSION['form_token']) ?>">
        <button type="submit">Log Out</button>
    </form>
</main>
</body>
</html>
