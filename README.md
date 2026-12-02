# Kirby Updater

Update the Kirby core of a manually installed (non-Composer) Kirby 6 site to the latest patch or minor release, right from the Panel.

As soon as an update is available, Kirby Updater provides necessary information (like known security issues) and the Update button:

![Kirby Updater before an update](.github/screenshot-pre-update.png)

After the update, the old Kirby core can be restored if necessary or deleted:

![Kirby Updater after an update](.github/screenshot-post-update.png)

## Installation

Download the [latest release](https://github.com/devmount/kirby-updater/releases/latest), extract it to `site/plugins/kirby-updater` (replace the folder when updating), or install it with Composer:

```bash
composer require devmount/kirby-updater
```

## The Updater view

Admins get an **Updater** entry in the Panel menu. Other users see neither the menu entry nor the view, and the update API is restricted to admins.

## How it works

1. The release is downloaded from GitHub into `site/kirby-updater/tmp/` and validated (required files, version, PHP requirement).
2. Only then is `kirby/` moved to `site/kirby-updater/backup-<timestamp>-<version>/` and replaced by the new folder. If anything fails, the backup is moved back automatically.
3. Older backups are removed, keeping as many as set by the `backups` option.
4. Backups of the installed major version can be restored from the backup table, which replaces the current `kirby/` folder without a backup. Backups of another major version are kept as a manual fallback.

**Only the Kirby core (`kirby/`) is backed up and replaced. Content, `site/` (including plugins and accounts) and `media/` are not touched, so keep your regular site backups.**

Kirby's server configs block `site/kirby-updater/` from web access, so old cores are never publicly reachable. Add it to your `.gitignore`.

Major upgrades are never offered. Updates are refused for Composer installs (use `composer update getkirby/cms`), a symlinked `kirby/` folder (possibly shared with other sites) and a `kirby/` folder managed by git.

## Requirements

- Kirby 6 (for Kirby 5, use [v1.1.1](https://github.com/devmount/kirby-updater/releases/tag/v1.1.1))
- PHP 8.3 or newer
- PHP `ZipArchive`
- Write access of the web server user to the `kirby/` folder, its parent folder and the `site/` folder
- `kirby/` and `site/` on the same filesystem

## Options

```php
// site/config/config.php
return [
  'devmount.kirby-updater' => [
    // number of kirby folder backups to keep (at least 1)
    'backups' => 1,
    // false only allows patch updates of the installed minor version
    'allowMinor' => true,
    // false, true (requests the Panel login page) or a URL
    // that is requested after the swap, rolling back on a 5xx response
    'smokeTest' => false,
  ],
];
```

## Limitations

- Plugins may be incompatible with a new minor release. Restore the previous backup from the backup table in that case.
- Any changes made inside the `kirby/` folder are replaced by the update. They only survive in the backup until the next update removes it.
- GitHub archives have no published checksums, so the download is validated by structure and version only.

## Development

Contributions are welcome, please read the [contribution guidelines](.github/CONTRIBUTING.md) first.

To work on the plugin, clone this repository into `site/plugins/kirby-updater` of a Kirby 6 test site with a manually installed Kirby. The Panel view is built with [kirbyup](https://github.com/johannschopplich/kirbyup), so it works without Kirby's Vue template compiler. You need Node.js (current LTS) and pnpm:

```bash
pnpm install # Get all dependencies
pnpm dev     # Development build with hot module replacement
pnpm build   # Production build to index.js and index.css
```

Commit the built `index.js` and `index.css` with your changes.

The unit tests use PHPUnit and run against a Kirby installed with Composer, so they work without a test site:

```bash
composer install # Get Kirby and PHPUnit
composer test    # Run the unit tests
```

## License

This plugin is licensed under the [MIT License](LICENSE).
