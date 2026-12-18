<?php
session_start();
require 'helpers.php';

if (empty($_SESSION['host'])) {
    reply(['message' => 'Please log in first.'], 401);
}

require 'db.php';

// join the three tables and put each guest's functions in one column
$result = $conn->query(
    "SELECT g.id, g.name, g.phone, g.email, g.side, g.people, g.food, g.arrival, g.message,
            GROUP_CONCAT(f.name ORDER BY f.starts_at SEPARATOR ',') AS functions
     FROM guests g
     JOIN guest_functions gf ON gf.guest_id = g.id
     JOIN wedding_functions f ON f.id = gf.function_id
     GROUP BY g.id
     ORDER BY g.id DESC"
);

$guests = [];
while ($row = $result->fetch_assoc()) {
    $row['id'] = (int) $row['id'];
    $row['people'] = (int) $row['people'];
    $row['functions'] = explode(',', $row['functions']);
    $guests[] = $row;
}

reply($guests);
