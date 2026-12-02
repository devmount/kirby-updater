# Security Policy

## Supported Versions

Only the latest stable release of this plugin receives security updates. Please make sure you can reproduce the issue with it before reporting.

## Reporting a Vulnerability

Please do not report vulnerabilities via public issues. Instead, report them privately via [GitHub's private vulnerability reporting](https://github.com/devmount/kirby-updater/security/advisories/new). You will receive a response as soon as possible, and the issue will be disclosed publicly once a fix is released.

This applies to issues like non-admin users being able to access the Updater view or trigger an update, restore or deletion, backups or temporary files becoming publicly reachable, a manipulated download or backup name leading to files being written or deleted outside of the plugin's folders, or remote data being able to inject code into the Panel. Everything else can be filed as a normal bug report. Vulnerabilities of Kirby itself must be reported to [the Kirby team](https://github.com/getkirby/kirby/security).

## FAQ

### 1. Who can use the updater?

Only Panel admins. The menu entry is hidden for other users, and the view as well as the update, restore and delete API routes refuse requests of non-admin users.

### 2. Which external servers are contacted?

The plugin requests the version and security data from getkirby.com (`security.json` and `releases.json`) and, when updating, downloads the release archive of the target version from GitHub. If the `smokeTest` option is enabled, it also requests your own site (the Panel login page or the configured URL) after the update. No data about your site or users is sent anywhere.

### 3. Which files are changed?

Only the `kirby/` folder (the Kirby core) is replaced, and backups and temporary files are written to `site/kirby-updater/`. Content, the rest of the `site/` folder and `media/` are never touched.

### 4. Are backups of an old, possibly vulnerable Kirby version publicly reachable?

No. Backups are stored in `site/kirby-updater/`, which Kirby's server configs block from web access. Keep this in mind if you use a custom server config, and delete backups you don't need anymore from the backup table.
