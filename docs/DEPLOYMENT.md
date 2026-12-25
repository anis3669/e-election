# Deploying E-Election

The repository includes a multi-stage [Dockerfile](../Dockerfile) and a Render blueprint in [`render.yaml`](../render.yaml). Choose either a disposable demo deployment or a persistent database deployment.

## Disposable demo

The Render blueprint configures SQLite, `DEMO_MODE=true`, and the `/up` health check. On every container start, the entrypoint runs `migrate:fresh --seed --force` and recreates demo accounts and elections. The database is stored in `/tmp`, so data is temporary and is lost when the container restarts.

1. Push the repository to GitHub and create a Render Blueprint from it.
2. Generate an application key with `php artisan key:generate --show`.
3. Set the generated value as `APP_KEY` in the Render service environment.
4. After deployment, set `APP_URL` to the service's HTTPS URL and redeploy.

The demo accounts use a known password and are shown on the landing page. This mode is for demonstrations only; it must not hold real election data.

## Persistent database

For an environment that retains data:

1. Set `DEMO_MODE=false`.
2. Configure `DB_CONNECTION`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, and `DB_PASSWORD` for a supported database.
3. Set a unique `APP_KEY`, the public `APP_URL`, and production-safe session/cache settings.
4. Configure SMTP if `ELECTION_REQUIRE_VERIFIED_EMAIL=true`.

With demo mode off, the container runs `php artisan migrate --force` at startup and does not seed demo accounts. Do not run `php artisan migrate:fresh` or `php artisan migrate --seed` against a persistent production database.

## Local image check

```powershell
$appKey = php artisan key:generate --show
docker build -t e-election .
docker run --rm -p 8080:8080 `
  -e "APP_KEY=$appKey" `
  -e APP_URL="http://localhost:8080" `
  -e DEMO_MODE=true `
  e-election
```

Generate `APP_KEY` locally; never commit it or database credentials. The container listens on the port provided by `PORT` (8080 by default). The image includes PDO drivers for SQLite, MySQL, and PostgreSQL.

## Production limitations

This is a demonstration project and has not had an independent security audit or end-to-end cryptographic verification review. Do not use it for legally binding elections or sensitive real-world voting without a complete security review and redesign as needed.
