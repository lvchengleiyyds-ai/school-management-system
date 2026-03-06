<?php
// Login page - username, password, role selection
require_once 'config.php';
require_once 'Database.php';
$db = new Database($pdo);
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!empty($_SESSION['user_id']) && isset($_SESSION['role'])) {
    header('Location: index.php');
    exit;
}
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $role = $_POST['role'] ?? '';
    $valid_roles = array('admin', 'teacher', 'parent', 'pupil');
    if ($username === '' || $password === '' || !in_array($role, $valid_roles)) {
        $error = 'Please enter username, password and select a role.';
    } else {
        $row = $db->fetchOne("SELECT id, password_hash, role_id FROM users WHERE username = ? AND role = ?", array($username, $role));
        if ($row && password_verify($password, $row['password_hash'])) {
            $_SESSION['user_id'] = (int)$row['id'];
            $_SESSION['username'] = $username;
            $_SESSION['role'] = $role;
            $_SESSION['role_id'] = $row['role_id'] !== null ? (int)$row['role_id'] : null;
            header('Location: index.php');
            exit;
        }
        $error = 'Invalid username, password or role.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - School Management System</title>
    <link href="login.css" rel="stylesheet">
</head>
<body class="login-page">
    <div class="login-card">
        <div class="login-card-left">
            <h1 class="login-title">School Management System</h1>
            <?php if ($error !== '') { echo '<p class="err login-err">' . htmlspecialchars($error) . '</p>'; } ?>
            <form method="post" class="login-form">
                <div class="field">
                    <label>Username <span class="req">*</span></label>
                    <input type="text" name="username" required maxlength="80" placeholder="Enter username" value="<?php echo htmlspecialchars($_POST['username'] ?? ''); ?>">
                </div>
                <div class="field">
                    <label>Password <span class="req">*</span></label>
                    <input type="password" name="password" required placeholder="Enter password">
                </div>
                <div class="field field-role">
                    <label>Role <span class="req">*</span></label>
                    <select name="role" required>
                        <option value="">-- Select role --</option>
                        <option value="admin" <?php echo (isset($_POST['role']) && $_POST['role'] === 'admin') ? 'selected' : ''; ?>>Admin</option>
                        <option value="teacher" <?php echo (isset($_POST['role']) && $_POST['role'] === 'teacher') ? 'selected' : ''; ?>>Teacher</option>
                        <option value="parent" <?php echo (isset($_POST['role']) && $_POST['role'] === 'parent') ? 'selected' : ''; ?>>Parent</option>
                        <option value="pupil" <?php echo (isset($_POST['role']) && $_POST['role'] === 'pupil') ? 'selected' : ''; ?>>Student</option>
                    </select>
                </div>
                <div class="login-actions">
                    <button type="submit" class="btn-login">Login</button>
                </div>
                <div class="login-links">
                    <a href="#">Forgot password</a>
                    <a href="#">Need help</a>
                </div>
            </form>
        </div>
        <div class="login-card-right">
            <div class="login-right-bg">
                <div class="login-right-shapes"></div>
                <div class="login-right-content">
                    <p>Pupils, Teachers, Parents &<br>Class Management</p>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
