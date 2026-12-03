<?php
require __DIR__ . '/common.php';

$email = '';
$error = '';
$success = $_SESSION['registration_message'] ?? '';
unset($_SESSION['registration_message']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    checkForm();
    $email = strtolower(trim(field('email')));
    $password = field('password');

    if ($email === '' || $password === '') {
        $error = 'Enter your email and password.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Enter a valid email address.';
    } else {
        $db = database();
        $query = $db->prepare('SELECT name, password_hash FROM users WHERE email = ?');
        $query->execute([$email]);
        $user = $query->fetch();

        if ($user && password_verify($password, $user['password_hash'])) {
            session_regenerate_id(true);
            $_SESSION['name'] = $user['name'];
            redirect('welcome.php');
        }

        $error = 'The email or password is incorrect.';
    }
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Log In</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<main class="card login">
    <h1>WELCOME <span>BACK</span>!</h1>
    <p class="navigation">First time here? <a href="register.php">Register for free</a></p>
    <?php if ($success): ?>
        <p class="message success" role="status"><?= escape($success) ?></p>
    <?php endif; ?>
    <?php if ($error): ?>
        <p class="message error" role="alert"><?= escape($error) ?></p>
    <?php endif; ?>
    <form method="post" novalidate>
        <input type="hidden" name="token" value="<?= escape($_SESSION['form_token']) ?>">
        <div class="field">
            <label for="email">Email:</label>
            <input id="email" name="email" type="email" autocomplete="username"
                   value="<?= escape($email) ?>" required>
        </div>
        <div class="field">
            <label for="password">Password:</label>
            <input id="password" name="password" type="password" autocomplete="current-password" required>
        </div>
        <details class="password-help">
            <summary>Forgot password?</summary>
            <p>Password reset is unavailable in this lab project.</p>
        </details>
        <button type="submit">Log In</button>
    </form>
</main>
</body>
</html>
