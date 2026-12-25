# E-Election

[![CI](https://github.com/anis3669/e-election/actions/workflows/ci.yml/badge.svg)](https://github.com/anis3669/e-election/actions/workflows/ci.yml)

E-Election is a full-stack demonstration of an online election workflow. Voters can browse scheduled elections, cast one ballot, and check a receipt. Administrators can create elections, manage candidates, and review results.

> **Important:** This is a learning and portfolio project, not an independently audited voting system. Do not use it for legally binding elections or sensitive real-world voting.

## Features

- Voter registration, optional email verification, election search, and live status
- One vote per user per election, enforced by the database
- Receipt-code checks that confirm a ballot record without exposing the candidate
- Results hidden from voters until polls close; administrators can see live tallies
- Election and candidate management, audit trail, and closed-election CSV export
- Responsive interface with light and dark themes

## Technology

| Area | Stack and purpose |
|---|---|
| Backend | PHP 8.2+ and Laravel 12. Controllers handle HTTP requests; `VotingService` validates and records votes in a transaction; `ResultsService` calculates results. |
| Frontend | Vue 3 with Inertia.js 2, Tailwind CSS 4, Vite, Lucide icons, and Inter. |
| Database | Laravel Eloquent and migrations; SQLite, MySQL/MariaDB, and PostgreSQL are supported. The Docker image includes drivers for SQLite, MySQL, and PostgreSQL. |
| Quality and deployment | Pest tests, Pint, GitHub Actions, and an optional Docker/Render deployment. |

## Database model

- `users`: voter and administrator accounts.
- `elections`: poll schedule and publication state; status is derived from the current time.
- `candidates`: candidates belonging to an election.
- `voter_participations`: records who voted. A unique `(user_id, election_id)` index prevents repeat voting.
- `ballots`: election, candidate, receipt code, and calendar date; contains no `user_id`.
- `audit_logs`: administrative actions and vote events, without the selected candidate.

Participation and ballot records are written in one database transaction. The records are separated to reduce direct identity linkage, but the design is **not cryptographic anonymity or end-to-end verifiable voting**: shared election/date information and privileged database access remain relevant privacy risks. A receipt confirms that a matching ballot record exists; it does not independently prove tally correctness.

## Run locally (PowerShell)

Requirements: PHP 8.2+, Composer, Node.js 22+, npm, and a supported SQL database.

```powershell
composer install
npm.cmd ci
if (-not (Test-Path .env)) { Copy-Item .env.example .env }
php artisan key:generate
```

The example environment uses MySQL and the database name `e_voting`. Create that database or configure `DB_*` in `.env` for another database, then run:

```powershell
php artisan migrate --seed
npm.cmd run build
php artisan serve
```

For frontend hot reload, run `npm.cmd run dev` in another terminal. Seeding creates `admin@demo.test` and `voter@demo.test`, both with the password `password`. These are demo accounts; use them only in a disposable local environment, never in production.

## Checks

```powershell
php artisan test
.\vendor\bin\pint --test
npm.cmd run build
```

## Deployment

See [docs/DEPLOYMENT.md](docs/DEPLOYMENT.md) for the included Docker/Render setup. `DEMO_MODE=true` rebuilds a disposable database on container startup and displays demo login details; never enable it for a persistent production election service.
