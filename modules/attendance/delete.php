<?php
require_once '../../config/database.php';
requireLogin();
$db = getDB();
$id = (int)($_GET['id'] ?? 0);
if (!$id) { flash('danger','Invalid request.'); header('Location: index.php'); exit; }
$db->prepare('DELETE FROM attendance WHERE id = ?')->execute([$id]);
flash('success', 'Attendance record deleted.');
header('Location: index.php');
exit;
