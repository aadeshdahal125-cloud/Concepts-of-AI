# 5CS045 mock exam (Set A): books page

## Use it
1. In phpMyAdmin, click your database, open the **SQL** tab, paste this and press **Go**:

```sql
CREATE TABLE exam_books (
    bookID INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(100) NOT NULL,
    pages INT NOT NULL
);
INSERT INTO exam_books (title, pages) VALUES
('And Then There Were None', 250),
('The Hobbit', 310);
```

2. In `config.php`, replace `your_username` and `your_password`.
3. Open a terminal **inside** this folder and upload the website files:

```
scp -P 50222 index.php edit.php delete.php config.php connect.php style.css YOUR_USERNAME@fullstack.heraldcollege.edu.np:~/exam/
```

The paper uses `-r .`, which sends the whole folder, notes included. Use that in the exam, where the folder holds only your own files.

4. Open `https://fullstack-student.heraldcollege.edu.np/~YOUR_USERNAME/exam/`

PHP only runs on a server. Double-clicking `index.php` will not work.

## What each file does

| File | What it does | Why you need it |
|---|---|---|
| `config.php` | Holds your username and password | Keeps the password in one file that stays off GitHub |
| `connect.php` | Opens the database connection | PHP needs it to talk to MySQL |
| `index.php` | Form, save, show cards | This is your web page |
| `edit.php` | Changes one row | Edit |
| `delete.php` | Removes one row | Delete |
| `style.css` | Colours and layout | Step 4 of the paper |
| `.gitignore` | Tells Git to skip `config.php` and the cheat sheet | Step 6. It is a hidden file on Mac (Cmd+Shift+. shows it) |
| `EXAM_CHEAT_SHEET.md` | Revision and new-question examples | For study only |
| `README.md` | These notes | For study only. The paper does not ask for it |

## config.php, line by line

| Line | Meaning |
|---|---|
| `<?php` | PHP code starts here |
| `$user = 'your_username';` | Saves your username. **Change it** |
| `$pass = 'your_password';` | Saves your password. **Change it**. Keep the single quotes, so a `$` in a password is safe |

## connect.php, line by line

| Code | Meaning |
|---|---|
| `require 'config.php';` | Load the username and password |
| `$pdo = new PDO(...)` | Connect. `$pdo` is now the connection |
| `host=localhost` | The database is on the same server as the page |
| `dbname=$user` | Database name = your username. **Change only if your database has another name** |
| `charset=utf8mb4` | Read all kinds of letters correctly |
| `$user, $pass` | Log in with these |
| `ERRMODE_EXCEPTION` | If the database has a problem, stop and report it |

## index.php, line by line

| Code | Meaning |
|---|---|
| `require 'connect.php';` | Connect before doing anything |
| `if ($_SERVER['REQUEST_METHOD'] == 'POST')` | Run this only when the form was sent |
| `$pdo->prepare('INSERT INTO ... (?, ?)')` | Write the SQL with `?` blanks |
| `$stmt->execute([...])` | Fill the blanks in order and run. Typed text cannot change the SQL |
| `$_POST['title']` | What was typed in the box called `title` |
| `header('Location: index.php');` | Reload the page, so refresh does not add the row again |
| `exit;` | Stop here |
| `$rows = ...->fetchAll();` | Put every row of the table into an array |
| `?>` | PHP ends, HTML starts |
| `<title>` | Name on the browser tab |
| `<link ... href="style.css">` | Connects your CSS |
| `<h1>` | Page heading |
| `<form method="post">` | Sends the typed data to this same page |
| `type="text"`, `type="number"` | Text box, number box |
| `name="title"` | The name PHP uses to get the value |
| `required` | Box cannot be empty (an empty number causes an error) |
| `<button type="submit">` | Sends the form |
| `<div class="cards">` | Holds all cards, so CSS can put them side by side |
| `foreach ($rows as $row) {` | Repeat once for each row |
| `<div class="card">` | One card for one row |
| `<?= ... ?>` | Short way to write `echo` (print) |
| `htmlspecialchars(...)` | Print as plain text, so typed HTML cannot run |
| `<?php } ?>` | End of the loop |

## edit.php and delete.php

| Code | Meaning |
|---|---|
| `edit.php?id=3` | The link says which row to use |
| `$_GET['id']` | Reads that number from the link |
| `WHERE bookID = ?` | Work on this one row only. Never leave it out |
| `$stmt->fetch()` | Get one row |
| `value="..."` | Shows the old value in the box |
| `UPDATE ... SET` | Save the new values. `$id` goes last in `execute` |
| `<form method="post">` | No `action`, so `?id=3` stays in the address |
| `DELETE FROM` | Remove the row |

## style.css

| Rule | Meaning |
|---|---|
| `body` | Lightgray page |
| `h1` | Centred, underlined, blue heading |
| `.cards` | `flex` = side by side, `flex-wrap` = new line when full, `gap` = space between |
| `.card` | White, blue border, space inside (`padding`), round corners (`border-radius`) |

A dot means a class: `.card` styles `class="card"`.

## Where to change things

| To change | Where |
|---|---|
| Username, password | `config.php` |
| Database name | `connect.php`, after `dbname=` |
| Table name | `index.php`, `edit.php`, `delete.php`: every SQL line |
| Column names | `index.php` and `edit.php`: SQL, `$_POST[...]`, `name="..."`, `$row[...]` |
| ID column | Both links in `index.php`, and the `WHERE` lines |

For new exam questions, read `EXAM_CHEAT_SHEET.md`.
