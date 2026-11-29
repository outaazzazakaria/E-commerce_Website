<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once "../config/database.php";

/* Already logged in -> redirect by role */
if (!empty($_SESSION['user_id'])) {
    if ($_SESSION['role'] ?? '' === 'admin') {
        header("Location: ../admin/index.php");
    } else {
        header("Location: index.php");
    }
    exit;
}

/*
|--------------------------------------------------------------------------
| Table needed (run once in phpMyAdmin if you don't have it yet):
|
| CREATE TABLE users (
|     id INT AUTO_INCREMENT PRIMARY KEY,
|     nom VARCHAR(100) NOT NULL,
|     email VARCHAR(150) NOT NULL UNIQUE,
|     password VARCHAR(255) NOT NULL,   -- must store password_hash() values
|     created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
| );
|--------------------------------------------------------------------------
*/

if (empty($_SESSION['csrf'])) {
    $_SESSION['csrf'] = bin2hex(random_bytes(32));
}

$errors = [];
$email  = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!hash_equals($_SESSION['csrf'], $_POST['csrf'] ?? '')) {

        $errors['form'] = 'Your session expired. Please try again.';

    } else {

        if ($email === '') {
            $errors['email'] = 'Please enter your email.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Please enter a valid email address.';
        }

        if ($password === '') {
            $errors['password'] = 'Please enter your password.';
        }

        if (!$errors) {

            try {

                $stmt = $pdo->prepare("
                    SELECT id, nom, prenom, email, password, role
                    FROM users
                    WHERE email = ?
                    LIMIT 1
                ");

                $stmt->execute([$email]);

                $user = $stmt->fetch();

                $validPassword = false;

                if ($user) {
                    $storedPassword = (string) $user['password'];

                    if (password_verify($password, $storedPassword)) {
                        $validPassword = true;
                    } elseif (strpos($storedPassword, '$') !== 0 && hash_equals($storedPassword, $password)) {
                        $validPassword = true;

                        $hashPassword = $pdo->prepare("UPDATE users SET password = ? WHERE id = ?");
                        $hashPassword->execute([password_hash($password, PASSWORD_DEFAULT), $user['id']]);
                    }
                }

                if ($validPassword) {

                    session_regenerate_id(true);

                    $_SESSION['user_id']   = $user['id'];
                    $_SESSION['user_name'] = trim(($user['prenom'] ?? '') . ' ' . ($user['nom'] ?? '')) ?: $user['nom'];
                    $_SESSION['role']      = $user['role'];
                    $_SESSION['csrf']      = bin2hex(random_bytes(32));

                    if ($user['role'] === 'admin') {
                        header("Location: ../admin/index.php");
                    } else {
                        header("Location: index.php");
                    }
                    exit;

                }

                $errors['form'] = 'Invalid email or password.';

            } catch (PDOException $e) {

                $errors['form'] = 'Something went wrong. Please try again later.';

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

    <title>ZACK - Login</title>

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
    <link rel="stylesheet" href="assets/css/Navbar.css">

</head>

<body>

<?php require_once "components/navbar.php"; ?>


<!-- ================= LOGIN ================= -->

<section class="login-section">

    <div class="container">

        <div class="login-card">

            <!-- LEFT PANEL -->

            <div class="login-side">

                <span class="login-pill">Welcome back</span>

                <h1>Sign in to your account</h1>

                <p>
                    Track your orders, save your favorites
                    and check out faster.
                </p>

                <i class="bi bi-person-check login-icon"></i>

            </div>


            <!-- FORM -->

            <div class="login-form-wrap">

                <h2>Sign in</h2>

                <p class="login-sub">
                    Enter your email and password to continue.
                </p>


                <?php if (isset($errors['form'])): ?>

                    <div class="login-alert" role="alert">

                        <i class="bi bi-exclamation-circle-fill"></i>

                        <span><?= htmlspecialchars($errors['form']) ?></span>

                    </div>

                <?php endif; ?>


                <form method="POST" action="login.php" novalidate>

                    <input
                        type="hidden"
                        name="csrf"
                        value="<?= htmlspecialchars($_SESSION['csrf']) ?>"
                    >


                    <div class="login-field">

                        <label for="email">Email</label>

                        <input
                            type="email"
                            id="email"
                            name="email"
                            class="login-input <?= isset($errors['email']) ? 'has-error' : '' ?>"
                            placeholder="Your email"
                            autocomplete="email"
                            value="<?= htmlspecialchars($email) ?>"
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
                                placeholder="Your password"
                                autocomplete="current-password"
                                required
                            >

                            <button
                                type="button"
                                class="login-toggle"
                                id="togglePassword"
                                aria-label="Show password"
                            >
                                <i class="bi bi-eye"></i>
                            </button>

                        </div>

                        <?php if (isset($errors['password'])): ?>
                            <small class="login-error"><?= htmlspecialchars($errors['password']) ?></small>
                        <?php endif; ?>

                    </div>


                    <button type="submit" class="login-submit">
                        Sign In
                        <i class="bi bi-arrow-right"></i>
                    </button>

                </form>


                <p class="login-footer">
                    Don't have an account?
                    <a href="register.php">Create one</a>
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
    /* Show / hide password */
    (function () {
        var btn   = document.getElementById("togglePassword");
        var input = document.getElementById("password");

        if (!btn || !input) return;

        btn.addEventListener("click", function () {
            var show = input.type === "password";

            input.type = show ? "text" : "password";
            btn.setAttribute("aria-label", show ? "Hide password" : "Show password");
            btn.innerHTML = show
                ? '<i class="bi bi-eye-slash"></i>'
                : '<i class="bi bi-eye"></i>';
        });
    })();
</script>

</body>

</html>