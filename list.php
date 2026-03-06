<?php
// Teachers list - admin only
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../Database.php';
require_once __DIR__ . '/../auth.php';
require_login();
if ($auth_role !== 'admin') {
    header('Location: ../index.php');
    exit;
}
$db = new Database($pdo);
$rows = $db->fetchAll("SELECT * FROM teachers ORDER BY name");
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Teachers</title>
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
                    <?php if ($auth_role === 'admin') { ?><a href="add.php">Add Teacher</a><?php } ?>
                </nav>
            </aside>
            <main class="app-main">
                <h2 class="app-page-title">List</h2>
                <div class="table-wrap">
            <table>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Address</th>
                    <th>Phone</th>
                    <th>Salary</th>
                    <th>Background check</th>
                    <th>Actions</th>
                </tr>
                <?php foreach ($rows as $row) { ?>
                <tr>
                    <td><?php echo (int)$row['id']; ?></td>
                    <td><?php echo htmlspecialchars($row['name']); ?></td>
                    <td><?php echo htmlspecialchars($row['address'] ?? ''); ?></td>
                    <td><?php echo htmlspecialchars($row['phone'] ?? ''); ?></td>
                    <td><?php echo htmlspecialchars($row['annual_salary'] ?? ''); ?></td>
                    <td><?php echo htmlspecialchars($row['background_check'] ?? ''); ?></td>
                    <td class="actions">
                        <?php if ($auth_role === 'admin') { ?>
                        <a href="edit.php?id=<?php echo (int)$row['id']; ?>">Edit</a>
                        <a href="delete.php?id=<?php echo (int)$row['id']; ?>" onclick="return confirm('Delete this record?');">Delete</a>
                        <?php } else { ?>—<?php } ?>
                    </td>
                </tr>
                <?php } ?>
            </table>
                </div>
            </main>
        </div>
    </div>
</body>
</html>
<?php // --- student code end --- ?>
