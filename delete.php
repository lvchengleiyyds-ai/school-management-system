<?php
// Delete teacher - admin only
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../Database.php';
require_once __DIR__ . '/../auth.php';
require_login();
if ($auth_role !== 'admin') {
    header('Location: ../index.php');
    exit;
}
$db = new Database($pdo);
$id = (int)($_GET['id'] ?? 0);
if ($id > 0) {
    $db->execute("UPDATE classes SET teacher_id = NULL WHERE teacher_id = ?", array($id));
    $db->execute("DELETE FROM teachers WHERE id = ?", array($id));
}
header('Location: list.php');
exit;
// --- student code end ---
?>
