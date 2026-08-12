<?php
define('BNS_INIT', true);
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/logger.php';

admin_start_session();

// Already logged in → redirect to dashboard
if (!empty($_SESSION['admin_id'])) {
    header('Location: /admin/dashboard.php');
    exit;
}

$error  = '';
$msg    = $_GET['msg'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($username) || empty($password)) {
        $error = 'Please enter both username and password.';
    } else {
        try {
            $db   = get_db();
            $stmt = $db->prepare("SELECT * FROM admin_users WHERE username = ? AND is_active = 1 LIMIT 1");
            $stmt->execute([$username]);
            $user = $stmt->fetch();

            // Check lockout
            if ($user && !empty($user['locked_until']) && strtotime($user['locked_until']) > time()) {
                $mins = ceil((strtotime($user['locked_until']) - time()) / 60);
                $error = "Account locked. Try again in $mins minute(s).";
            } elseif ($user && password_verify($password, $user['password_hash'])) {
                // Successful login
                $db->prepare("UPDATE admin_users SET login_attempts=0, locked_until=NULL, last_login=NOW() WHERE id=?")->execute([$user['id']]);
                // Fetch permissions
                $perms = $db->prepare("SELECT permission FROM admin_permissions WHERE role_id=?");
                $perms->execute([$user['role_id']]);
                $perm_list = $perms->fetchAll(PDO::FETCH_COLUMN);

                // Fetch role label
                $role_row = $db->prepare("SELECT label FROM admin_roles WHERE id=? LIMIT 1");
                $role_row->execute([$user['role_id']]);
                $role_label = $role_row->fetchColumn() ?: 'Admin';

                session_regenerate_id(true);
                $_SESSION['admin_id']         = $user['id'];
                $_SESSION['admin_username']   = $user['username'];
                $_SESSION['admin_name']       = $user['full_name'] ?: $user['username'];
                $_SESSION['admin_role_id']    = $user['role_id'];
                $_SESSION['admin_role_label'] = $role_label;
                $_SESSION['permissions']      = $perm_list;
                $_SESSION['last_activity']    = time();

                log_action('Login', 'admin_user', $user['id'], "Logged in successfully.");
                header('Location: /admin/dashboard.php');
                exit;
            } else {
                // Failed attempt
                if ($user) {
                    $attempts = $user['login_attempts'] + 1;
                    if ($attempts >= 5) {
                        $locked_until = date('Y-m-d H:i:s', strtotime('+30 minutes'));
                        $db->prepare("UPDATE admin_users SET login_attempts=?, locked_until=? WHERE id=?")->execute([$attempts, $locked_until, $user['id']]);
                        $error = 'Too many failed attempts. Account locked for 30 minutes.';
                    } else {
                        $db->prepare("UPDATE admin_users SET login_attempts=? WHERE id=?")->execute([$attempts, $user['id']]);
                        $remaining = 5 - $attempts;
                        $error = "Invalid credentials. $remaining attempt(s) remaining.";
                    }
                } else {
                    $error = 'Invalid username or password.';
                }
            }
        } catch (Exception $e) {
            $error = 'A system error occurred. Please try again.';
            error_log($e->getMessage());
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Login — BNS Consultancy</title>
  <link rel="icon" href="/assets/images/logo.png" type="image/png">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link rel="stylesheet" href="/assets/css/admin.css">
</head>
<body>
<div class="admin-login-page">
  <div class="login-card">
    <div class="login-logo">
      <img src="/assets/images/logo.png" alt="BNS Consultancy Logo">
      <div class="login-logo-text">
        <div class="bname">BNS Consultancy</div>
        <div class="bsub">Admin Portal</div>
      </div>
    </div>

    <?php if ($msg === 'login_required'): ?>
    <div class="aalert aalert-warning"><i class="fas fa-lock"></i> Please log in to continue.</div>
    <?php elseif ($msg === 'session_expired'): ?>
    <div class="aalert aalert-info"><i class="fas fa-clock"></i> Your session expired. Please log in again.</div>
    <?php elseif ($msg === 'logged_out'): ?>
    <div class="aalert aalert-success"><i class="fas fa-check-circle"></i> You have been signed out successfully.</div>
    <?php endif; ?>

    <?php if ($error): ?>
    <div class="aalert aalert-error"><i class="fas fa-exclamation-circle"></i> <?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST" autocomplete="off">
      <div class="aform-group">
        <label for="username">Username <span class="req">*</span></label>
        <div style="position:relative;">
          <i class="fas fa-user" style="position:absolute;left:.85rem;top:50%;transform:translateY(-50%);color:var(--a-muted);font-size:.8rem;pointer-events:none;"></i>
          <input type="text" id="username" name="username" class="aform-control" style="padding-left:2.25rem;" placeholder="Enter your username" value="<?= htmlspecialchars($_POST['username'] ?? '') ?>" required autofocus>
        </div>
      </div>
      <div class="aform-group">
        <label for="password">Password <span class="req">*</span></label>
        <div style="position:relative;">
          <i class="fas fa-lock" style="position:absolute;left:.85rem;top:50%;transform:translateY(-50%);color:var(--a-muted);font-size:.8rem;pointer-events:none;"></i>
          <input type="password" id="password" name="password" class="aform-control" style="padding-left:2.25rem;padding-right:2.75rem;" placeholder="Enter your password" required>
          <button type="button" id="togglePass" style="position:absolute;right:.75rem;top:50%;transform:translateY(-50%);background:none;border:none;cursor:pointer;color:var(--a-muted);font-size:.85rem;">
            <i class="fas fa-eye" id="eyeIcon"></i>
          </button>
        </div>
      </div>
      <button type="submit" class="abtn abtn-primary w-full abtn-lg" style="margin-top:.5rem;">
        <i class="fas fa-sign-in-alt"></i> Sign In
      </button>
    </form>

    <p style="text-align:center;margin-top:1.5rem;font-size:.8rem;color:var(--a-muted);">
      <i class="fas fa-shield-alt" style="color:var(--a-teal);"></i> Secure admin access only. Unauthorized access is prohibited.
    </p>
  </div>
</div>
<script>
document.getElementById('togglePass').addEventListener('click', function() {
  const pw  = document.getElementById('password');
  const ico = document.getElementById('eyeIcon');
  const show = pw.type === 'password';
  pw.type   = show ? 'text' : 'password';
  ico.className = show ? 'fas fa-eye-slash' : 'fas fa-eye';
});
</script>
</body>
</html>
