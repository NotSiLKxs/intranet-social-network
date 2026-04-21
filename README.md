# InsideLink

InsideLink is a local intranet-style social network built with PHP, MySQL / MariaDB, Apache, and XAMPP. It was originally created as a learning project and then rebuilt into a cleaner portfolio piece with stronger UI, safer backend behavior, and more structured product flows.

The application covers the core internal-network experience:

- account registration and sign-in
- editable profiles and profile photo handling
- team feed posts
- teammate search and connection management
- threaded private messaging
- personal gallery uploads with a full viewer

## Why this project is worth showing

This repository demonstrates more than isolated CRUD forms. It shows a backend-driven product flow with real user states, persistent data, and cross-page consistency:

- authentication and session handling
- profile management with validation
- relational data between members, posts, friends, messages, and photos
- private message threads with unread state and read tracking
- safer state-changing actions with CSRF protection
- image upload validation and local media handling
- schema alignment between the PHP app and the SQL bootstrap file
- a redesigned English UI intended to feel closer to a real internal product

## Tech stack

- PHP
- MySQL / MariaDB
- Apache
- XAMPP
- phpMyAdmin
- Bootstrap base CSS plus custom CSS

## Main features

- secure sign-up and sign-in flow using hashed passwords
- profile editing with modern form handling
- shared feed for internal updates
- people discovery and network building
- threaded inbox with unread messages, per-thread search, and local draft saving
- gallery uploads with lightbox, keyboard navigation, swipe support, and zoom controls
- graceful fallback handling for missing media files

## Project structure

- `index.php`: landing page with sign-in and registration
- `home.php`: shared internal feed
- `profile.php`: profile overview
- `edit_profile.php`: profile editor
- `friends.php`: current network
- `search.php`: people discovery
- `message.php`: threaded direct messaging
- `photos.php`: gallery management and viewer
- `app.php`: shared helpers, validation, formatting, and schema checks
- `dbcon.php`: database bootstrap using defaults, env vars, or a local config file
- `DATABASE/socialdb.sql`: database schema for a fresh local install

## Local setup

1. Clone or copy the repository into your local web root or expose it through a virtual host.
2. Start Apache and MySQL from XAMPP.
3. Import `DATABASE/socialdb.sql` into phpMyAdmin.
4. Configure the database connection using one of these options:

   - simplest: keep the default XAMPP-style values in `dbcon.php`
   - cleaner: copy `dbcon.local.example.php` to `dbcon.local.php` and edit it locally
   - alternative: set `INTRANET_DB_HOST`, `INTRANET_DB_PORT`, `INTRANET_DB_NAME`, `INTRANET_DB_USER`, `INTRANET_DB_PASS`, and `INTRANET_DB_CHARSET`

5. Open the app in the browser, for example:

   - `http://localhost/intranet-social-network/`

## Quick test flow

The SQL file creates the schema but does not seed demo users. The fastest way to test the app is:

1. Create a first account.
2. Create a second account.
3. Sign in with one account and complete some profile details.
4. Add the other account from the search screen.
5. Post in the feed, send messages, and upload a few gallery images.

## GitHub-ready repo notes

This repository is prepared for public version control:

- runtime upload folders are kept but ignored through `.gitignore`
- generated media files are not committed
- local database overrides can live in `dbcon.local.php`, which is ignored
- placeholder assets are used when runtime media is missing
- the repo avoids depending on custom proprietary font binaries

## Security and quality improvements included

- PDO prepared statements
- escaped output helpers
- CSRF tokens on state-changing forms
- authorization checks around edits and deletes
- input normalization and validation
- progressive password rehashing from legacy plain text storage to `password_hash`
- unread and read-state handling in messages
- automatic lightweight schema updates for a few newer fields

## Good next steps

- move toward an MVC or layered architecture
- add automated tests
- migrate `birthdate` from string storage to a proper `DATE` column with data migration
- add activity logging and admin moderation tools
- add screenshots or a short demo GIF for the repository page

## License

This project is released under the MIT License. See `LICENSE`.
