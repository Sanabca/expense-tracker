<?php
/** @var string $csrfToken */
/** @var array<int, string> $errors */
/** @var array{name?: string, email?: string} $old */
$pageTitle = 'Register - Expense Tracker';
require __DIR__ . '/../header.php';
?>
    <h2>Create Account</h2>

    <?php if (!empty($errors)) { ?>
        <ul style="color: red;">
            <?php foreach ($errors as $error) { ?>
                <li><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></li>
            <?php } ?>
        </ul>
    <?php } ?>
    
    <form action="" method="POST">
        <!-- CSRF Token -->
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">

        <div>
            <label for="name">Name</label><br>
            <input
                type="text"
                id="name"
                name="name"
                value="<?= htmlspecialchars($old['name'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                required
            >
        </div>
        <br>

        <div>
            <label for="email">Email</label><br>
            <input
                type="email"
                id="email"
                name="email"
                value="<?= htmlspecialchars($old['email'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                required
            >
        </div>
        <br>

        <div>
            <label for="password">Password</label><br>
            <input
                type="password"
                id="password"
                name="password"
                minlength="8"
                required
            >
        </div>
        <br>

        <div>
            <label for="confirm_password">Confirm Password</label><br>
            <input
                type="password"
                id="confirm_password"
                name="confirm_password"
                minlength="8"
                required
            >
        </div>
        <br>

        <button type="submit">Register</button>
    </form>
     <p>Already have an account? <a href="login.php">Login here</a></p>
    
<?php require __DIR__ . '/../footer.php'; ?>