<?php
session_start();
require_once "auth.php";
require_once "../config/database.php";

$message = '';
$messageType = 'success';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'create') {
        $nom = trim($_POST['nom'] ?? '');
        $prenom = trim($_POST['prenom'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $telephone = trim($_POST['telephone'] ?? '');
        $password = $_POST['password'] ?? '';

        if ($nom === '' || $prenom === '' || $email === '' || strlen($password) < 8) {
            $message = 'Fill all required fields and use a password of at least 8 characters.';
            $messageType = 'error';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $message = 'Please enter a valid email address.';
            $messageType = 'error';
        } else {
            $check = $pdo->prepare("SELECT id FROM users WHERE email = ? LIMIT 1");
            $check->execute([$email]);
            if ($check->fetch()) {
                $message = 'This email is already registered.';
                $messageType = 'error';
            } else {
                $role = ($_POST['role'] ?? 'client') === 'admin' ? 'admin' : 'client';
                $insert = $pdo->prepare("INSERT INTO users (nom, prenom, email, telephone, password, role) VALUES (?, ?, ?, ?, ?, ?)");
                $insert->execute([$nom, $prenom, $email, $telephone, password_hash($password, PASSWORD_DEFAULT), $role]);
                $message = 'User created successfully.';
            }
        }
    }

    if ($action === 'update') {
        $id = (int) ($_POST['id'] ?? 0);
        $nom = trim($_POST['nom'] ?? '');
        $prenom = trim($_POST['prenom'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $telephone = trim($_POST['telephone'] ?? '');
        $role = ($_POST['role'] ?? 'client') === 'admin' ? 'admin' : 'client';
        $password = $_POST['password'] ?? '';

        if ($id < 1 || $nom === '' || $prenom === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $message = 'Please provide valid user information.';
            $messageType = 'error';
        } else {
            if ($password !== '') {
                if (strlen($password) < 8) {
                    $message = 'The new password must contain at least 8 characters.';
                    $messageType = 'error';
                } else {
                    $update = $pdo->prepare("UPDATE users SET nom=?, prenom=?, email=?, telephone=?, password=?, role=? WHERE id=?");
                    $update->execute([$nom, $prenom, $email, $telephone, password_hash($password, PASSWORD_DEFAULT), $role, $id]);
                    $message = 'User updated successfully.';
                }
            } else {
                $update = $pdo->prepare("UPDATE users SET nom=?, prenom=?, email=?, telephone=?, role=? WHERE id=?");
                $update->execute([$nom, $prenom, $email, $telephone, $role, $id]);
                $message = 'User updated successfully.';
            }
        }
    }

    if ($action === 'delete') {
        $id = (int) ($_POST['id'] ?? 0);
        if ($id === (int) $_SESSION['user_id']) {
            $message = 'You cannot delete the currently logged-in administrator.';
            $messageType = 'error';
        } elseif ($id > 0) {
            $delete = $pdo->prepare("DELETE FROM users WHERE id=?");
            $delete->execute([$id]);
            $message = 'User deleted successfully.';
        }
    }
}

$users = $pdo->query("
    SELECT id, nom, prenom, email, telephone, role, created_at
    FROM users
    ORDER BY id DESC
")->fetchAll();

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>ZACK - Users</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="assets/css/users.css?v=<?= filemtime(__DIR__ . '/assets/css/users.css') ?>">
    <link rel="stylesheet" href="assets/css/admin.css?v=<?= filemtime(__DIR__ . '/assets/css/admin.css') ?>">

</head>

<body>

<?php require_once "components/navbar.php"; ?>
<?php require_once "components/sidebar.php"; ?>


<main class="admin-page">

    <header class="admin-page-header">
        <div><h1>Users</h1><p>Manage registered accounts and roles.</p></div>

        <button type="button" class="admin-action-button" data-admin-modal="createUserModal"><i class="bi bi-plus-lg"></i>Add user</button>

    </header>

    <?php if ($message): ?>
      <div class="admin-alert <?= $messageType === 'error' ? 'admin-alert-error' : '' ?>" role="alert">
        <i class="bi <?= $messageType === 'error' ? 'bi-exclamation-circle' : 'bi-check-circle' ?>"></i>
        <span><?= htmlspecialchars($message) ?></span>
      </div>
    <?php endif; ?>

    <div class="admin-card admin-table-card">
    <div class="admin-table-wrap">
        <table class="admin-table admin-users-table table table-hover align-middle">

            <thead>

                <tr>

                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Role</th>
                    <th>Created</th>
                    <th>Actions</th>

                </tr>

            </thead>


            <tbody>

            <?php foreach ($users as $user): ?>

                <tr>

                    <td>
                        <?= $user['id'] ?>
                    </td>

                    <td>
                        <div class="admin-user-name">
                            <span class="admin-user-avatar-small"><?= htmlspecialchars(strtoupper(substr($user['prenom'] ?: $user['nom'], 0, 1))) ?></span>
                            <strong><?= htmlspecialchars(trim($user['prenom'] . ' ' . $user['nom'])) ?></strong>
                        </div>
                    </td>

                    <td>
                        <?= htmlspecialchars($user['email']) ?>
                    </td>

                    <td>
                        <?= htmlspecialchars($user['telephone']) ?>
                    </td>

                    <td>

                        <?php if ($user['role'] === 'admin'): ?>

                            <span class="admin-user-role admin">Admin</span>

                        <?php else: ?>

                            <span class="admin-user-role client">Client</span>

                        <?php endif; ?>

                    </td>

                    <td>
                        <?= date('d/m/Y', strtotime($user['created_at'])) ?>
                    </td>

                    <td>
                        <div class="admin-table-actions">
                            <button type="button" class="admin-icon-button admin-icon-view" data-action="view" data-id="<?= (int) $user['id'] ?>" title="View user"><i class="bi bi-eye"></i></button>
                            <button type="button" class="admin-icon-button admin-icon-edit" data-action="edit" data-id="<?= (int) $user['id'] ?>" title="Edit user"><i class="bi bi-pencil"></i></button>
                            <button type="button" class="admin-icon-button admin-icon-delete" data-action="delete" data-id="<?= (int) $user['id'] ?>" title="Delete user"><i class="bi bi-trash"></i></button>
                        </div>
                    </td>

                </tr>

            <?php endforeach; ?>

            </tbody>

        </table>

    </div>

    </div>
    </div>
</main>

<div class="admin-modal" id="createUserModal" aria-hidden="true">
  <div class="admin-modal-backdrop" data-close-modal></div>
  <section class="admin-modal-panel" role="dialog" aria-modal="true" aria-labelledby="createUserTitle">
    <header class="admin-modal-header">
      <div><span class="admin-modal-kicker">New account</span><h2 id="createUserTitle">Add user</h2></div>
      <button type="button" class="admin-modal-close" data-close-modal aria-label="Close"><i class="bi bi-x-lg"></i></button>
    </header>
    <form method="POST" class="admin-modal-form">
      <input type="hidden" name="action" value="create">
      <div class="admin-form-grid">
        <div class="admin-form-group"><label>First name</label><input class="admin-form-control" name="prenom" required></div>
        <div class="admin-form-group"><label>Last name</label><input class="admin-form-control" name="nom" required></div>
        <div class="admin-form-group"><label>Email</label><input class="admin-form-control" type="email" name="email" required></div>
        <div class="admin-form-group"><label>Phone</label><input class="admin-form-control" name="telephone"></div>
        <div class="admin-form-group"><label>Password</label><input class="admin-form-control" type="password" name="password" minlength="8" required></div>
        <div class="admin-form-group"><label>Role</label><select class="admin-form-control" name="role"><option value="client">Client</option><option value="admin">Admin</option></select></div>
      </div>
      <div class="admin-modal-actions"><button type="button" class="admin-secondary-button" data-close-modal>Cancel</button><button type="submit" class="admin-action-button"><i class="bi bi-person-plus"></i>Create user</button></div>
    </form>
  </section>
</div>

<div class="admin-modal" id="userDetailModal" aria-hidden="true">
  <div class="admin-modal-backdrop" data-close-modal></div>
  <section class="admin-modal-panel admin-modal-small" role="dialog" aria-modal="true" aria-labelledby="userDetailTitle">
    <header class="admin-modal-header"><div><span class="admin-modal-kicker">Account</span><h2 id="userDetailTitle">User details</h2></div><button type="button" class="admin-modal-close" data-close-modal aria-label="Close"><i class="bi bi-x-lg"></i></button></header>
    <div class="admin-user-detail" id="userDetailContent"></div>
  </section>
</div>

<div class="admin-modal" id="editUserModal" aria-hidden="true">
  <div class="admin-modal-backdrop" data-close-modal></div>
  <section class="admin-modal-panel" role="dialog" aria-modal="true" aria-labelledby="editUserTitle">
    <header class="admin-modal-header"><div><span class="admin-modal-kicker">Account</span><h2 id="editUserTitle">Edit user</h2></div><button type="button" class="admin-modal-close" data-close-modal aria-label="Close"><i class="bi bi-x-lg"></i></button></header>
    <form method="POST" class="admin-modal-form" id="editUserForm">
      <input type="hidden" name="action" value="update"><input type="hidden" name="id" id="editUserId">
      <div class="admin-form-grid">
        <div class="admin-form-group"><label>First name</label><input class="admin-form-control" name="prenom" id="editUserPrenom" required></div>
        <div class="admin-form-group"><label>Last name</label><input class="admin-form-control" name="nom" id="editUserNom" required></div>
        <div class="admin-form-group"><label>Email</label><input class="admin-form-control" type="email" name="email" id="editUserEmail" required></div>
        <div class="admin-form-group"><label>Phone</label><input class="admin-form-control" name="telephone" id="editUserTelephone"></div>
        <div class="admin-form-group"><label>New password</label><input class="admin-form-control" type="password" name="password" minlength="8" placeholder="Leave blank to keep it"></div>
        <div class="admin-form-group"><label>Role</label><select class="admin-form-control" name="role" id="editUserRole"><option value="client">Client</option><option value="admin">Admin</option></select></div>
      </div>
      <div class="admin-modal-actions"><button type="button" class="admin-secondary-button" data-close-modal>Cancel</button><button type="submit" class="admin-action-button"><i class="bi bi-check-lg"></i>Save changes</button></div>
    </form>
  </section>
</div>

<form method="POST" id="deleteUserForm" hidden><input type="hidden" name="action" value="delete"><input type="hidden" name="id" id="deleteUserId"></form>

<script>
const menuToggle=document.querySelector('.admin-menu-toggle');const sidebar=document.querySelector('.admin-sidebar');menuToggle?.addEventListener('click',()=>sidebar.classList.toggle('open'));

const usersData = <?= json_encode($users, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) ?>;

function openModal(modalId){const modal=document.getElementById(modalId);if(modal){modal.classList.add('open');modal.setAttribute('aria-hidden','false');}}
function closeModal(modal){modal?.classList.remove('open');modal?.setAttribute('aria-hidden','true');}

document.querySelectorAll('[data-admin-modal]').forEach(button=>button.addEventListener('click',()=>openModal(button.dataset.adminModal)));
document.querySelectorAll('[data-close-modal]').forEach(button=>button.addEventListener('click',()=>closeModal(button.closest('.admin-modal'))));
document.querySelectorAll('.admin-modal').forEach(modal=>modal.addEventListener('click',event=>{if(event.target===modal)closeModal(modal);}));

document.querySelectorAll('.admin-password-toggle:not(.admin-password-reset)').forEach(button=>{button.addEventListener('click',()=>{const mask=button.previousElementSibling;const visible=button.classList.toggle('visible');if(mask){mask.textContent=visible?mask.dataset.password:'••••••••';}const icon=button.querySelector('i');if(icon){icon.className=visible?'bi bi-eye-slash':'bi bi-eye';}button.setAttribute('aria-label',visible?'Hide password':'Show password');});});

document.querySelectorAll('.admin-password-reset').forEach(button=>button.addEventListener('click',()=>{const row=button.closest('tr');const editButton=row?.querySelector('[data-action="edit"]');editButton?.click();}));

document.querySelectorAll('[data-action]').forEach(button=>button.addEventListener('click',()=>{const user=usersData.find(item=>Number(item.id)===Number(button.dataset.id));if(!user)return; if(button.dataset.action==='view'){document.getElementById('userDetailContent').innerHTML=`<div class="admin-user-detail-avatar">${(user.prenom||'')[0]||'U'}${(user.nom||'')[0]||''}</div><dl><div><dt>Name</dt><dd>${user.prenom||''} ${user.nom||''}</dd></div><div><dt>Email</dt><dd>${user.email||''}</dd></div><div><dt>Phone</dt><dd>${user.telephone||'Not provided'}</dd></div><div><dt>Role</dt><dd>${user.role||'client'}</dd></div><div><dt>Created</dt><dd>${user.created_at||''}</dd></div></dl>`;openModal('userDetailModal');}if(button.dataset.action==='edit'){document.getElementById('editUserId').value=user.id;document.getElementById('editUserPrenom').value=user.prenom||'';document.getElementById('editUserNom').value=user.nom||'';document.getElementById('editUserEmail').value=user.email||'';document.getElementById('editUserTelephone').value=user.telephone||'';document.getElementById('editUserRole').value=user.role||'client';openModal('editUserModal');}if(button.dataset.action==='delete'){if(confirm(`Delete ${user.prenom||''} ${user.nom||''}?`)){document.getElementById('deleteUserId').value=user.id;document.getElementById('deleteUserForm').submit();}}}));
</script>
</body>
</html>