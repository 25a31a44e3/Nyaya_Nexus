# NYAYA NEXUS — PHP + MySQL starter

## Requirements
- XAMPP with Apache, MySQL and PHP 8+
- VS Code
- PHP extensions: pdo_mysql, fileinfo

## Install
1. Copy the `NYAYA-NEXUS` folder into XAMPP's `htdocs` directory.
2. Start Apache and MySQL in XAMPP Control Panel.
3. Open `http://localhost/phpmyadmin`.
4. Import `database/nyaya_nexus.sql`.
5. Check `config/config.php` and set DB credentials if needed.
6. Visit `http://localhost/NYAYA-NEXUS/public/`.

## Create the first administrator
Public registration intentionally creates advocate accounts only. In phpMyAdmin, register a normal advocate account first, then run this SQL with the correct account email:

```sql
UPDATE users SET role='admin' WHERE email='admin@example.com';
```

Log out and sign in again with that account. Use a strong unique password. Do not expose administrator registration publicly.

## Features in this starter
- Advocate self-registration and login
- PHP session authentication and role checks
- Advocate case create, list, update and delete
- Hearing list endpoint and scheduling API
- Restricted PDF/JPG/PNG document upload
- Administrator case monitoring, status analytics and audit log
- Prepared SQL statements and password_hash/password_verify

## Important production work still required
- Configure HTTPS, secure cookies, production secrets and database credentials.
- Put uploads outside the public web root and add an authenticated download endpoint.
- Add rate limiting, account recovery, MFA, backups, monitoring and security testing.
- Add consent, retention and access policies before handling real legal or personal records.
- Add validated hearing forms and full edit/delete UI as needed.
- Integrate legal research only with licensed/permitted sources and citations.
- This is not an official court integration or legal advice system.
