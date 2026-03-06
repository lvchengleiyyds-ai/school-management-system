<?php
// My class - pupil only
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../Database.php';
require_once __DIR__ . '/../auth.php';
require_login();
if ($auth_role !== 'pupil' || $auth_role_id <= 0) {
    header('Location: ../index.php');
    exit;
}
$db = new Database($pdo);
$row = $db->fetchOne("SELECT * FROM pupils WHERE id = ?", array($auth_role_id));
if (!$row || !$row['class_id']) {
    $class = null;
} else {
    $class = $db->fetchOne("SELECT c.*, t.name AS teacher_name FROM classes c LEFT JOIN teachers t ON c.teacher_id = t.id WHERE c.id = ?", array($row['class_id']));
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>My Class</title>
    <link href="../style.css" rel="stylesheet">
</head>
<body>
    <header class="app-header">
        <div class="app-header-inner">
            <h1>My Class</h1>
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
                </nav>
            </aside>
            <main class="app-main">
                <h2 class="app-page-title">Class</h2>
                <?php if ($class) { ?>
                <div class="table-wrap">
                    <table>
                        <tr><th>Class name</th><td><?php echo htmlspecialchars($class['name']); ?></td></tr>
                        <tr><th>Capacity</th><td><?php echo (int)$class['capacity']; ?></td></tr>
                        <tr><th>Teacher</th><td><?php echo htmlspecialchars($class['teacher_name'] ?? '-'); ?></td></tr>
                    </table>
                </div>
                <?php } else { ?>
                <p>You are not assigned to a class.</p>
                <?php } ?>
            </main>
        </div>
    </div>
</body>
</html>
