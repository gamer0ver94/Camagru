# Camagru: Project Plan

## What it is
A small Instagram-style web app. Users take a photo with their webcam, or upload one, and pick a PNG with transparency (a frame, a sticker and so on) to lay on top. **The server merges the two images.** Every result goes into a public gallery where people can like and comment.

## What needs to be done

### Users
- [x] Sign up with email, username and a password that meets a minimum complexity rule.
- [x] Confirm the account through a unique link sent by email.
- [x] Log in with username and password.
- [x] Reset a forgotten password by email.
- [x] Log out in one click from any page.
- [x] Edit username, email and password.
- [x] A setting for "email me when someone comments on my image" that is **on by default** and can be turned off.

### Gallery (public)
- [x] Shows every user's images, newest first.
- [x] Paginated, with **at least 5 per page**.
- [x] Only logged-in users can like or comment.
- [x] A new comment sends an email to the image's author, if that setting is on.

### Editor (logged-in users only; reject anyone else politely)
- [x] Main section: webcam preview, the list of overlay images and a capture button.
- [x] The capture button stays **disabled until an overlay is selected**.
- [x] Side section: thumbnails of the user's earlier pictures.
- [x] An image upload as an alternative to the webcam.
- [x] **The merge happens on the server.**
- [x] Users can delete their own images and no one else's.

### General
- [x] Header, main section and footer, with a responsive layout that works on mobile.
- [x] **Zero errors, warnings or log lines** in the browser console or the server logs. The only exception is `getUserMedia()` errors.
- [ ] Works on Firefox 41+ and Chrome 46+. (Tested in a current Chrome; still to test in Firefox.)
- [x] Starts with **one command** (`docker compose up`).
- [x] Secrets live in a `.env` file that is **gitignored**. Committing credentials fails the project.

### Security (checked at evaluation)
- [x] Hash passwords (`password_hash` / `password_verify`).
- [x] Prevent XSS: escape all output with `htmlspecialchars`.
- [x] Prevent SQL injection: use PDO prepared statements only.
- [x] Validate uploads: check the real MIME type and the size, re-encode the image with GD, and keep the files out of any path where they could run.
- [x] Add CSRF tokens to every form and every state-changing request.
- [x] Check on the server that a user owns an image before deleting it.
- [x] Validate every form on the server as well as in the browser.

## Technologies

The main rule is **no framework or library you didn't write yourself, unless it has an equivalent in PHP's standard library.** In practice, that means plain PHP.

| Layer | Choice |
|---|---|
| Backend | **PHP 8.3, no framework**, no Composer packages |
| Database | **PostgreSQL 17** through **PDO** (`pdo_pgsql`) |
| Image merge | **GD extension** (`imagecreatefrompng`, `imagecopy`) |
| Frontend | HTML, CSS and **vanilla JS** (`getUserMedia`, `fetch`, `canvas`). A pure-CSS framework is allowed, but no JS libraries |
| Web server | **Nginx + PHP-FPM** |
| Email | `mail()` sending through **msmtp** to a real SMTP server, or to **Mailpit**/MailHog for testing |
| Deploy | **Docker Compose** with nginx, php, db and mailpit containers |

## Suggested structure (MVC)

```
camagru/
├── docker-compose.yml
├── .env                  # gitignored
├── .env.example
├── .gitignore
├── docker/
│   ├── nginx/default.conf
│   └── php/Dockerfile    # php-fpm + gd + pdo_pgsql + msmtp
├── db/init.sql           # users, images, likes, comments, tokens
└── src/
    ├── public/           # only web-exposed folder
    │   ├── index.php     # front controller / router
    │   ├── css/
    │   ├── js/
    │   ├── overlays/     # PNGs with alpha
    │   └── uploads/      # final images (no PHP execution)
    └── app/
        ├── Core/         # Router, Database (PDO), Session, Csrf, Mailer, View
        ├── Controllers/  # Auth, User, Gallery, Editor, Image
        ├── Models/       # User, Image, Like, Comment
        └── Views/        # layout.php (header/footer), auth/, gallery/, editor/, user/
```

## Suggested order
1. Docker setup and database schema.
2. Router, layout and PDO.
3. Sign-up, confirmation email, login, reset and profile.
4. Editor: webcam, overlays, upload and server-side merge.
5. Gallery: pagination, likes, comments and notification emails.
6. A security pass and a check that every console is clean.
7. Bonus features only after all of the above is solid.

## Bonus ideas (only assessed if the mandatory part is perfect)
- [x] Live overlay preview on the webcam feed.
- [x] AJAX for likes and comments (the plain forms still work without JS).
- Infinite scroll in the gallery.
- Sharing to social networks.
- Animated GIF rendering.

## Notes
- `getUserMedia` only works on `localhost` or over HTTPS, so use `localhost` while testing.
- Overlay images must be PNGs with an alpha channel.
