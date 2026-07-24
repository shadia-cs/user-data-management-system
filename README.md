# User Data Management System

A simple interactive web application built using HTML, CSS, PHP, and MySQL. The project allows users to enter a name and age, store the information in a MySQL database, display all records in a table, and toggle the status between 0 and 1.

## Live Demo

[Open the Live Website](http://shadia-user.gt.tc/s.php)

## Features

* Add a user's name and age using a one-line form.
* Store submitted data in a MySQL database.
* Display all stored users in a table.
* Display the ID, name, age, and status of each user.
* Toggle the user status between 0 and 1.
* Simple page styling using CSS.

## Technologies Used

* HTML
* CSS
* PHP
* MySQL
* InfinityFree
* GitHub

## Project Files

* `s.php` — Displays the form and retrieves records from the database.
* `n.php` — Receives and stores the submitted name and age.
* `toggle.php` — Changes the selected user's status between 0 and 1.
* `style.css` — Styles the form and table.
* `README.md` — Explains the project and how to run it.

## Database Structure

The project uses a table named `users` with the following columns:

| Column   | Type         | Description                              |
| -------- | ------------ | ---------------------------------------- |
| `id`     | INT          | Primary key with AUTO_INCREMENT          |
| `name`   | VARCHAR(255) | Stores the user's name                   |
| `age`    | INT          | Stores the user's age                    |
| `status` | INT          | Stores 0 or 1, with a default value of 0 |

## How the Project Works

1. The user enters a name and age in the form.
2. The form sends the data to `n.php`.
3. PHP stores the submitted data in the MySQL database.
4. The records are retrieved and displayed in a table.
5. The Toggle button changes the selected user's status from 0 to 1 or from 1 to 0.

## How to Run

1. Create a MySQL database.
2. Create a table named `users`.
3. Add the columns `id`, `name`, `age`, and `status`.
4. Update the database connection details in the PHP files.
5. Upload all files to a web server that supports PHP and MySQL.
6. Open `s.php` in a web browser.

## Author

Shadia
