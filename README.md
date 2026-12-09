# Camagru

A small Instagram-style website: take a photo with your webcam (or upload one), add an overlay, and share it in a public gallery where people can like and comment.

Plain PHP 8.3 (no framework), PostgreSQL, nginx, vanilla JavaScript, Docker.

## Run it

```sh
cp .env.example .env        # then edit .env: set a real DB_PASS
docker compose up --build
```

| What | URL |
|---|---|
| Website | http://localhost:8080 (the `APP_PORT` in `.env`) |
| Emails (Mailpit) | http://localhost:8025 (the `MAILPIT_PORT` in `.env`) |

Every email the site sends (account confirmation, password reset, new comment) is caught by Mailpit: open it to click the links.

To start again with an empty database: `docker compose down -v`.

## Folders

```
docker/        nginx and PHP container settings
db/init.sql    database tables (created on the first start)
src/public/    the only folder the browser can reach (index.php, css, js, overlays, uploads)
src/app/       Core (router, session, CSRF...), Controllers, Models, Views
```

See `PROJECT_PLAN.md` for the full list of features.
