## Teleferico — Copilot / AI agent guidance

This project is a small PHP web app (XAMPP-style) with a thin frontend. The goal of these instructions is to help AI coding agents become productive quickly by pointing out the architecture, common patterns, and important files to reference.

1) Big picture (what touches what)
- Entrypoint / UI: `index.php` — builds the HTML UI and embeds a small `window.API` object that points to backend endpoints under `logica/`.
- Frontend assets: `interfaz/` — `script.js`, `style.css`. The JS uses `window.API` (see `index.php`) to call backend endpoints like `logica/list_reports.php` or `logica/save_report.php`.
- Backend endpoints: `logica/*.php` — each file is generally a request handler (login, register, list_reports, save_report, etc.). Treat these as HTTP endpoints, often returning HTML fragments or performing DB updates.
- Database layer: `conexion/config.php` — exposes getPDO() and centralizes DB connection options. Use this for any DB access.

2) Key conventions and patterns
- Sessions: most endpoints call `session_start()` and set/check `$_SESSION['username']` and `$_SESSION['user_id']`. `index.php` detects admin with a simple lowercase check: `(strtolower($username) === 'admin')`.
- Auth: passwords are stored using `password_hash()` and verified with `password_verify()` (see `logica/register.php` and `logica/login.php`). Follow this pattern for new auth-related work.
- DB access: use `getPDO()` from `conexion/config.php`. Prepared statements are already used in examples — keep using prepared statements and avoid string interpolation in SQL queries.
- Error handling: many files use `try { ... } catch (Throwable $e) { ... }`. When adding new endpoints return clear error messages or appropriate HTTP responses.
- File structure rules: backend endpoints live in `logica/` and expect to be callable from the web root (e.g., `logica/login.php`). Keep relative paths consistent (many files use `__DIR__` and `../` to locate shared files).

3) Developer workflows (how to run & debug)
- Local server: The project expects XAMPP/Apache + PHP. Put the repo under your web server docroot (example: `C:\xampp\htdocs\teleferico_simple`).
- Test DB connection: run the CLI script `conexion/test_db_connection.php` with PHP CLI to verify DB connectivity (example using XAMPP PHP binary). The README in `interfaz/` documents this.
- DB defaults: `BDteleferico` database, default XAMPP user `root` with empty password in `conexion/config.php` (do not commit real creds).
- Quick debug: check Apache/PHP error logs and use try/catch in PHP endpoints; add temporary var_dump/echo only for local debugging and remove them later.

4) Integration points and external dependencies
- MySQL via PDO (native). There's no external package manager in this repo (no composer usage detected). Keep changes simple and avoid introducing heavy dependencies unless necessary.
- Frontend JS calls: the UI relies on `window.API` set by `index.php`. When creating or changing endpoints, update `index.php`'s `window.API` definitions if the route names change.

5) Small examples and references (copy/paste targets)
- Use DB via the shared helper:

  require_once __DIR__ . '/conexion/config.php';
  $pdo = getPDO();

- Admin gating in `index.php` (UI-level): the template checks:

  $isAdmin = $isLogged && strtolower($username) === 'admin';

  Many UI elements (report creation modal, buttons) are shown/hidden based on `data-is-admin` and `data-is-logged` attributes on the `<body>`.

6) What to avoid / repository rules
- Do NOT commit real credentials. `conexion/config.php` contains a comment telling you not to upload it — keep secrets out of the repo.
- Keep endpoints in `logica/`. Adding API-like controllers should still follow the established pattern: simple PHP request handlers using `getPDO()` and session checks.

7) Useful files to open when working on tasks
- `index.php` — main template, `window.API` mapping, and UI/permission hints
- `interfaz/script.js` — frontend behavior that calls the `logica/` endpoints
- `conexion/config.php` — DB helper and connection defaults
- `logica/login.php`, `logica/register.php` — canonical auth patterns (password_hash/verify, session use)
- `logica/list_reports.php`, `logica/save_report.php` (and other `logica/*.php`) — examples of read/write patterns

If any section is unclear or you'd like expanded examples (for instance, typical JSON responses from `list_reports.php` or exact query shapes), tell me which endpoint or file to inspect and I will update this guidance.
