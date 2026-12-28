# Ofijan backend CI/CD

## Workflows

- `.github/workflows/backend-ci.yml` runs on pull requests to `main`, pushes to
  `main`, and manual dispatch. It installs the locked Composer dependencies
  with PHP 8.3, lints application PHP files, boots Laravel, validates fresh
  MariaDB migrations, runs the complete Laravel test suite, and audits Composer
  dependencies.
- `.github/workflows/backend-deploy.yml` deploys only after the named CI
  workflow completes successfully on `main`. It uses the GitHub
  `production` environment. Configure required reviewers on that environment
  before enabling production deployment.

## GitHub repository secrets

Configure these under **Settings → Secrets and variables → Actions → Secrets**.
Never put private keys or server credentials in the repository.

| Secret | Expected value |
| --- | --- |
| `CPANEL_HOST` | Verified cPanel SSH hostname (last recorded: `ramos.hostns.io`) |
| `CPANEL_USERNAME` | `ofijancom` |
| `CPANEL_PORT` | SSH port (last recorded: `22`) |
| `CPANEL_SSH_KEY` | Private SSH key dedicated to GitHub Actions → cPanel access |
| `DEPLOY_KNOWN_HOSTS` | Pinned known-hosts line for the verified SSH host key |
| `DEPLOY_PATH` | Absolute production application directory; last recorded: `/home/ofijancom/2019api.ofijan.com` |

Verify the hostname, port, host key and application path against the current
cPanel account before the first production run. The previously recorded host
key fingerprint was `SHA256:WBf9Y/o/t+ckBiFVfDI0bjdNvEv4uoMEfnR0HCi77Kg`;
do not trust a newly scanned key unless its fingerprint matches the host
provider's verified fingerprint.

## Production environment protection

1. Open **Settings → Environments → production**.
2. Add at least one required reviewer.
3. Restrict deployment branches to `main`.
4. Keep the SSH secrets scoped to this environment where possible.
5. Do not run the deploy workflow until the CI workflow has a successful run
   and the first manual review has confirmed the target directory and Git
   remote.

## Server-side preflight enforced by the deploy workflow

The deployment refuses to proceed unless:

- `DEPLOY_PATH` contains Laravel's `artisan`, a production `.env`, and `.git`.
- The checkout is on `main`.
- The Git remote is this repository:
  `biblecode123-ai/ofijan-backend`.
- The server working tree is clean.
- The update can be applied as a fast-forward.

If a deployment cache command fails after the fast-forward, the workflow
attempts to reset the code to the previous commit. It never deletes or replaces
the production `.env`.

## Database migration policy

The live API has a documented manual SQL release process. Production CI/CD
**must not run** `php artisan migrate`, `migrate:fresh`, seeders, or database
cleanup commands automatically. Review and back up the database, then apply
approved production SQL separately with an explicit release plan.

The CI migration step runs only against its disposable MariaDB service.

## Current limitations to resolve before first deployment

- The cPanel account previously reported PHP CLI 8.3.37 but no Composer
  executable in PATH. The deploy workflow therefore does not run Composer on
  production. The repository currently tracks `vendor/`; this should be
  corrected in a separate controlled dependency/deployment change before
  relying on server-side `composer install`.
- The production path and Git remote must be confirmed from the live shell.
  Do not bypass the clean-tree or remote checks to force a deployment.
- A GitHub Actions job can fail before allocating a runner (job has no runner
  name/ID and no steps). That is an Actions runner/billing/availability issue,
  not a PHP test failure. Check repository Actions permissions and the account
  Actions usage/billing limits before diagnosing application code.
