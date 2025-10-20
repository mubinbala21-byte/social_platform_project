Social Media Platform (PHP + MySQL) - Minimal Implementation
------------------------------------------------------------
Author: Generated for Mohamed Mubin Bala (example)
Date: 2025-10-20

What this contains
- A minimal social platform implemented with PHP (PDO) + MySQL and vanilla HTML/CSS/JS.
- Uses password_hash(), prepared statements, session handling, XSS-safe output.
- Folders: includes/, css/, js/, uploads/
- A SQL schema file and a PHP setup script to create a sample user & posts.

Quick setup (local development)
1. Copy the project folder to your PHP webserver root (e.g., XAMPP htdocs or /var/www/html).
2. Create a MySQL database named `social_platform` (or change DB name in includes/db.php).
3. Import the SQL schema: mysql -u root -p social_platform < database/schema.sql
   OR run the included setup_sample.php from your browser to create tables & sample data automatically.
4. Make sure uploads/ is writable by the webserver (chmod 775 uploads).
5. Open the site in your browser: http://localhost/social_platform_project/index.php

Test account (created by setup_sample.php)
- Full name: Mohamed Mubin Bala
- Email: mohamed.bala@example.com
- Password: Password123!

Files of interest
- includes/db.php         -> PDO database connection (edit DB credentials here)
- includes/functions.php  -> common helper functions (escape, auth check)
- register.php / login.php / logout.php
- dashboard.php           -> user's timeline & post form
- profile.php             -> public profile and my profile editing
- messages.php / send_message.php
- ajax/search_users.php   -> live search (used by JS)
- setup_sample.php        -> creates tables and sample user/posts (run once)

Security notes
- All DB queries use prepared statements.
- Output is escaped with htmlspecialchars() to prevent XSS.
- Passwords are hashed using password_hash().
- This is a learning project — do not use in production without further hardening (CSRF tokens, stricter file upload checks, rate-limiting, HTTPS).

Need help?
Reply here if you want:
- Extra features (likes, comments, friend requests)
- A version using friend relationships
- An export to a single ZIP with sample images embedded

Enjoy!
