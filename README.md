# Tiles Showroom MIS (Full Project)
## Contents
- Frontend: HTML, CSS, JS (Chart.js via CDN)
- Backend: PHP (MySQL)
- Database: SQL schema + CSV import script
- Backup: PHP export script
- CSV: tiles_showroom_dataset.csv (500 records)

## Quick setup (XAMPP / WAMP / LAMP)
1. Place the `tiles_mis_project` folder into your webserver root (e.g., `C:\xampp\htdocs\` or `/var/www/html/`).
2. Start Apache and MySQL.
3. Create the database and table:
   - Import `sql/tiles_mis_schema.sql` using phpMyAdmin or the MySQL CLI.
4. Import CSV:
   - Use `php/import_csv.php` from browser (or CLI) to load `tiles_showroom_dataset.csv` into `showroom_data` table.
   - Make sure `php/db_connect.php` has correct DB credentials.
5. Open `index.html` in your browser via `http://localhost/tiles_mis_project/index.html`.

## Notes
- Chart.js is loaded via CDN in dashboard to show sales trends and stock summary.
- All PHP files assume the database name is `tiles_mis` and credentials are root with an empty password by default.
- For security, change DB credentials and secure PHP scripts before production use.
