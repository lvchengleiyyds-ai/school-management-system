<?php
// My parents - pupil only
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../Database.php';
require_once __DIR__ . '/../auth.php';
require_login();
if ($auth_role !== 'pupil' || $auth_role_id <= 0) {
    header('Location: ../index.php');
    exit;
}
$db = new Database($pdo);
$parents = $db->fetchAll("
    SELECT p.* FROM parents p
    INNER JOIN pupil_parent pp ON pp.parent_id = p.id
    WHERE pp.pupil_id = ? ORDER BY p.name
", array($auth_role_id));
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>My Parents</title>
    <link href="../style.css" rel="stylesheet">
</head>
<body>
    <header class="app-header">
        <div class="app-header-inner">
            <h1>My Parents</h1>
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
                <h2 class="app-page-title">Parents</h2>
                <?php if (!empty($parents)) { ?>
                <div class="table-wrap">
                    <table>
                        <tr>
                            <th>Name</th>
                            <th>Address</th>
                            <th>Email</th>
                            <th>Phone</th>
                        </tr>
                        <?php foreach ($parents as $row) { ?>
                        <tr>
                            <td><?php echo htmlspecialchars($row['name']); ?></td>
                            <td><?php echo htmlspecialchars($row['address'] ?? ''); ?></td>
                            <td><?php echo htmlspecialchars($row['email'] ?? ''); ?></td>
                            <td><?php echo htmlspecialchars($row['telephone'] ?? ''); ?></td>
                        </tr>
                        <?php } ?>
                    </table>
                </div>
                <?php } else { ?>
                <p>No parents linked.</p>
                <?php } ?>
            </main>
        </div>
    </div>
</body>
</html>
