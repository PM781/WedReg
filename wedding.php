<?php
$title = 'Register for the wedding of Ananya and Rohan';
$script = 'register.js';
include 'php/header.php';
?>

<section id="form-section">
  <h1>Wedding registration</h1>
  <p>Fill this once for your whole family. Please register before 31 January.</p>

  <form id="register-form" novalidate>
    <div class="field">
      <label for="name">Full name</label>
      <input type="text" id="name" name="name" maxlength="80" autocomplete="name">
      <p class="error" data-for="name"></p>
    </div>

    <div class="row">
      <div class="field">
        <label for="phone">Mobile number</label>
        <input type="tel" id="phone" name="phone" maxlength="15" autocomplete="tel">
        <p class="error" data-for="phone"></p>
      </div>
      <div class="field">
        <label for="email">Email</label>
        <input type="email" id="email" name="email" maxlength="100" autocomplete="email">
        <p class="error" data-for="email"></p>
      </div>
    </div>

    <div class="row">
      <div class="field">
        <label for="side">Guest of</label>
        <select id="side" name="side">
          <option value="">Select</option>
          <option value="Bride">Ananya (bride)</option>
          <option value="Groom">Rohan (groom)</option>
        </select>
        <p class="error" data-for="side"></p>
      </div>
      <div class="field">
        <label for="people">Number of people</label>
        <input type="number" id="people" name="people" min="1" max="10" value="1">
        <p class="error" data-for="people"></p>
      </div>
    </div>

    <fieldset class="field">
      <legend>Functions you will attend</legend>
      <!-- rows are added by register.js using AJAX -->
      <table>
        <thead>
          <tr>
            <th><input type="checkbox" id="select-all" aria-label="Select all functions"></th>
            <th>Function</th>
            <th>Date</th>
            <th>Time</th>
            <th class="hide-small">Place</th>
          </tr>
        </thead>
        <tbody id="functions">
          <tr><td colspan="5">Loading functions...</td></tr>
        </tbody>
      </table>
      <p class="error" data-for="functions"></p>
    </fieldset>

    <fieldset class="field">
      <legend>Food preference</legend>
      <label class="option"><input type="radio" name="food" value="Veg"> Veg</label>
      <label class="option"><input type="radio" name="food" value="Non-veg"> Non-veg</label>
      <label class="option"><input type="radio" name="food" value="Jain"> Jain</label>
      <p class="error" data-for="food"></p>
    </fieldset>

    <div class="field">
      <label class="option"><input type="checkbox" id="stay" name="stay" value="yes"> We need a room to stay</label>
    </div>
    <div class="field" id="arrival-box">
      <label for="arrival">Arrival date</label>
      <input type="date" id="arrival" name="arrival" min="2027-02-11" max="2027-02-14">
      <p class="error" data-for="arrival"></p>
    </div>

    <div class="field">
      <label for="message">Message for the couple (optional)</label>
      <textarea id="message" name="message" rows="3" maxlength="200"></textarea>
      <p class="hint"><span id="count">0</span>/200</p>
      <p class="error" data-for="message"></p>
    </div>

    <p class="error" id="form-error" role="alert"></p>
    <button type="submit" id="submit">Register</button>
    <button type="reset" class="plain">Clear</button>
  </form>
</section>

<section id="done-section">
  <h1>Thank you, <span id="done-name"></span></h1>
  <p>Your registration is saved. Here is what we have noted down.</p>
  <table class="summary">
    <tbody id="summary"></tbody>
  </table>
  <button type="button" id="another">Register another family</button>
</section>

<noscript><p>Please turn on JavaScript to use this form.</p></noscript>

<?php include 'php/footer.php'; ?>
