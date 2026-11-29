<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once "../config/database.php";

/* Already logged in -> go home */
if (!empty($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

if (empty($_SESSION['csrf'])) {
    $_SESSION['csrf'] = bin2hex(random_bytes(32));
}

$errors = [];
$old    = ['name' => '', 'email' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $old['name']  = trim($_POST['name'] ?? '');
    $old['email'] = trim($_POST['email'] ?? '');

    $password = $_POST['password'] ?? '';
    $confirm  = $_POST['confirm_password'] ?? '';

    /* Honeypot: bots fill this hidden field */
    if (!empty($_POST['website'])) {
        header("Location: login.php");
        exit;
    }

    if (!hash_equals($_SESSION['csrf'], $_POST['csrf'] ?? '')) {

        $errors['form'] = 'Your session expired. Please try again.';

    } else {

        if ($old['name'] === '' || mb_strlen($old['name']) > 100) {
            $errors['name'] = 'Please enter your name.';
        }

        if (!filter_var($old['email'], FILTER_VALIDATE_EMAIL) || mb_strlen($old['email']) > 150) {
            $errors['email'] = 'Please enter a valid email address.';
        }

        if (strlen($password) < 8) {
            $errors['password'] = 'Password must be at least 8 characters.';
        } elseif (strlen($password) > 72) {
            $errors['password'] = 'Password is too long (72 characters max).';
        }

        if ($confirm !== $password) {
            $errors['confirm_password'] = 'Passwords do not match.';
        }

        if (!$errors) {

            try {

                $check = $pdo->prepare("SELECT id FROM users WHERE email = ? LIMIT 1");
                $check->execute([$old['email']]);

                if ($check->fetch()) {

                    $errors['email'] = 'This email is already registered.';

                } else {

                    $insert = $pdo->prepare("
                        INSERT INTO users (nom, email, password)
                        VALUES (?, ?, ?)
                    ");

                    $insert->execute([
                        $old['name'],
                        $old['email'],
                        password_hash($password, PASSWORD_DEFAULT)
                    ]);

                    /* Log the new user in */
                    session_regenerate_id(true);

                    $_SESSION['user_id']   = $pdo->lastInsertId();
                    $_SESSION['user_name'] = $old['name'];
                    $_SESSION['role']      = 'client';
                    $_SESSION['csrf']      = bin2hex(random_bytes(32));

                    header("Location: index.php");
                    exit;

                }

            } catch (PDOException $e) {

                /* 23000 = duplicate entry (email already used) */
                if ($e->getCode() === '23000') {
                    $errors['email'] = 'This email is already registered.';
                } else {
                    $errors['form'] = 'Something went wrong. Please try again later.';
                }

            }

        }

    }

}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>ZACK - Register</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
    >

    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/login.css">
    <link rel="stylesheet" href="assets/css/register.css">
    <link rel="stylesheet" href="assets/css/Navbar.css">

</head>

<body>

<?php require_once "components/navbar.php"; ?>


<!-- ================= REGISTER ================= -->

<section class="login-section">

    <div class="container">

        <div class="login-card">

            <!-- LEFT PANEL -->

            <div class="login-side">

                <span class="login-pill">Join ZACK</span>

                <h1>Create your account</h1>

                <p>
                    Shop faster, track your orders
                    and keep your favorites in one place.
                </p>

                <i class="bi bi-person-plus login-icon"></i>

            </div>


            <!-- FORM -->

            <div class="login-form-wrap">

                <h2>Sign up</h2>

                <p class="login-sub">
                    It only takes a minute.
                </p>


                <?php if (isset($errors['form'])): ?>

                    <div class="login-alert" role="alert">

                        <i class="bi bi-exclamation-circle-fill"></i>

                        <span><?= htmlspecialchars($errors['form']) ?></span>

                    </div>

                <?php endif; ?>


                <form method="POST" action="register.php" novalidate>

                    <input
                        type="hidden"
                        name="csrf"
                        value="<?= htmlspecialchars($_SESSION['csrf']) ?>"
                    >


                    <div class="login-field">

                        <label for="name">Full name</label>

                        <input
                            type="text"
                            id="name"
                            name="name"
                            class="login-input <?= isset($errors['name']) ? 'has-error' : '' ?>"
                            placeholder="Your name"
                            autocomplete="name"
                            maxlength="100"
                            value="<?= htmlspecialchars($old['name']) ?>"
                            required
                        >

                        <?php if (isset($errors['name'])): ?>
                            <small class="login-error"><?= htmlspecialchars($errors['name']) ?></small>
                        <?php endif; ?>

                    </div>


                    <div class="login-field">

                        <label for="email">Email</label>

                        <input
                            type="email"
                            id="email"
                            name="email"
                            class="login-input <?= isset($errors['email']) ? 'has-error' : '' ?>"
                            placeholder="Your email"
                            autocomplete="email"
                            maxlength="150"
                            value="<?= htmlspecialchars($old['email']) ?>"
                            required
                        >

                        <?php if (isset($errors['email'])): ?>
                            <small class="login-error"><?= htmlspecialchars($errors['email']) ?></small>
                        <?php endif; ?>

                    </div>


                    <div class="login-field">

                        <label for="password">Password</label>

                        <div class="login-password">

                            <input
                                type="password"
                                id="password"
                                name="password"
                                class="login-input <?= isset($errors['password']) ? 'has-error' : '' ?>"
                                placeholder="At least 8 characters"
                                autocomplete="new-password"
                                required
                            >

                            <button
                                type="button"
                                class="login-toggle"
                                data-target="password"
                                aria-label="Show password"
                            >
                                <i class="bi bi-eye"></i>
                            </button>

                        </div>

                        <?php if (isset($errors['password'])): ?>
                            <small class="login-error"><?= htmlspecialchars($errors['password']) ?></small>
                        <?php else: ?>
                            <small class="register-hint">Use at least 8 characters.</small>
                        <?php endif; ?>

                    </div>


                    <div class="login-field">

                        <label for="confirm_password">Confirm password</label>

                        <div class="login-password">

                            <input
                                type="password"
                                id="confirm_password"
                                name="confirm_password"
                                class="login-input <?= isset($errors['confirm_password']) ? 'has-error' : '' ?>"
                                placeholder="Repeat your password"
                                autocomplete="new-password"
                                required
                            >

                            <button
                                type="button"
                                class="login-toggle"
                                data-target="confirm_password"
                                aria-label="Show password"
                            >
                                <i class="bi bi-eye"></i>
                            </button>

                        </div>

                        <?php if (isset($errors['confirm_password'])): ?>
                            <small class="login-error"><?= htmlspecialchars($errors['confirm_password']) ?></small>
                        <?php endif; ?>

                    </div>


                    <!-- Honeypot (hidden from real users) -->
                    <div class="register-hp" aria-hidden="true">
                        <input type="text" name="website" tabindex="-1" autocomplete="off">
                    </div>


                    <button type="submit" class="login-submit">
                        Create Account
                        <i class="bi bi-arrow-right"></i>
                    </button>

                </form>


                <p class="login-footer">
                    Already have an account?
                    <a href="login.php">Sign in</a>
                </p>

            </div>

        </div>

    </div>

</section>


<?php require_once "components/footer.php"; ?>


<script
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js">
</script>

<script>
    /* Show / hide password (works for every toggle button) */
    document.querySelectorAll(".login-toggle").forEach(function (btn) {

        btn.addEventListener("click", function () {

            var input = document.getElementById(btn.dataset.target);

            if (!input) return;

            var show = input.type === "password";

            input.type = show ? "text" : "password";
            btn.setAttribute("aria-label", show ? "Hide password" : "Show password");
            btn.innerHTML = show
                ? '<i class="bi bi-eye-slash"></i>'
                : '<i class="bi bi-eye"></i>';

        });

    });
</script>

</body>

</html>