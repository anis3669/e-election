# E-Election upgrade: handoff / progress

## Done (Phase 1: backend, untested locally because no PHP in the authoring sandbox)
- New schema: elections, candidates (per election), voter_participations (WHO voted),
  ballots (WHAT was voted, no user_id), audit_logs, users.role
- VotingService (single DB transaction + unique index), ResultsService (ties handled)
- Admin: election + candidate CRUD, schedule/ballot locking after start, CSV export after close
- Security: role not mass-assignable, throttle:vote, email verification, audit trail
- Pest tests (VotingTest, AdminTest), GitHub Actions CI, DemoSeeder + `php artisan demo:reset`
- Controllers return Inertia pages (Vue pages NOT written yet)

## First thing to run locally
    composer install && cp .env.example .env && php artisan key:generate
    php artisan migrate:fresh --seed && php artisan test
Fix any failures, then commit. Demo logins: admin@demo.test / voter@demo.test (password: password)

## Phase 2 (done): frontend - Inertia + Vue 3 + Tailwind v4
- All Blade UI removed. Pages in resources/js/Pages: Welcome, Receipt, Elections/{Index,Show},
  Admin/Elections/{Index,Show}, Auth/*, Profile/Edit. Layouts: AppLayout, GuestLayout.
- Verified `npm run build` succeeds. Tests call withoutVite() in tests/TestCase.php.
- Accounts that have voted cannot be deleted (prevents delete -> re-register -> vote again).

## Phase 2b (done): UI design system
- Dark mode (palette remap in resources/css/app.css), Inter font, lucide icons, glass navbar,
  toasts, modals, live countdowns, donut + animated result bars, receipt ticket, admin dashboard
  with stat cards / tabs / modals. Shared classes: .card .input .btn .btn-ghost .btn-danger .chip

## Phase 3 (todo): ship it
- Run `./vendor/bin/pint` locally, commit, re-add the pint step in .github/workflows/ci.yml
- Dockerfile + free host (Render web service + free MySQL-compatible DB), DEMO_MODE=true,
  ELECTION_REQUIRE_VERIFIED_EMAIL=false if no SMTP, scheduler/cron for demo:reset
- README: screenshots, architecture + ER diagram, "design decisions" section
  (ballot secrecy, receipt-freeness, race safety, locked schedules), live demo link
