# Empty Chair – Phase 1
1. Copy to `htdocs/empty-chair`, import `database/empty_chair_db.sql` in phpMyAdmin.
2. Check `config/app.php` (base path, DB, phone number).
4. Open http://localhost/empty-chair/

Phase 2 done: full Home page and archives. Re-import the SQL (drop the old database first).
Next: 3) Admin login, posters, videos  4) Enquiry admin, About, Service, Contact  5) SEO, hardening, guides, testing

## Admin (Phase 3)
Create the first admin from the XAMPP Shell, inside htdocs/empty-chair:
`php scripts/create-admin.php "Your Name" you@example.com "StrongPass123"`
Then open http://localhost/empty-chair/admin/
