# AGENTS.md

Instructions for AI coding agents working on this repository. Human contributors, please read the [contribution guidelines](.github/CONTRIBUTING.md), which also apply to agents.

## Project

Kirby Updater is a Kirby 6 plugin that updates the Kirby core (`kirby/` folder) of manually installed sites to the latest patch or minor release from the Panel, with backups and restore.

- `index.php` registers the plugin: options, the Panel area with the Updater view and the admin-only API routes
- `src/Updater.php` contains all update, restore, delete and backup logic
- `src/components/UpdaterView.vue` is the Panel view, `src/index.js` registers it
- `index.js` and `index.css` are the committed build output of the Panel view
- `tests/` contains the PHPUnit tests, `tests/TestCase.php` sets up a Kirby site in a temp folder and a `TestUpdater` with fixture data instead of remote requests
- Backups and temporary files are written to `site/kirby-updater/` of the Kirby site

The plugin only runs inside a Kirby 6 site, so changes beyond the unit tests are tested by placing the repository in `site/plugins/kirby-updater` of a test site with a manually installed (non-Composer) Kirby.

## Commands

- `pnpm install` and `composer install` to install dependencies
- `pnpm dev` for a development build with hot module replacement
- `pnpm build` to build `index.js` and `index.css` (CI fails if the committed build output is outdated)
- `composer test` to run the unit tests

Run `pnpm build` after every change to the Vue source and commit the result. Run `composer test` before considering a change done. There is no linter or formatter yet.

## Conventions

- Keep changes small and focused on the issue, no unrelated refactoring or drive-by "improvements"
- Follow the existing architecture and code style, don't add dependencies without asking the maintainer
- Use tabs for indentation, strict comparisons with explicit `=== true` / `=== false` checks and aligned assignments in PHP
- Use Kirby's classes (e.g. `Dir`, `F`, `Remote`) and exceptions with clear messages for admins
- Every action changing the `kirby/` folder must keep the installation working on failure (lock, validate before the swap, restore the backup on errors)
- Use the Options API and Kirby's Panel UI components (`k-*`) in the Vue view
- Keep comments short, starting with a capital letter, breaking only at 120 characters
- Add or extend tests in `tests/` for new or changed logic, without network access (use the fixtures of `TestUpdater`)
- Update the README when changing options, requirements or behavior

## Commits and pull requests

Start commit messages with one of the emojis listed in the [contribution guidelines](.github/CONTRIBUTING.md#git-commit-messages), use the imperative mood and limit the first line to 72 characters. Pull requests must reference a previously discussed issue and fill in the [PR template](.github/PULL_REQUEST_TEMPLATE.md), including the disclosure of how much was AI generated.
