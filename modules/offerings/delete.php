<?php
require_once '../../config/database.php';
requireLogin();
$db = getDB();
$id = (int)($_GET['id'] ?? 0);
if (!$id) { flash('danger','Invalid request.'); header('Location: index.php'); exit; }
$row = $db->prepare('SELECT amount FROM offerings WHERE id = ?');
$row->execute([$id]);
$of = $row->fetch();
if (!$of) { flash('danger','Record not found.'); header('Location: index.php'); exit; }
$db->prepare('DELETE FROM offerings WHERE id = ?')->execute([$id]);
flash('success', 'Offering of GHS ' . number_format($of['amount'], 2) . ' deleted.');
header('Location: index.php');
exit;
