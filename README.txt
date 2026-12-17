PHARMACY MEDICINE INVENTORY SYSTEM

HOW TO RUN (XAMPP)
1. Copy the "pharmacy" folder to C:\xampp\htdocs\
2. Start Apache and MySQL in XAMPP Control Panel
3. Go to http://localhost/phpmyadmin > Import > choose database.sql > Go
4. Open http://localhost/pharmacy/login.php
5. Login:  admin  /  admin123

FILES (for explaining)
db.php              connects to the database
auth.php            session check, redirects to login.php if not logged in
login.php           login form and password checking
logout.php          ends the session
header/footer.php   navigation bar and closing tags
index.php           dashboard (cards, alerts, recently added)
medicines.php       READ medicines + search, filter, sort
icons.php           logo and icons
add_medicine.php    CREATE
edit_medicine.php   UPDATE
delete_medicine.php DELETE
medicine_fields.php form inputs shared by add and edit
check_medicine.php  validation shared by add and edit
users.php           READ accounts
add / edit / delete_user.php   the rest of user CRUD
style.css           all the design

LIKELY QUESTIONS DURING PRESENTATION
Q: How do you protect pages?
A: auth.php checks $_SESSION['user_id']. If it is not set, go to login.php.

Q: Why is the password a long random text in the database?
A: password_hash() scrambles it. password_verify() checks it at login.

Q: What are the ? in the queries?
A: Prepared statements. Input is sent separately from the SQL, so it blocks SQL injection.

Q: What is htmlspecialchars / clean()?
A: Stops typed HTML or scripts from running on the page.

Q: How does the search work?
A: The form sends the words to PHP and the query uses LIKE.

Q: How is the username remembered?
A: A cookie saved for 30 days. The password is never saved in it.

Q: How do you know what was recently added?
A: ORDER BY id DESC, the newest record has the biggest id.

Q: When is a medicine "Low Stock" or "Expiring Soon"?
A: 10 pieces or less, or expiring within 30 days.

Q: Did you use JavaScript?
A: No. Menu and eye icon use a checkbox with CSS, delete uses a PHP confirm page.
