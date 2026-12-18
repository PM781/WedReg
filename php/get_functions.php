<?php
require 'helpers.php';
require 'db.php';

$result = $conn->query('SELECT id, name, starts_at, place FROM wedding_functions ORDER BY starts_at');

$functions = [];
while ($row = $result->fetch_assoc()) {
    $time = strtotime($row['starts_at']);
    $functions[] = [
        'id' => $row['id'],
        'name' => $row['name'],
        'date' => date('D, d M Y', $time),
        'time' => date('g:i a', $time),
        'place' => $row['place'],
    ];
}

reply($functions);
