<?php
session_start();
require 'php/helpers.php';

$error = '';

if (isset($_POST['password'])) {
    if ($_POST['password'] === HOST_PASSWORD) {
        session_regenerate_id(true);
        $_SESSION['host'] = true;
        header('Location: guests.php');
        exit;
    }
    $error = 'Wrong password';
}

if (isset($_POST['logout'])) {
    session_destroy();
    header('Location: guests.php');
    exit;
}

$loggedIn = !empty($_SESSION['host']);
$title = 'Guest list';
$script = 'guests.js';
include 'php/header.php';
?>

<?php if (!$loggedIn): ?>

  <h1>Guest list</h1>
  <p>This page is for the family. Enter the password to see who is coming.</p>
  <form method="post" class="login">
    <div class="field">
      <label for="password">Password</label>
      <input type="password" id="password" name="password" required autofocus>
      <p class="error"><?php echo $error; ?></p>
    </div>
    <button type="submit">Log in</button>
  </form>

<?php else: ?>

  <div class="title-row">
    <h1>Guest list</h1>
    <form method="post">
      <button type="submit" name="logout" value="1" class="plain">Log out</button>
    </form>
  </div>

  <p id="total">Loading guests...</p>
  <ul id="counts"></ul>

  <div class="field">
    <label for="search">Search by name or phone</label>
    <input type="search" id="search">
  </div>

  <div class="table-scroll">
    <table id="guest-table">
      <thead>
        <tr>
          <th>No.</th>
          <th>Name</th>
          <th>Phone</th>
          <th>People</th>
          <th>Functions</th>
          <th>Food</th>
          <th></th>
        </tr>
      </thead>
      <tbody id="guests"></tbody>
    </table>
  </div>
  <p id="empty"></p>

<?php endif; ?>

<?php include 'php/footer.php'; ?>
