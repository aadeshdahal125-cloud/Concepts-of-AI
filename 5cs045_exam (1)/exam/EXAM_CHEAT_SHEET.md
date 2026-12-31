# 5CS045 exam cheat sheet

**In the exam:** the mock paper allows the student server, W3Schools and GitHub. The [server guide](https://fullstack.heraldcollege.edu.np/guide) has ready-made `config.php`, `connect.php`, upload and Git commands. Check your real paper allows it. The `index.php` in this pack also works with the guide's two files.

## Order of work
1. Table in phpMyAdmin, add a few rows
2. Folder `exam`, then `config.php` and `connect.php`
3. `index.php`
4. `style.css`
5. Upload, open, add one row (steps 1 to 5: 1 h 10 min)
6. GitHub
7. Word document on Canvas (steps 6 and 7: 20 min)

## 1. Create a table in phpMyAdmin
1. Log in and click your database (your username) on the left.
2. Create table: name `exam_books`, columns `3`, press Create or Go.
3. Fill in:

| Name | Type | Length | Also |
|---|---|---|---|
| bookID | INT | | Index: PRIMARY, tick A_I |
| title | VARCHAR | 100 | |
| pages | INT | | |

4. Press Save. Open the **Insert** tab, leave `bookID` empty, type a title and pages, press Go.

## 2. Connect PHP to MySQL
```php
<?php
require 'config.php';
$pdo = new PDO("mysql:host=localhost;dbname=$user;charset=utf8mb4", $user, $pass);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
```

## 3. Insert a record
```php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $stmt = $pdo->prepare('INSERT INTO exam_books (title, pages) VALUES (?, ?)');
    $stmt->execute([$_POST['title'], $_POST['pages']]);
    header('Location: index.php');
    exit;
}
```

## 4. Display records
```php
$rows = $pdo->query('SELECT * FROM exam_books')->fetchAll();
```
```php
<?php foreach ($rows as $row) { ?>
    <div class="card">
        <p>Title: <?= htmlspecialchars($row['title']) ?></p>
    </div>
<?php } ?>
```

## 4b. Edit and delete (`edit.php`, `delete.php`)
Links inside each card in `index.php`:
```php
<a href="edit.php?id=<?= htmlspecialchars($row['bookID']) ?>">Edit</a>
<a href="delete.php?id=<?= htmlspecialchars($row['bookID']) ?>">Delete</a>
```
```php
$stmt = $pdo->prepare('UPDATE exam_books SET title = ?, pages = ? WHERE bookID = ?');
$stmt->execute([$_POST['title'], $_POST['pages'], $_GET['id']]);

$stmt = $pdo->prepare('DELETE FROM exam_books WHERE bookID = ?');
$stmt->execute([$_GET['id']]);
```
For a new question, change the table name, ID column, column names and inputs in these files too. Keep `?id=` and `$_GET['id']`. **Never leave out `WHERE`.**

## 5. Form fields and column types

| Data | Column type | Input |
|---|---|---|
| Words | VARCHAR(100) | `type="text"` |
| Whole number | INT | `type="number"` |
| Money or decimal | DECIMAL(8,2) | `type="number" step="0.01"` |
| Date | DATE | `type="date"` |
| Email | VARCHAR(100) | `type="email"` |

## 6. Change the CSS

| Paper asks for | Write |
|---|---|
| Another colour | `color: red;` for text, `background-color: yellow;` for background |
| Another border | `border: 3px solid green;` |
| No underline | delete the `text-decoration` line |
| Grid instead of flex | `.cards { display: grid; grid-template-columns: repeat(3, 1fr); gap: 10px; }` |
| Space outside cards | `margin: 10px;` |
| Centred text in cards | `text-align: center;` inside `.card` |

## 7. A new question: what to change

**Four things must match:**
1. Table name: the same in phpMyAdmin, INSERT and SELECT.
2. Column names: the same in phpMyAdmin, INSERT and `$row['...']`. Capitals count.
3. `name="x"` in the form matches `$_POST['x']`.
4. Columns in INSERT = number of `?` = values in `execute`, in the same order.

**Free to choose:** headings, label words, button words.

**Leave alone:** `connect.php`, `$pdo`, `$stmt`, `$rows`, `$row`, classes `cards` and `card`.

**Warning:** never use Replace All on the word `title`. It also breaks the `<title>` tag.

### Books to Students

| Existing code (Books) | New question (Students) | What to change | Changed code |
|---|---|---|---|
| Database = your username | Same | Nothing | `dbname=$user` |
| Table `exam_books` | `exam_students` | Table name, every file | `FROM exam_students` |
| ID `bookID` | `studentID` | ID column, everywhere | `$row['studentID']` |
| Columns `title`, `pages` | `name`, `age` | Column names | `(name, age)` |
| Types VARCHAR(100), INT | Same | Match the new data | `age INT` |
| 2 form inputs | 2 inputs | Label, type, name | `<input type="number" name="age" required>` |
| `INSERT INTO exam_books (title, pages)` | Students table | Table and columns | `INSERT INTO exam_students (name, age) VALUES (?, ?)` |
| `$_POST['title'], $_POST['pages']` | name, age | The words in quotes | `$_POST['name'], $_POST['age']` |
| `SELECT * FROM exam_books` | Students table | Table | `SELECT * FROM exam_students` |
| Variables `$rows`, `$row` | Same | Nothing (they fit any topic) | `foreach ($rows as $row)` |
| Card `Title:` `$row['title']` | Name | Label and column | `Name: <?= htmlspecialchars($row['name']) ?>` |
| CSS | Same | Nothing | |

## 8. Five worked examples
Run the SQL, then replace the matching lines in `index.php`. Also change the words in `<title>` and `<h1>`. The first PHP block holds the two lines inside the `if`, then the `$rows` line. Also change `bookID` in the Edit and Delete links, and make the same changes in `edit.php` and `delete.php`.

### Example 1: Students
```sql
CREATE TABLE exam_students (
    studentID INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    age INT NOT NULL
);
```
```php
$stmt = $pdo->prepare('INSERT INTO exam_students (name, age) VALUES (?, ?)');
$stmt->execute([$_POST['name'], $_POST['age']]);
$rows = $pdo->query('SELECT * FROM exam_students')->fetchAll();
```
```html
Name: <input type="text" name="name" required>
Age: <input type="number" name="age" required>
```
```php
<p>ID: <?= htmlspecialchars($row['studentID']) ?></p>
<p>Name: <?= htmlspecialchars($row['name']) ?></p>
<p>Age: <?= htmlspecialchars($row['age']) ?></p>
```

### Example 2: Products (price with decimals)
```sql
CREATE TABLE exam_products (
    productID INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    price DECIMAL(8,2) NOT NULL
);
```
```php
$stmt = $pdo->prepare('INSERT INTO exam_products (name, price) VALUES (?, ?)');
$stmt->execute([$_POST['name'], $_POST['price']]);
$rows = $pdo->query('SELECT * FROM exam_products')->fetchAll();
```
```html
Name: <input type="text" name="name" required>
Price: <input type="number" step="0.01" name="price" required>
```
```php
<p>ID: <?= htmlspecialchars($row['productID']) ?></p>
<p>Name: <?= htmlspecialchars($row['name']) ?></p>
<p>Price: <?= htmlspecialchars($row['price']) ?></p>
```

### Example 3: Courses (three inputs, so three `?`)
```sql
CREATE TABLE exam_courses (
    courseID INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    code VARCHAR(20) NOT NULL,
    credits INT NOT NULL
);
```
```php
$stmt = $pdo->prepare('INSERT INTO exam_courses (name, code, credits) VALUES (?, ?, ?)');
$stmt->execute([$_POST['name'], $_POST['code'], $_POST['credits']]);
$rows = $pdo->query('SELECT * FROM exam_courses')->fetchAll();
```
```html
Name: <input type="text" name="name" required>
Code: <input type="text" name="code" required>
Credits: <input type="number" name="credits" required>
```
```php
<p>ID: <?= htmlspecialchars($row['courseID']) ?></p>
<p>Name: <?= htmlspecialchars($row['name']) ?></p>
<p>Code: <?= htmlspecialchars($row['code']) ?></p>
<p>Credits: <?= htmlspecialchars($row['credits']) ?></p>
```

### Example 4: Employees (date)
```sql
CREATE TABLE exam_employees (
    employeeID INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    hireDate DATE NOT NULL
);
```
```php
$stmt = $pdo->prepare('INSERT INTO exam_employees (name, hireDate) VALUES (?, ?)');
$stmt->execute([$_POST['name'], $_POST['hireDate']]);
$rows = $pdo->query('SELECT * FROM exam_employees')->fetchAll();
```
```html
Name: <input type="text" name="name" required>
Hire date: <input type="date" name="hireDate" required>
```
```php
<p>ID: <?= htmlspecialchars($row['employeeID']) ?></p>
<p>Name: <?= htmlspecialchars($row['name']) ?></p>
<p>Hire date: <?= htmlspecialchars($row['hireDate']) ?></p>
```

### Example 5: Customers (email)
```sql
CREATE TABLE exam_customers (
    customerID INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    city VARCHAR(50) NOT NULL
);
```
```php
$stmt = $pdo->prepare('INSERT INTO exam_customers (name, email, city) VALUES (?, ?, ?)');
$stmt->execute([$_POST['name'], $_POST['email'], $_POST['city']]);
$rows = $pdo->query('SELECT * FROM exam_customers')->fetchAll();
```
```html
Name: <input type="text" name="name" required>
Email: <input type="email" name="email" required>
City: <input type="text" name="city" required>
```
```php
<p>ID: <?= htmlspecialchars($row['customerID']) ?></p>
<p>Name: <?= htmlspecialchars($row['name']) ?></p>
<p>Email: <?= htmlspecialchars($row['email']) ?></p>
<p>City: <?= htmlspecialchars($row['city']) ?></p>
```

## 9. Upload with SCP
1. Put your username and password in `config.php` and save all files.
2. Open a terminal inside the `exam` folder. Windows: open the folder, click the address bar, type `powershell`, press Enter. Mac: type `cd ` in Terminal, drag the folder in, press Enter.
3. Run (capital `-P`):
```
scp -P 50222 -r . YOUR_USERNAME@fullstack.heraldcollege.edu.np:~/exam/
```
4. The first time, type `yes`. Type your password (nothing shows while typing).
5. Open `https://fullstack-student.heraldcollege.edu.np/~YOUR_USERNAME/exam/` and add one row.

Changed a file? Run the same command again.

In this practice folder, `-r .` also uploads `README.md` and this sheet. To send only the website, replace `-r .` with `index.php edit.php delete.php config.php connect.php style.css`.

## 10. GitHub
1. On github.com/new, name it `5cs045-mock-YOUR_STUDENT_ID`, choose **Public**, add nothing else (no README), press Create. Copy the HTTPS address.
2. First time only:
```
git config --global user.name "Your Name"
git config --global user.email "YOUR_COLLEGE_EMAIL"
```
3. Make sure the file `.gitignore` contains `config.php` (in this practice folder it also lists this sheet).
4. In the `exam` folder:
```
git init
git add .
git status
```
`config.php` must **not** be in that list. Then:
```
git commit -m "Add books page with insert form and cards"
git branch -M main
git remote add origin YOUR_GITHUB_URL
git push -u origin main
```
5. Git may ask you to sign in. Use a **token**, not your GitHub password: Settings, Developer settings, Personal access tokens, Tokens (classic), Generate new token, tick `repo`, copy it.

## 11. Word document for Canvas
Open the assignment named on your paper (mock: **MockExam**) and submit one Word document with:
```
Name:
Student ID:
Set: A   (use the letter on your paper)
Page URL: https://fullstack-student.heraldcollege.edu.np/~YOUR_USERNAME/exam/
GitHub URL: https://github.com/YOUR_GITHUB_NAME/5cs045-mock-YOUR_STUDENT_ID
```

## 12. Common errors

| You see | Fix |
|---|---|
| Blank page or error 500 | Log in with `ssh -p 50222 YOUR_USERNAME@fullstack.heraldcollege.edu.np`, then run `tail ~/.sessions/php-error.log` |
| `Access denied for user` | Wrong username or password in `config.php` |
| `Unknown database` | Wrong name after `dbname=` |
| `Base table or view not found` | Table name differs from phpMyAdmin |
| `Unknown column` | Column name differs from phpMyAdmin |
| `Invalid parameter number` | The number of `?` and values is different |
| `Undefined array key` | `name="..."`, `$_POST[...]` or `$row[...]` is spelled differently |
| `bookID doesn't have a default value` or `Duplicate entry '0'` | Tick A_I on the ID column |
| `Parse error: syntax error` | Missing `;` `'` `)` or `}` on that line or the line above |
| `headers already sent` | Remove any space or text before the first `<?php` |
| PHP code shows, or the file downloads | Open the server URL, not the file on your computer |
| CSS does not show | File must be `style.css`; press Ctrl+F5 |
| 403 Forbidden | The server folder needs `index.php`; upload again |
| `Connection timed out` | Check internet and `-P 50222` |
| `Permission denied` when uploading | Wrong password, wrong folder name, or folder locked (ask tutor) |
| `remote origin already exists` | `git remote set-url origin YOUR_GITHUB_URL` |
| `src refspec main does not match any` | You have not committed yet |
| `config.php` is on GitHub | `git rm --cached config.php`, commit, push, and tell your tutor |

## 13. Remember these
```
require 'connect.php';
$_SERVER['REQUEST_METHOD'] == 'POST'
$stmt = $pdo->prepare('INSERT INTO tableName (a, b) VALUES (?, ?)');
$stmt->execute([$_POST['a'], $_POST['b']]);
header('Location: index.php'); exit;
$rows = $pdo->query('SELECT * FROM tableName')->fetchAll();
foreach ($rows as $row) { }
htmlspecialchars($row['a'])
```
On W3Schools search: **PHP MySQL prepared statements** (read the PDO part), **PHP forms**, **CSS flexbox**.
