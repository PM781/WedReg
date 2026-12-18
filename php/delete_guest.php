<?php
session_start();
require 'helpers.php';

if (empty($_SESSION['host'])) {
    reply(['message' => 'Please log in first.'], 401);
}
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    reply(['message' => 'Not allowed.'], 405);
}

require 'db.php';

$id = (int) ($_POST['id'] ?? 0);

// rows in guest_functions are deleted automatically (ON DELETE CASCADE)
$stmt = $conn->prepare('DELETE FROM guests WHERE id = ?');
$stmt->bind_param('i', $id);
$stmt->execute();

reply(['message' => 'Deleted']);
