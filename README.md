# PteroCA Pelican Addon

The official [PteroCA](https://pteroca.com) addon for **Pelican Panel**. It extends the Pelican API with the few things PteroCA needs and Pelican does not offer on its own.

> **Which addon do I need?**
>
> | Your panel | Addon |
> | --- | --- |
> | **Pelican 1.x** | `pelican-addon` (this repository) |
> | **Pterodactyl 2.x** | [`pterodactyl-addon-v2`](https://github.com/PteroCA-Org/pterodactyl-addon-v2) |
> | **Pterodactyl 1.x** | [`pterodactyl-addon`](https://github.com/PteroCA-Org/pterodactyl-addon) |
>
> All of them do the same job.

> **Release status:** the first release is published together with PteroCA 0.7. The installation command below works from then on.

## Features

- **Client API keys.** PteroCA creates and removes client API keys for its users. Pelican has no API for this, so **PteroCA cannot create accounts without the addon**.
- **Administrators.** Administrators from PteroCA become root administrators in Pelican, so they can manage every server.
- **Single sign-on.** Users open Pelican from PteroCA without logging in again.
- **Version check.** PteroCA shows the addon version and warns when the addon is missing.

## Requirements

- Pelican Panel 1.0 or newer
- PteroCA 0.7 or newer (it detects Pelican on its own)
- An application API key that belongs to a **root administrator** and has **read and write access to all resources**

## Installation

Run this command in the root directory of your Pelican panel, usually `/var/www/pelican`:

```bash
curl -fLo pteroca.zip https://github.com/PteroCA-Org/pelican-addon/releases/latest/download/pteroca.zip && unzip -oq pteroca.zip -d plugins && rm pteroca.zip && chown -R www-data:www-data plugins/pteroca && php artisan p:plugin:install pteroca
```

If your web server uses a different user than `www-data`, change it in the command. Pelican stores the state of the plugin in its files, so that user has to own them.

You can also open **Plugins** in the Pelican admin area, import the archive from its URL and click **Install**.

Then open **Settings → Pterodactyl / Pelican** in PteroCA and run the connection test.

### Docker

```bash
docker compose exec panel sh -c 'curl -fLo /tmp/pteroca.zip https://github.com/PteroCA-Org/pelican-addon/releases/latest/download/pteroca.zip && unzip -oq /tmp/pteroca.zip -d plugins && rm /tmp/pteroca.zip && php artisan p:plugin:install pteroca'
```

Keep `/var/www/html/plugins` in a volume, as in the official compose file. Otherwise the addon disappears when the container is recreated.

## Updating

```bash
php artisan p:plugin:update pteroca
```

The update keeps the settings, including the single sign-on key. It is also available with one click on the **Plugins** page in Pelican.

## Single sign-on

1. Generate the key in the Pelican directory:

   ```bash
   php artisan pteroca:generate-secret-key
   ```

2. Paste the printed key into **Settings → Pterodactyl / Pelican** in PteroCA and enable single sign-on there.

The key is stored as `PTEROCA_SSO_SECRET` in the `.env` file of Pelican. You can also set it by hand in the settings of the plugin in the Pelican admin area.

Accounts with two-factor authentication are not signed in this way. They have to log in to Pelican directly.

## PteroCA administrators

**PteroCA administrators get the Root Admin role in Pelican**, the same as in Pterodactyl. They need it to manage servers of other users. PteroCA grants the role when the administrator account is created or changed, and takes it away when the user is no longer an administrator.

The regular API of Pelican does not grant this role and does not change accounts that have it. The addon does both, so keep the application API key secret: it gives full control over Pelican.

The account that owns the API key is protected. The addon never deletes it and never takes its role away.

## Troubleshooting

**PteroCA says that the addon was not detected**

- Check that it is installed and enabled: `php artisan p:plugin:list`
- Check that the application API key belongs to a root administrator and has read and write access to **all** resources. The addon rejects keys with fewer permissions.

**Single sign-on shows `Invalid token`**

The keys in PteroCA and Pelican differ, or the clocks of the two servers are more than a minute apart.

**Single sign-on shows `Cannot login with 2FA enabled`**

The account uses two-factor authentication. Log in to Pelican directly.

## API

All endpoints except the last one need the application API key.

| Method | Path | Purpose |
| --- | --- | --- |
| `GET` | `/api/application/pteroca/version` | Addon and panel version |
| `PATCH` | `/api/application/pteroca/users/{id}` | Change the e-mail, username, password or Root Admin role |
| `DELETE` | `/api/application/pteroca/users/{id}` | Delete an account without servers |
| `POST` | `/api/application/pteroca/users/{id}/api-keys` | Create a client API key |
| `DELETE` | `/api/application/pteroca/users/{id}/api-keys/{identifier}` | Delete a client API key |
| `POST` | `/pteroca/authorize` | Single sign-on with a signed token |

The addon does not contact any other service. Pelican itself checks GitHub for updates of the addon.

## Building the release

```bash
./build.sh
```

Attach both files from `dist` to the GitHub release: `pteroca.zip` and `update.json`. The release tag has to be `v` followed by the version from `plugin.json`.

## Support

- [Documentation](https://docs.pteroca.com)
- [Discord](https://discord.com/invite/Gz5phhuZym)
- [Issues](https://github.com/PteroCA-Org/pelican-addon/issues)

Report security problems privately through [GitHub security advisories](https://github.com/PteroCA-Org/pelican-addon/security/advisories/new).

## License

MIT, see [LICENSE.md](LICENSE.md).
