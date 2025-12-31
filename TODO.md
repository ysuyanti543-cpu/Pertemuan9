# TODO: Secure Website Against Attacks

## Database Security
- [ ] Update database password from empty string to strong password in api/connection.php
- [ ] Update database password in setup_database.php

## Password Security
- [ ] Replace SHA1 with bcrypt (password_hash) in api/register.php
- [ ] Replace SHA1 with bcrypt in api/Login.php
- [ ] Update password verification to use password_verify() in api/Login.php
- [ ] Update api/web/login.php to use bcrypt

## Error Handling
- [ ] Disable error_reporting in production for api/connection.php
- [ ] Disable error_reporting in production for api/Login.php
- [ ] Disable error_reporting in production for api/web/login.php

## CORS and Headers
- [ ] Restrict CORS headers in api/register.php (remove Access-Control-Allow-Origin: *)
- [ ] Add proper CORS configuration

## Session and Cookies
- [ ] Set secure cookies in api/Login.php (set secure => true for HTTPS)
- [ ] Add HttpOnly and SameSite attributes properly

## Input Validation
- [ ] Add proper input sanitization in all forms
- [ ] Add CSRF protection tokens

## HTTPS Enforcement
- [ ] Add HTTPS enforcement in .htaccess or PHP
- [ ] Update cookie settings for HTTPS

## Additional Security
- [ ] Add rate limiting for login attempts
- [ ] Implement proper session management
- [ ] Add security headers (CSP, HSTS, etc.)
