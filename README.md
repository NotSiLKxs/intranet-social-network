# InsideLink

InsideLink is a local intranet-style social network built with PHP, MySQL / MariaDB, Apache, and XAMPP. It was first developed as a learning project and later rebuilt into a cleaner portfolio piece with a stronger UI, safer backend behavior, and more structured product flows.

The app covers the core internal-network experience: registration, sign-in, profile management, a shared feed, teammate discovery, direct messaging, and a personal gallery with an image viewer.

## Product Tour

The screenshot flow below follows the application navigation, with authentication shown first and the main product areas ordered to match the navbar: Feed, Profile, Gallery, Network, and Inbox.

### 01. Authentication

Landing page with the sign-in and account creation flow for a local workplace network.

![InsideLink authentication screen](docs/screenshots/01-auth.png)

### 02. Feed

Shared internal feed with posts, profile context, and quick navigation into the rest of the product.

![InsideLink team feed](docs/screenshots/02-feed.png)

### 03. Profile

Detailed member profile with account information, completion progress, and gallery previews.

![InsideLink profile view](docs/screenshots/03-profile.png)

### 04. Gallery

Personal media area for uploaded images, gallery management, and the full viewer experience.

![InsideLink gallery view](docs/screenshots/04-gallery.png)

### 05. Network

Internal directory and teammate network for discovering people and managing connections.

![InsideLink network view](docs/screenshots/05-network.png)

### 06. Inbox

Threaded private messaging with conversation history, contact context, and unread-state handling.

![InsideLink inbox view](docs/screenshots/06-inbox.png)

## Why This Project Is Worth Showing

This repository demonstrates more than isolated CRUD forms. It shows a backend-driven product flow with real user states, persistent data, and cross-page consistency:

- authentication and session handling
- profile management with validation
- relational data between members, posts, friends, messages, and photos
- private message threads with unread state and read tracking
- safer state-changing actions with CSRF protection
- image upload validation and local media handling
- schema alignment between the PHP app and the SQL bootstrap file
- a redesigned English UI intended to feel closer to a real internal product

## Tech Stack

- PHP
- MySQL / MariaDB
- Apache
- XAMPP
- phpMyAdmin
- Bootstrap base CSS plus custom CSS

## Main Features

- secure sign-up and sign-in flow using hashed passwords
- editable profiles with validation and profile photo handling
- shared feed for internal updates
- people discovery and network building
- threaded inbox with unread messages, per-thread search, and local draft saving
- gallery uploads with lightbox, keyboard navigation, swipe support, and zoom controls
- graceful fallback handling for missing media files

## Project Structure

- `index.php`: landing page with sign-in and registration
- `home.php`: shared internal feed
- `profile.php`: profile overview
- `edit_profile.php`: profile editor
- `photos.php`: gallery management and viewer
- `friends.php`: current network
- `search.php`: people discovery
- `message.php`: threaded direct messaging
- `app.php`: shared helpers, validation, formatting, and schema checks
- `dbcon.php`: database bootstrap using defaults, env vars, or a local config file
- `DATABASE/socialdb.sql`: database schema for a fresh local install

## Local Setup

1. Clone or copy the repository into your local web root or expose it through a virtual host.
2. Start Apache and MySQL from XAMPP.
3. Import `DATABASE/socialdb.sql` into phpMyAdmin.
4. Configure the database connection using one of these options:

   - simplest: keep the default XAMPP-style values in `dbcon.php`
   - cleaner: copy `dbcon.local.example.php` to `dbcon.local.php` and edit it locally
   - alternative: set `INTRANET_DB_HOST`, `INTRANET_DB_PORT`, `INTRANET_DB_NAME`, `INTRANET_DB_USER`, `INTRANET_DB_PASS`, and `INTRANET_DB_CHARSET`

5. Open the app in the browser, for example:

   - `http://localhost/intranet-social-network/`

## Quick Test Flow

The SQL file creates the schema but does not seed demo users. The fastest way to test the app is:

1. Create a first account.
2. Create a second account.
3. Sign in with one account and complete some profile details.
4. Add the other account from the search screen.
5. Post in the feed, send messages, and upload a few gallery images.

## GitHub-Ready Repo Notes

- screenshots are stored in `docs/screenshots/`
- runtime upload folders are kept but ignored through `.gitignore`
- generated media files are not committed
- local database overrides can live in `dbcon.local.php`, which is ignored
- placeholder assets are used when runtime media is missing
- the repo avoids depending on custom proprietary font binaries

## Security and Quality Improvements Included

- PDO prepared statements
- escaped output helpers
- CSRF tokens on state-changing forms
- authorization checks around edits and deletes
- input normalization and validation
- progressive password rehashing from legacy plain text storage to `password_hash`
- unread and read-state handling in messages
- automatic lightweight schema updates for a few newer fields

## Good Next Steps

- move toward an MVC or layered architecture
- add automated tests
- migrate `birthdate` from string storage to a proper `DATE` column with data migration
- add activity logging and admin moderation tools
- add a short demo walkthrough or seeded sample data for easier portfolio review

## License

This project is released under the MIT License. See `LICENSE`.
