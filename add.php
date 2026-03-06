<?php
// Add teacher - admin only
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../Database.php';
require_once __DIR__ . '/../auth.php';
require_login();
if ($auth_role !== 'admin') {
    header('Location: ../index.php');
    exit;
}
$db = new Database($pdo);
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
        $sql = "INSERT INTO teachers (name, address, phone, annual_salary, background_check) VALUES (:name, :address, :phone, :salary, :bg)";
        if ($db->execute($sql, array(
            ':name' => $name,
            ':address' => $address,
            ':phone' => $phone,
            ':salary' => $salary_val,
            ':bg' => $background
        ))) {
            header('Location: list.php');
            exit;
        }
        $errors[] = 'Save failed';
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Add Teacher</title>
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
                <h2 class="app-page-title">Add Teacher</h2>
                <?php if (!empty($errors)) { ?>
                <ul class="err"><?php foreach ($errors as $e) echo '<li>' . htmlspecialchars($e) . '</li>'; ?></ul>
                <?php } ?>
                <div class="form-card">
                <form method="post" class="form">
            <div class="field">
                <label>Name <span class="req">*</span></label>
                <input type="text" name="name" required maxlength="100" value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>">
            </div>
            <div class="field">
                <label>Address</label>
                <input type="text" name="address" maxlength="255" value="<?php echo htmlspecialchars($_POST['address'] ?? ''); ?>">
            </div>
            <div class="field">
                <label>Phone</label>
                <input type="text" name="phone" maxlength="20" value="<?php echo htmlspecialchars($_POST['phone'] ?? ''); ?>">
            </div>
            <div class="field">
                <label>Annual salary</label>
                <input type="number" name="annual_salary" step="0.01" min="0" placeholder="32000">
            </div>
            <div class="field">
                <label>Background check</label>
                <select name="background_check">
                    <option value="pending">Pending</option>
                    <option value="passed">Passed</option>
                    <option value="failed">Failed</option>
                </select>
            </div>
            <div class="btn"><button type="submit">Save</button></div>
        </form>
                </div>
            </main>
        </div>
    </div>
</body>
</html>
<?php // --- student code end --- ?>
