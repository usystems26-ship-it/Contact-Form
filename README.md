# PHP Contact Form

A simple glass-style contact form built with HTML, PHP, and MySQL.

## Features
- Responsive glass-style UI
- Client-side required fields
- PHP validation for empty inputs and email format
- MySQL storage using mysqli and SQL INSERT
- Thank-you message after successful submission

## Setup
1. Place the project folder in your web server root (for example, XAMPP htdocs or WAMP www).
2. Start Apache and MySQL.
3. Open the project in your browser:
   - http://localhost/Contact%20Form/

## Database
The project uses the MySQL database name `contact_db` and creates the `contacts` table automatically through `config.php`.

If your MySQL user is not `root` with an empty password, update the credentials in `config.php`.
