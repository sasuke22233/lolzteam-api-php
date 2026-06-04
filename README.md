# lolzteam-api-php

[![CI](https://github.com/sasuke22233/lolzteam-api-php/actions/workflows/ci.yml/badge.svg)](https://github.com/sasuke22233/lolzteam-api-php/actions/workflows/ci.yml)

PHP 8.1+ client for **Lolzteam Forum** and **Market**, generated from OpenAPI.

| API | Schema |
|-----|--------|
| Forum | [`openapi/forum.json`](openapi/forum.json) |
| Market | [`openapi/market.json`](openapi/market.json) |

Upstream: [AS7RIDENIED/LOLZTEAM](https://github.com/AS7RIDENIED/LOLZTEAM/tree/main/Official%20Documentation)

## Features

- Methods and models generated via `bin/generate.php` (OpenAPI Generator 7.2)
- Optional HTTP **proxy**
- Automatic retries on **429**, **502**, **503**
- MIT license

## Install

```bash
composer require sasuke22233/lolzteam-api-php
```

## Usage

### Market

```php
<?php

use Lolzteam\Core\ClientOptions;
use Lolzteam\Market\MarketClient;

$client = new MarketClient(new ClientOptions(
    accessToken: getenv('LZT_TOKEN'),
    proxy: null, // e.g. 'http://127.0.0.1:8080'
));

$accounts = $client->categorySearch()->categoryAll(page: 1);
```

### Forum

```php
<?php

use Lolzteam\Core\ClientOptions;
use Lolzteam\Forum\ForumClient;

$client = new ForumClient(new ClientOptions(
    accessToken: getenv('LZT_TOKEN'),
));

$categories = $client->categories()->categoriesList();
```

## Regenerate from OpenAPI

Place updated schemas in `openapi/forum.json` and `openapi/market.json`, then:

```bash
composer run generate
```

Requires **Java 11+** and **PHP 8.1+**.

## Smoke test

```bash
composer install
composer run smoke
# With token:
set LZT_TOKEN=your_token   # Windows
export LZT_TOKEN=your_token # Linux/macOS
composer run smoke
```

## Packagist

1. Submit `https://github.com/sasuke22233/lolzteam-api-php` on [packagist.org](https://packagist.org/).
2. Add GitHub secrets: `PACKAGIST_USERNAME`, `PACKAGIST_TOKEN`.
3. Create a GitHub Release — workflow updates Packagist automatically.

## License

MIT — see [LICENSE](LICENSE).
