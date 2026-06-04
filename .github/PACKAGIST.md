# Packagist setup

1. Log in at https://packagist.org/ with your GitHub account.
2. Click **Submit** → paste `https://github.com/sasuke22233/lolzteam-api-php`.
3. Package name: `sasuke22233/lolzteam-api-php`.
4. In the GitHub repo → **Settings** → **Secrets and variables** → **Actions**, add:
   - `PACKAGIST_USERNAME` — your Packagist username
   - `PACKAGIST_TOKEN` — API token from https://packagist.org/profile/
5. On Packagist, enable **GitHub Service Hook** for auto-updates (or rely on `.github/workflows/release.yml` on each Release).

After the first Packagist import, install with:

```bash
composer require sasuke22233/lolzteam-api-php
```
