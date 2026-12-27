<?php
require_once '../../config/database.php';
requireLogin();
$db = getDB();
$id = (int)($_GET['id'] ?? 0);
if (!$id) { flash('danger','Invalid request.'); header('Location: index.php'); exit; }
$stmt = $db->prepare('SELECT first_name, last_name FROM members WHERE id = ?');
$stmt->execute([$id]);
$member = $stmt->fetch();
if (!$member) { flash('danger','Member not found.'); header('Location: index.php'); exit; }
$db->prepare('DELETE FROM members WHERE id = ?')->execute([$id]);
flash('success', 'Member "' . $member['first_name'] . ' ' . $member['last_name'] . '" deleted successfully.');
header('Location: index.php');
exit;
