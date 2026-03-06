<?php
// Edit teacher - admin any, teacher self only
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../Database.php';
require_once __DIR__ . '/../auth.php';
require_login();
$db = new Database($pdo);
$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) { header('Location: ../index.php'); exit; }
if ($auth_role === 'teacher' && $id != $auth_role_id) {
    header('Location: ../index.php');
    exit;
}
if ($auth_role !== 'admin' && $auth_role !== 'teacher') {
    header('Location: ../index.php');
    exit;
}
$row = $db->fetchOne("SELECT * FROM teachers WHERE id = ?", array($id));
if (!$row) { header('Location: ../index.php'); exit; }
$errors = array();
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = trim($_POST['name'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $salary = $_POST['annual_salary'] ?? '';
    $background = $_POST['background_check'] ?? 'pending';
    if ($name == '') $errors[] = 'Name is required';
    if ($salary != '' && !is_numeric($salary)) $errors[] = 'Salary must be numeric';
    if ($salary != '' && (float)$salary < 0) $errors[] = 'Salary cannot be negative';
    if (!in_array($background, array('pending', 'passed', 'failed'))) $background = 'pending';
    if (empty($errors)) {
        $salary_val = $salary === '' ? null : (float)$salary;
        $sql = "UPDATE teachers SET name = ?, address = ?, phone = ?, annual_salary = ?, background_check = ? WHERE id = ?";
        if ($db->execute($sql, array($name, $address, $phone, $salary_val, $background, $id))) {
            header('Location: ' . ($auth_role === 'admin' ? 'list.php' : '../index.php'));
            exit;
        }
        $errors[] = 'Update failed';
    }
} else {
    $name = $row['name'];
    $address = $row['address'] ?? '';
    $phone = $row['phone'] ?? '';
    $salary = $row['annual_salary'] ?? '';
    $background = $row['background_check'] ?? 'pending';
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Edit Teacher</title>
    <link href="../style.css" rel="stylesheet">
</head>
<body>
    <header class="app-header">
        <div class="app-header-inner">
            <h1>Teachers</h1>
            <div class="header-row">
                <a href="../index.php" class="logout-link">Home</a>
                <a href="../logout.php" class="logout-link">Logout</a>
            </div>
        </div>
    </header>
    <div class="wrap">
        <div class="app-layout">
            <aside class="app-sidebar">
                <nav>
                    <a href="../index.php">Home</a>
                    <a href="list.php">Back to list</a>
                </nav>
            </aside>
            <main class="app-main">
                <h2 class="app-page-title">Edit Teacher</h2>
                <?php if (!empty($errors)) { ?>
                <ul class="err"><?php foreach ($errors as $e) echo '<li>' . htmlspecialchars($e) . '</li>'; ?></ul>
                <?php } ?>
                <div class="form-card">
                <form method="post" class="form">
            <div class="field">
                <label>Name <span class="req">*</span></label>
                <input type="text" name="name" required maxlength="100" value="<?php echo htmlspecialchars($name); ?>">
            </div>
            <div class="field">
                <label>Address</label>
                <input type="text" name="address" maxlength="255" value="<?php echo htmlspecialchars($address); ?>">
            </div>
            <div class="field">
                <label>Phone</label>
                <input type="text" name="phone" maxlength="20" value="<?php echo htmlspecialchars($phone); ?>">
            </div>
            <div class="field">
                <label>Annual salary</label>
                <input type="number" name="annual_salary" step="0.01" min="0" value="<?php echo htmlspecialchars($salary); ?>">
            </div>
            <div class="field">
                <label>Background check</label>
                <select name="background_check">
                    <option value="pending" <?php if ($background == 'pending') echo 'selected'; ?>>Pending</option>
                    <option value="passed" <?php if ($background == 'passed') echo 'selected'; ?>>Passed</option>
                    <option value="failed" <?php if ($background == 'failed') echo 'selected'; ?>>Failed</option>
                </select>
            </div>
            <div class="btn"><button type="submit">Update</button></div>
        </form>
                </div>
            </main>
        </div>
    </div>
</body>
</html>
<?php // --- student code end --- ?>
