<?php
require 'helpers.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    reply(['message' => 'Please use the registration form.'], 405);
}

require 'db.php';

// gets a text field, or '' if it is missing
function field($name)
{
    $value = $_POST[$name] ?? '';
    return is_string($value) ? trim($value) : '';
}

$name = field('name');
$phone = preg_replace('/[\s-]/', '', field('phone'));
$phone = preg_replace('/^(\+91|0)(?=\d{10}$)/', '', $phone);
$email = field('email');
$side = field('side');
$people = filter_var(field('people'), FILTER_VALIDATE_INT);
$food = field('food');
$stay = field('stay') === 'yes';
$arrival = $stay ? field('arrival') : null;
$message = str_replace("\r\n", "\n", field('message'));

// keep only the functions that really exist
$picked = isset($_POST['functions']) && is_array($_POST['functions']) ? $_POST['functions'] : [];
$functions = [];
$result = $conn->query('SELECT id, name FROM wedding_functions ORDER BY starts_at');
while ($row = $result->fetch_assoc()) {
    if (in_array($row['id'], $picked, true)) {
        $functions[$row['id']] = $row['name'];
    }
}

// same checks as register.js, because javascript can be turned off
$errors = [];

if (mb_strlen($name) < 3 || mb_strlen($name) > 80) {
    $errors['name'] = 'Enter your full name';
}
if (!preg_match('/^[6-9]\d{9}$/', $phone)) {
    $errors['phone'] = 'Enter a 10 digit mobile number';
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 100) {
    $errors['email'] = 'Enter a valid email address';
}
if (!in_array($side, ['Bride', 'Groom'], true)) {
    $errors['side'] = 'Choose a side';
}
if ($people === false || $people < 1 || $people > 10) {
    $errors['people'] = 'Enter a number from 1 to 10';
}
if (count($functions) === 0) {
    $errors['functions'] = 'Pick at least one function';
}
if (!in_array($food, ['Veg', 'Non-veg', 'Jain'], true)) {
    $errors['food'] = 'Choose a food preference';
}
if ($stay && !in_array($arrival, ['2027-02-11', '2027-02-12', '2027-02-13', '2027-02-14'], true)) {
    $errors['arrival'] = 'Choose a date from 11 to 14 February 2027';
}
if (mb_strlen($message) > 200) {
    $errors['message'] = 'Please keep the message shorter';
}

if ($errors) {
    reply(['message' => 'Please fix the fields marked in red.', 'errors' => $errors], 422);
}

// save the guest and their functions together, or nothing at all
$conn->begin_transaction();
try {
    $stmt = $conn->prepare(
        'INSERT INTO guests (name, phone, email, side, people, food, arrival, message)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?)'
    );
    $stmt->bind_param('ssssisss', $name, $phone, $email, $side, $people, $food, $arrival, $message);
    $stmt->execute();
    $guestId = $conn->insert_id;

    $stmt = $conn->prepare('INSERT INTO guest_functions (guest_id, function_id) VALUES (?, ?)');
    foreach (array_keys($functions) as $functionId) {
        $stmt->bind_param('is', $guestId, $functionId);
        $stmt->execute();
    }
    $conn->commit();
} catch (mysqli_sql_exception $e) {
    $conn->rollback();

    // 1062 is MySQL's duplicate entry error, phone is the unique column
    if ($e->getCode() === 1062) {
        reply([
            'message' => 'Please fix the fields marked in red.',
            'errors' => ['phone' => 'This number is already registered'],
        ], 422);
    }
    reply(['message' => 'Could not save your registration. Please try again.'], 500);
}

reply([
    'guest' => [
        'id' => $guestId,
        'name' => $name,
        'phone' => $phone,
        'people' => $people,
        'functions' => array_values($functions),
        'food' => $food,
        'arrival' => $arrival,
    ],
], 201);
