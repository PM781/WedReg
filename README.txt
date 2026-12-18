WEDDING EVENT REGISTRATION FORM

Made with HTML, CSS, JavaScript, jQuery, AJAX, JSON, PHP and MySQL.

HOW TO RUN ON XAMPP
1. Start Apache and MySQL from the XAMPP Control Panel.
2. Copy the wedding-form folder into C:\xampp\htdocs
3. Open http://localhost/phpmyadmin and create a database called wedding.
4. Select it, open the Import tab, choose setup.sql and click Import.
5. Open http://localhost/wedding-form/wedding.php

Database details are in php/db.php. The guest list password is in
php/helpers.php.

TABLES
wedding_functions   the functions, with date, time and place
guests              one row for each registration
guest_functions     which guest is attending which function

FILES
wedding.php               registration form
guests.php                guest list for the family
css/style.css             all styles
js/register.js            form checks and AJAX for the form
js/guests.js              AJAX for the guest list
php/db.php                database connection
php/register.php          checks and saves a registration
php/get_functions.php     sends the functions as JSON
php/get_guests.php        sends the guest list as JSON
php/delete_guest.php      deletes a registration
php/helpers.php           JSON reply function and the password
php/header.php, footer.php  shared by both pages
