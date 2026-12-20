# Security Checklist

## 1. CSRF Protection
- [x] Token generated per session
- [x] Token embedded in all POST forms
- [x] Token validated on every POST request with a 403 response

## 2. XSS Prevention
- [x] Database and user-controlled output is escaped with `htmlspecialchars(..., ENT_QUOTES, 'UTF-8')`
- [x] Audited view files: `app/views/layout.php`, `app/views/auth/*.php`, `app/views/categories/*.php`, `app/views/products/*.php`, `app/views/user/*.php`, `app/views/text.php`

## 3. SQL Injection Prevention
- [x] Database reads and writes use PDO prepared statements
- [x] Search/filter values and pagination values use bound parameters
- [x] PDO `ATTR_EMULATE_PREPARES` is disabled
- [x] Audited models: `app/models/Model.php`, `CategoryModel.php`, `ProductModel.php`, `UserModel.php`

## 4. Security Headers
- [x] `X-Content-Type-Options: nosniff`
- [x] `X-Frame-Options: DENY`
- [x] `X-XSS-Protection: 1; mode=block`
- [x] `Referrer-Policy: strict-origin-when-cross-origin`
- [x] Content Security Policy uses the required sources

## 5. Rate Limiting
- [x] Maximum 5 failed login attempts per IP in 15 minutes
- [x] Lockout message includes remaining minutes
- [x] Counter resets after successful login
- [x] Attempts are stored in `storage/ratelimit/*.json`

## 6. File Upload Security
- [x] Extension allowlist: JPG, JPEG, PNG, GIF
- [x] MIME type checked with `finfo_file()`-style `finfo`
- [x] Filesize capped at 2 MB
- [x] `getimagesize()` verifies the uploaded data is an image
- [x] Randomized filenames use `bin2hex(random_bytes(8))`
- [x] Upload directory has an `.htaccess` deny rule and script execution protection

## 7. Authentication Security
- [x] Passwords use `password_hash()` with `PASSWORD_DEFAULT`
- [x] `session_regenerate_id(true)` runs on login
- [x] Remember-me tokens are random and stored only as SHA-256 hashes
- [x] Session timeout expires authenticated sessions after 30 minutes

## 8. Additional Measures
- [x] Generic database error handling avoids exposing raw connection details to normal responses
- [x] Database credentials remain in `config/database.php`
- [x] Session cookies use HTTP-only, SameSite=Lax, and secure mode when HTTPS is used
