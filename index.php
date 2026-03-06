<?php
// Home - PDO, role-based menu
require_once 'config.php';
require_once 'Database.php';
require_once 'auth.php';
require_login();
$db = new Database($pdo);
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>School Management System</title>
    <link href="style.css" rel="stylesheet">
</head>
<body>
    <header class="app-header">
        <div class="app-header-inner">
            <h1>School Management System</h1>
            <div class="header-row">
                <span class="subtitle">Logged in as <?php echo htmlspecialchars($auth_username); ?> (<?php echo htmlspecialchars($auth_role); ?>)</span>
                <a href="logout.php" class="logout-link">Logout</a>
            </div>
        </div>
    </header>
    <div class="wrap app-home">
        <h2 class="page-title">Manage</h2>
        <ul class="module-grid">
            <?php if ($auth_role === 'admin') { ?>
                <li class="module-card"><a href="teachers/list.php">Teachers</a></li>
                <li class="module-card"><a href="classes/list.php">Classes</a></li>
                <li class="module-card"><a href="parents/list.php">Parents</a></li>
                <li class="module-card"><a href="pupils/list.php">Pupils</a></li>
            <?php } elseif ($auth_role === 'teacher') { ?>
                <li class="module-card"><a href="teachers/edit.php?id=<?php echo (int)$auth_role_id; ?>">My profile</a></li>
                <li class="module-card"><a href="classes/list.php">My classes</a></li>
                <li class="module-card"><a href="pupils/list.php">Pupils in my classes</a></li>
            <?php } elseif ($auth_role === 'parent') { ?>
                <li class="module-card"><a href="parents/edit.php?id=<?php echo (int)$auth_role_id; ?>">My profile</a></li>
                <li class="module-card"><a href="pupils/list.php">My pupils</a></li>
            <?php } elseif ($auth_role === 'pupil') { ?>
                <li class="module-card"><a href="pupils/edit.php?id=<?php echo (int)$auth_role_id; ?>">My profile</a></li>
                <li class="module-card"><a href="pupils/my_class.php">My class</a></li>
                <li class="module-card"><a href="pupils/my_parents.php">My parents</a></li>
            <?php } ?>
        </ul>
    </div>
</body>
</html>
