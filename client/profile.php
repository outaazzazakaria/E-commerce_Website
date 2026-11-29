<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id']) || $_SESSION['user_id'] === '') {
    header("Location: login.php");
    exit;
}

require_once "../config/database.php";

$userId = $_SESSION['user_id'];
$user = null;
$accountError = null;

if (empty($_SESSION['csrf'])) {
    $_SESSION['csrf'] = bin2hex(random_bytes(32));
}

try {
    $stmt = $pdo->prepare("
        SELECT id, nom, prenom, email, photo, created_at
        FROM users
        WHERE id = ?
        LIMIT 1
    ");
    $stmt->execute([$userId]);
    $user = $stmt->fetch();
} catch (PDOException $e) {
    $accountError = "We couldn't load your account details.";
}

if (!empty($_POST['photo_action']) && $user) {
    header('Content-Type: application/json; charset=utf-8');

    $submittedCsrf = $_POST['csrf'] ?? '';
    if (!hash_equals($_SESSION['csrf'], $submittedCsrf)) {
        http_response_code(403);
        echo json_encode(['success' => false, 'message' => 'Invalid security token.']);
        exit;
    }

    $uploadDirectory = __DIR__ . '/assets/images/users';
    $oldPhoto = trim((string) ($user['photo'] ?? ''));

    $deletePhotoFile = function () use ($oldPhoto, $uploadDirectory) {
        if ($oldPhoto === '') {
            return;
        }

        if (strpos($oldPhoto, 'assets/images/users/') === 0) {
            $relativeName = substr($oldPhoto, strlen('assets/images/users/'));
        } else {
            $relativeName = basename($oldPhoto);
        }

        $oldFile = $uploadDirectory . '/' . $relativeName;
        if (is_file($oldFile) && strpos(realpath($oldFile), realpath($uploadDirectory) . DIRECTORY_SEPARATOR) === 0) {
            unlink($oldFile);
        }
    };

    if ($_POST['photo_action'] === 'delete') {
        try {
            $update = $pdo->prepare("UPDATE users SET photo = NULL WHERE id = ?");
            $update->execute([$userId]);
            $deletePhotoFile();

            echo json_encode(['success' => true, 'message' => 'Profile photo removed.', 'photoUrl' => null]);
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode(['success' => false, 'message' => 'Unable to remove the profile photo.']);
        }
        exit;
    }

    if ($_POST['photo_action'] === 'upload') {
        if (!isset($_FILES['photo']) || $_FILES['photo']['error'] !== UPLOAD_ERR_OK) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Please select a valid image.']);
            exit;
        }

        $uploadedFile = $_FILES['photo'];
        $allowedTypes = [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp',
        ];

        if ($uploadedFile['size'] > 3 * 1024 * 1024) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'The image must be 3 MB or smaller.']);
            exit;
        }

        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mimeType = $finfo->file($uploadedFile['tmp_name']);
        if (!isset($allowedTypes[$mimeType])) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Only JPG, PNG and WEBP images are allowed.']);
            exit;
        }

        if (!is_dir($uploadDirectory)) {
            mkdir($uploadDirectory, 0777, true);
        }

        $extension = $allowedTypes[$mimeType];
        $fileName = 'user_' . $userId . '_' . bin2hex(random_bytes(8)) . '.' . $extension;
        $destination = $uploadDirectory . '/' . $fileName;

        if (!move_uploaded_file($uploadedFile['tmp_name'], $destination)) {
            http_response_code(500);
            echo json_encode(['success' => false, 'message' => 'Unable to store the uploaded image.']);
            exit;
        }

        $photoPath = 'assets/images/users/' . $fileName;

        try {
            $update = $pdo->prepare("UPDATE users SET photo = ? WHERE id = ?");
            $update->execute([$photoPath, $userId]);
            $deletePhotoFile();

            echo json_encode([
                'success' => true,
                'message' => 'Profile photo updated.',
                'photoUrl' => $photoPath . '?v=' . time(),
            ]);
        } catch (Exception $e) {
            if (is_file($destination)) {
                unlink($destination);
            }
            http_response_code(500);
            echo json_encode(['success' => false, 'message' => 'Unable to update the profile photo.']);
        }
        exit;
    }

    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Unknown photo action.']);
    exit;
}

if (!$accountError && !$user) {
    unset($_SESSION['user_id']);
    unset($_SESSION['user_name']);

    header("Location: login.php");
    exit;
}

function profile_initials($name)
{
    $name = trim((string) $name);
    if ($name === '') {
        return "Z";
    }

    $parts = preg_split('/\s+/u', $name);
    $first = $parts[0] ?? '';
    $last = count($parts) > 1 ? end($parts) : '';

    $take = function ($text) {
        if (function_exists('mb_substr')) {
            return mb_strtoupper(mb_substr($text, 0, 1, 'UTF-8'), 'UTF-8');
        }
        return strtoupper(substr($text, 0, 1));
    };

    return $take($first) . ($last !== '' ? $take($last) : '');
}

$displayName = trim(($user['prenom'] ?? '') . ' ' . ($user['nom'] ?? '')) ?: 'ZACK Customer';
$displayEmail = $user['email'] ?? '';
$initials = profile_initials($displayName);
$currentPhoto = trim((string) ($user['photo'] ?? ''));

$createdDate = "Not available";
if (!empty($user['created_at'])) {
    $timestamp = strtotime($user['created_at']);
    if ($timestamp !== false) {
        $createdDate = date("F j, Y", $timestamp);
    }
}

$e = function ($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
};
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ZACK - My Profile</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/Navbar.css">
    <link rel="stylesheet" href="assets/css/profile.css?v=<?= filemtime(__DIR__ . '/assets/css/profile.css') ?>">
</head>

<body class="profile-page">

<?php require_once "components/navbar.php"; ?>

<main class="profile-main">
    <div class="container profile-container">
        <header class="profile-heading">
            <div>
                <span class="profile-eyebrow">Your account</span>
                <h1>Profile</h1>
            </div>
            <a class="profile-back-link" href="index.php">
                <i class="bi bi-arrow-left"></i>
                Back to store
            </a>
        </header>

        <?php if ($accountError): ?>
            <div class="profile-alert" role="alert">
                <i class="bi bi-exclamation-circle"></i>
                <span><?= $e($accountError) ?></span>
            </div>
        <?php else: ?>
            <div class="profile-layout">
                <aside class="profile-summary" aria-label="Account summary">
                    <div class="profile-photo-row">
                        <div class="profile-avatar" id="profileAvatar" aria-label="Profile photo">
                            <?php if ($currentPhoto): ?>
                                <img src="<?= $e($currentPhoto) ?>" alt="Profile photo" id="profileAvatarImage">
                                <span id="profileAvatarInitials" hidden><?= $e($initials) ?></span>
                            <?php else: ?>
                                <img src="" alt="Profile photo" id="profileAvatarImage" hidden>
                                <span id="profileAvatarInitials"><?= $e($initials) ?></span>
                            <?php endif; ?>
                        </div>
                        <div class="profile-photo-actions">
                            <button type="button" class="profile-photo-button profile-photo-delete" id="deleteProfilePhoto" <?= $currentPhoto ? '' : 'disabled' ?>>
                                <i class="bi bi-trash"></i>
                                <span>Supprimer</span>
                            </button>
                            <label class="profile-photo-button profile-photo-upload" for="profilePhotoInput">
                                <i class="bi bi-upload"></i>
                                <span>Importer</span>
                            </label>
                            <input type="file" id="profilePhotoInput" accept="image/jpeg,image/png,image/webp" hidden>
                        </div>
                    </div>
                    <div class="profile-photo-message" id="profilePhotoMessage" role="status" aria-live="polite"></div>
                    <div class="profile-summary-copy">
                        <p>Signed in as</p>
                        <h2><?= $e($displayName) ?></h2>
                        <span class="profile-status">
                            <i class="bi bi-check-circle-fill"></i>
                            Active account
                        </span>
                    </div>
                </aside>

                <section class="profile-details" aria-labelledby="account-details-heading">
                    <div class="profile-card-heading">
                        <div>
                            <span class="profile-card-kicker">Personal information</span>
                            <h2 id="account-details-heading">Account details</h2>
                        </div>
                        <i class="bi bi-person-badge profile-card-icon" aria-hidden="true"></i>
                    </div>

                    <dl class="profile-data">
                        <div class="profile-data-row">
                            <dt><i class="bi bi-person"></i><span>Name</span></dt>
                            <dd><?= $e($displayName) ?></dd>
                        </div>
                        <div class="profile-data-row">
                            <dt><i class="bi bi-envelope"></i><span>Email</span></dt>
                            <dd><?= $e($displayEmail) ?></dd>
                        </div>
                        <div class="profile-data-row">
                            <dt><i class="bi bi-calendar3"></i><span>Member since</span></dt>
                            <dd><?= $e($createdDate) ?></dd>
                        </div>
                    </dl>
                </section>
            </div>

            <nav class="profile-actions" aria-label="Account shortcuts">
                <a href="products.php" class="profile-action">
                    <span class="profile-action-icon"><i class="bi bi-grid"></i></span>
                    <span>
                        <strong>Browse products</strong>
                        <small>Explore the ZACK store</small>
                    </span>
                    <i class="bi bi-arrow-right profile-action-arrow"></i>
                </a>
                <a href="cart.php" class="profile-action">
                    <span class="profile-action-icon"><i class="bi bi-cart3"></i></span>
                    <span>
                        <strong>View cart</strong>
                        <small>Continue your purchase</small>
                    </span>
                    <i class="bi bi-arrow-right profile-action-arrow"></i>
                </a>
                <a href="logout.php" class="profile-action profile-action-muted">
                    <span class="profile-action-icon"><i class="bi bi-box-arrow-right"></i></span>
                    <span>
                        <strong>Sign out</strong>
                        <small>End this session</small>
                    </span>
                    <i class="bi bi-arrow-right profile-action-arrow"></i>
                </a>
            </nav>
        <?php endif; ?>
    </div>
</main>

<?php require_once "components/footer.php"; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
(function () {
    const photoInput = document.querySelector('#profilePhotoInput');
    const deleteButton = document.querySelector('#deleteProfilePhoto');
    const message = document.querySelector('#profilePhotoMessage');
    const avatarImage = document.querySelector('#profileAvatarImage');
    const avatarInitials = document.querySelector('#profileAvatarInitials');
    const csrf = <?= json_encode($_SESSION['csrf'], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) ?>;

    function showMessage(text, type) {
        if (!message) return;
        message.textContent = text;
        message.className = 'profile-photo-message ' + type;
    }

    function updateProfileAvatar(photoUrl) {
        if (photoUrl) {
            if (avatarImage) {
                avatarImage.src = photoUrl;
                avatarImage.hidden = false;
            }
            if (avatarInitials) avatarInitials.hidden = true;
            if (deleteButton) deleteButton.disabled = false;

            const navbarLink = document.querySelector('.nav-icons .user-avatar-link');
            if (navbarLink) {
                let navbarImage = navbarLink.querySelector('img');
                if (!navbarImage) {
                    navbarLink.querySelector('.user-avatar-initials')?.remove();
                    navbarImage = document.createElement('img');
                    navbarLink.appendChild(navbarImage);
                }
                navbarImage.src = photoUrl;
                navbarImage.alt = 'Profile photo';
            }
        } else {
            if (avatarImage) {
                avatarImage.removeAttribute('src');
                avatarImage.hidden = true;
            }
            if (avatarInitials) avatarInitials.hidden = false;
            if (deleteButton) deleteButton.disabled = true;

            const navbarLink = document.querySelector('.nav-icons .user-avatar-link');
            if (navbarLink) {
                navbarLink.querySelector('img')?.remove();
                let navbarInitials = navbarLink.querySelector('.user-avatar-initials');
                if (!navbarInitials) {
                    navbarInitials = document.createElement('span');
                    navbarInitials.className = 'user-avatar-initials';
                    navbarLink.appendChild(navbarInitials);
                }
                navbarInitials.textContent = avatarInitials?.textContent?.trim() || 'Z';
            }
        }
    }

    async function sendPhotoAction(formData) {
        formData.append('csrf', csrf);
        const response = await fetch(window.location.href, {
            method: 'POST',
            body: formData,
            headers: { 'Accept': 'application/json' }
        });

        const result = await response.json().catch(() => ({
            success: false,
            message: 'Unable to process the profile photo.'
        }));

        if (!response.ok || !result.success) {
            throw new Error(result.message || 'Unable to process the profile photo.');
        }
        return result;
    }

    photoInput?.addEventListener('change', async () => {
        if (!photoInput.files || !photoInput.files[0]) return;

        const formData = new FormData();
        formData.append('photo_action', 'upload');
        formData.append('photo', photoInput.files[0]);

        showMessage('Uploading...', 'success');
        try {
            const result = await sendPhotoAction(formData);
            updateProfileAvatar(result.photoUrl);
            showMessage(result.message, 'success');
        } catch (error) {
            showMessage(error.message, 'error');
        } finally {
            photoInput.value = '';
        }
    });

    deleteButton?.addEventListener('click', async () => {
        if (deleteButton.disabled) return;

        const formData = new FormData();
        formData.append('photo_action', 'delete');

        showMessage('Removing...', 'success');
        try {
            const result = await sendPhotoAction(formData);
            updateProfileAvatar(null);
            showMessage(result.message, 'success');
        } catch (error) {
            showMessage(error.message, 'error');
        }
    });
})();
</script>
</body>
</html>
