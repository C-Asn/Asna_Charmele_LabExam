<?php
require __DIR__ . '/common.php';

$name = '';
$email = '';
$agreed = false;
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    checkForm();
    $name = trim(field('name'));
    $email = strtolower(trim(field('email')));
    $password = field('password');
    $confirm = field('confirm_password');
    $agreed = field('terms') === 'yes';

    if ($name === '' || mb_strlen($name) > 100) {
        $errors[] = 'Enter your full name (up to 100 characters).';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Enter a valid email address.';
    }
    if (strlen($password) < 8 || strlen($password) > 72 || str_contains($password, "\0")) {
        $errors[] = 'Use a password between 8 and 72 bytes long, with no null characters.';
    }
    if ($confirm === '' || $password !== $confirm) {
        $errors[] = 'Re-enter your password exactly in Confirm Password.';
    }
    if (!$agreed) {
        $errors[] = 'Check the box to confirm this account is for the lab demo.';
    }

    if (!$errors) {
        $db = database();
        $query = $db->prepare(
            'INSERT INTO users (email, name, password_hash) VALUES (?, ?, ?)
             ON CONFLICT (email) DO NOTHING'
        );
        $query->execute([$email, $name, password_hash($password, PASSWORD_DEFAULT)]);

        if ($query->rowCount() === 1) {
            $_SESSION['registration_message'] = 'Account created successfully. You can now log in.';
            redirect('index.php');
        }

        $errors[] = 'An account already exists for this email.';
    }
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Register</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<main class="card register">
    <h1>Register <span>Now</span></h1>
    <?php if ($errors): ?>
        <ul class="message error" role="alert">
            <?php foreach ($errors as $error): ?>
                <li><?= escape($error) ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
    <form method="post" novalidate>
        <input type="hidden" name="token" value="<?= escape($_SESSION['form_token']) ?>">
        <div class="field">
            <label for="name">Full Name</label>
            <input id="name" name="name" autocomplete="name" maxlength="100" value="<?= escape($name) ?>" required>
        </div>
        <div class="field">
            <label for="email">Email</label>
            <input id="email" name="email" type="email" autocomplete="username"
                   value="<?= escape($email) ?>" required>
        </div>
        <div class="field">
            <label for="password">Password</label>
            <input id="password" name="password" type="password" autocomplete="new-password" required>
        </div>
        <div class="field">
            <label for="confirm_password">Confirm Password</label>
            <input id="confirm_password" name="confirm_password" type="password" autocomplete="new-password" required>
        </div>
        <label class="terms">
            <input type="checkbox" name="terms" value="yes" <?= $agreed ? 'checked' : '' ?> required>
            I agree to use this account for the lab demo.
        </label>
        <button type="submit">Create Account</button>
    </form>
    <p class="navigation">Already registered? <a href="index.php">Log in</a></p>
</main>
</body>
</html>
