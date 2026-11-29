<?php

/*
|--------------------------------------------------------------------------
| LOGIN DIAGNOSTIC (localhost only)
| Tells you exactly why a login fails, and can fix the user's password.
| DELETE THIS FILE when you are done.
|--------------------------------------------------------------------------
*/

require_once "../config/database.php";

if (!in_array($_SERVER['REMOTE_ADDR'] ?? '', ['127.0.0.1', '::1'], true)) {
    http_response_code(403);
    exit("Forbidden");
}

$email    = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';
$report   = [];
$advice   = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $email !== '') {

    $report[] = "Connected database : " . $pdo->query("SELECT DATABASE()")->fetchColumn();
    $report[] = "Users in table      : " . $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();

    $col = $pdo->query("SHOW COLUMNS FROM users LIKE 'password'")->fetch();

    if (!$col) {
        $report[] = "Column `password`   : NOT FOUND in table users";
        $advice   = "login.php reads a column named `password`. Your column has another name.";
    } else {

        $report[] = "Column type         : " . $col['Type'];

        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ? LIMIT 1");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if (!$user) {

            $report[] = "User with this email: NOT FOUND";

            $like = $pdo->prepare("SELECT email FROM users WHERE email LIKE ? LIMIT 5");
            $like->execute(['%' . $email . '%']);
            $close = $like->fetchAll(PDO::FETCH_COLUMN);

            $report[] = "Similar emails      : " . ($close ? implode(', ', array_map(fn($e) => "[$e]", $close)) : 'none');
            $advice   = "No user has this exact email. Check spelling, spaces, or add the user.";

        } else {

            $stored = (string)$user['password'];
            $len    = strlen($stored);
            $algo   = password_get_info($stored)['algo'];

            $report[] = "User found          : id " . $user['id'];
            $report[] = "Stored length       : " . $len . " (a bcrypt hash is exactly 60)";
            $report[] = "Stored starts with  : " . substr($stored, 0, 7);

            if ($algo) {

                $ok = password_verify($password, $stored);

                $report[] = "Stored format       : HASH";
                $report[] = "password_verify     : " . ($ok ? 'TRUE (login should work)' : 'FALSE');

                $advice = $ok
                    ? "Password is correct. If login.php still fails, you are using an old login.php or another database."
                    : "The hash is valid but it is NOT the hash of what you typed. Use the Fix button to set it.";

            } else {

                $report[] = "Stored format       : NOT A HASH (plain text or cut hash)";
                $report[] = "Equals typed value  : " . (hash_equals($stored, $password) ? 'YES (plain text)' : 'NO');

                $advice = "login.php only accepts hashed passwords. Use the Fix button to hash it.";

            }

            /* FIX */
            if (isset($_POST['fix']) && $password !== '') {

                if (preg_match('/^(var)?char\((\d+)\)/i', $col['Type'], $m) && (int)$m[2] < 60) {
                    $pdo->exec("ALTER TABLE users MODIFY password VARCHAR(255) NOT NULL");
                    $report[] = "ALTER                : column changed to VARCHAR(255)";
                }

                $up = $pdo->prepare("UPDATE users SET password = ? WHERE id = ?");
                $up->execute([password_hash($password, PASSWORD_DEFAULT), $user['id']]);

                $report[] = "FIXED               : password of user " . $user['id'] . " is now the one you typed.";
                $advice   = "Done. Go to login.php and sign in with this email and password. Then delete this file.";

            }

        }

    }

}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login diagnostic</title>
    <style>
        body { font-family: system-ui, sans-serif; max-width: 640px; margin: 40px auto; padding: 0 16px; }
        input { display: block; width: 100%; padding: 10px; margin: 6px 0 14px; box-sizing: border-box; }
        button { padding: 10px 18px; margin-right: 8px; cursor: pointer; }
        pre { background: #f3f3f3; padding: 14px; overflow-x: auto; }
        .advice { background: #fff4de; border: 1px solid #fca311; padding: 12px; }
    </style>
</head>
<body>

<h2>Login diagnostic</h2>

<form method="POST">
    <label>Email</label>
    <input type="text" name="email" value="<?= htmlspecialchars($email) ?>" required>

    <label>Password (the one you try at login)</label>
    <input type="text" name="password" value="<?= htmlspecialchars($password) ?>">

    <button type="submit">Check</button>
    <button type="submit" name="fix" value="1"
            onclick="return confirm('Set this password for this user?')">
        Fix: set this password
    </button>
</form>

<?php if ($report): ?>
    <h3>Result</h3>
    <pre><?= htmlspecialchars(implode("\n", $report)) ?></pre>
<?php endif; ?>

<?php if ($advice): ?>
    <p class="advice"><?= htmlspecialchars($advice) ?></p>
<?php endif; ?>

</body>
</html>