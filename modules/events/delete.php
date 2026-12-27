<?php
require_once '../../config/database.php';
requireLogin();
$db = getDB();
$id = (int)($_GET['id'] ?? 0);
if (!$id) { flash('danger','Invalid request.'); header('Location: index.php'); exit; }
$row = $db->prepare('SELECT title FROM events WHERE id = ?');
$row->execute([$id]);
$ev = $row->fetch();
if (!$ev) { flash('danger','Event not found.'); header('Location: index.php'); exit; }
$db->prepare('DELETE FROM events WHERE id = ?')->execute([$id]);
flash('success', '"' . $ev['title'] . '" deleted.');
header('Location: index.php');
exit;
