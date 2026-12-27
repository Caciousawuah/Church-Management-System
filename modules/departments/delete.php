<?php
require_once '../../config/database.php';
requireLogin();
$db = getDB();
$id = (int)($_GET['id'] ?? 0);
if (!$id) { flash('danger','Invalid request.'); header('Location: index.php'); exit; }
$row = $db->prepare('SELECT name FROM departments WHERE id = ?');
$row->execute([$id]);
$dept = $row->fetch();
if (!$dept) { flash('danger','Department not found.'); header('Location: index.php'); exit; }
$db->prepare('DELETE FROM departments WHERE id = ?')->execute([$id]);
flash('success', '"' . $dept['name'] . '" deleted successfully.');
header('Location: index.php');
exit;
