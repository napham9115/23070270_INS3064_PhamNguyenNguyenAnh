# Contact Manager — INS3064 Homework 10

Full CRUD contact manager built with **PHP 8 + MySQL + PDO prepared statements**.

**Demo video:** _Homework 10 demo_ — add your own YouTube / Google Drive link here before pushing.

## Files

| File | Purpose |
| --- | --- |
| `setup.sql` | Creates database `contact_manager`, the `contacts` table and 6 sample rows |
| `config.php` | PDO constants + singleton connection, session/flash helpers, shared validation |
| `index.php` | READ — sortable list, search by name/email, total count |
| `add.php` | CREATE — form, server-side validation, insert, redirect + flash |
| `edit.php` | UPDATE — loads by `id`, sticky form, unique-email rule, redirect + flash |
| `delete.php` | DELETE — GET shows confirmation, POST performs the deletion |
| `contact_form.php` | Shared form markup used by add and edit (no duplicated form code) |
| `header.php` / `footer.php` | Common layout, navigation, flash message area |
| `style.css` | Table, forms, buttons, badges, flash messages, confirmation panel, responsive rules |

## Setup (XAMPP)

1. Copy the `contact_manager` folder into `htdocs`, then start Apache and MySQL in the XAMPP Control Panel.
2. Import the database: open phpMyAdmin → **Import** → choose `setup.sql`, **or** run
   `mysql -u root < setup.sql`.
3. If your MySQL root account has a password, edit `DB_USER` / `DB_PASS` at the top of `config.php`.
4. Open <http://localhost/INS3064/contact_manager/>.

## Notes

- Every query uses a prepared statement with named placeholders; user input is never concatenated into SQL.
- Sort columns pass through a whitelist (`SORTABLE_COLUMNS`) before reaching `ORDER BY`.
- All output is escaped with `htmlspecialchars()` through the `e()` helper.
- Delete only executes on POST, so a crawler or a page refresh cannot remove a contact.
