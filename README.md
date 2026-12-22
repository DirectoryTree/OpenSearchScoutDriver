<h1 align="center">OpenSearch Scout Driver</h1>

<p align="center">An OpenSearch driver for Laravel Scout.</p>

<p align="center">
    <a href="https://github.com/DirectoryTree/OpenSearchScoutDriver/actions/workflows/run-tests.yml"><img src="https://img.shields.io/github/actions/workflow/status/DirectoryTree/OpenSearchScoutDriver/run-tests.yml?branch=master&amp;style=flat-square" alt="Tests"></a>
    <a href="https://packagist.org/packages/directorytree/opensearch-scout-driver"><img src="https://img.shields.io/packagist/dt/directorytree/opensearch-scout-driver.svg?style=flat-square" alt="Total Downloads"></a>
    <a href="https://packagist.org/packages/directorytree/opensearch-scout-driver"><img src="https://img.shields.io/packagist/v/directorytree/opensearch-scout-driver.svg?style=flat-square" alt="Latest Version"></a>
    <a href="https://github.com/DirectoryTree/OpenSearchScoutDriver/blob/master/LICENSE"><img src="https://img.shields.io/github/license/DirectoryTree/OpenSearchScoutDriver?style=flat-square" alt="License"></a>
</p>

<p align="center">
    <a href="#installation">Installation</a>
    <span> · </span>
    <a href="#configuration">Configuration</a>
    <span> · </span>
    <a href="#usage">Usage</a>
</p>

---

## Installation

Install the package with Composer:

```bash
composer require directorytree/opensearch-scout-driver
```

Publish the Scout configuration file if your application has not already done so:

```bash
php artisan vendor:publish --provider="Laravel\Scout\ScoutServiceProvider"
```

Set Scout to use OpenSearch:

```php
'driver' => env('SCOUT_DRIVER', 'opensearch'),
```

Publish the OpenSearch client configuration:

```bash
php artisan vendor:publish --provider="DirectoryTree\OpenSearchClient\OpenSearchClientServiceProvider"
```

Publish the OpenSearch Scout configuration:

```bash
php artisan vendor:publish --provider="DirectoryTree\OpenSearchScoutDriver\OpenSearchScoutServiceProvider"
```

## Configuration

Configure the OpenSearch client connection in `config/opensearch-client.php`:

```php
'default' => env('OPENSEARCH_CONNECTION', 'default'),

'connections' => [
    'default' => [
        'base_uri' => env('OPENSEARCH_HOST', 'http://localhost:9200'),
    ],
],
```

The Scout driver configuration is published to `config/opensearch-scout.php`:

```php
'connection' => env('OPENSEARCH_SCOUT_CONNECTION'),

'refresh_documents' => env('OPENSEARCH_SCOUT_REFRESH_DOCUMENTS', false),
```

Scout uses the client's default connection unless you set `OPENSEARCH_SCOUT_CONNECTION` to a different one.

To use separate connections for reads and writes, replace the `connection` option with an array of connection names:

```php
'connection' => [
    'read' => env('OPENSEARCH_SCOUT_READ_CONNECTION'),
    'write' => env('OPENSEARCH_SCOUT_WRITE_CONNECTION'),
],
```

If either isn't set, it falls back to the client's default connection.

## Usage

Use Scout as usual:

```php
use App\Models\Post;

$posts = Post::search('laravel')->get();
```

The driver converts Scout builders into OpenSearch search requests and uses the configured OpenSearch client connection to index, delete, flush, and search models.

### Cursor Pagination

For deep pagination, use `cursorPaginate` with an explicit, stable sort:

```php
$posts = Post::search('laravel')
    ->orderBy('published_at', 'desc')
    ->orderBy('id', 'desc')
    ->cursorPaginate(25);
```

Cursor pagination uses OpenSearch `search_after` values internally and returns Laravel's standard `CursorPaginator` response shape, including `next_cursor` and `prev_cursor`.

OpenSearch only returns reusable `search_after` values for sorted searches, so cursor pagination requires at least one explicit sort. Prefer adding a unique indexed tie-breaker, such as an indexed model key, as the final sort.

## Credits

This package builds on a lot of the foundation and prior work from [Ivan Babenko](https://github.com/babenkoivan) and his Elasticsearch Laravel ecosystem packages.

We're grateful for the work he has shared with the Laravel community. If this package helps your work, consider supporting Ivan through [GitHub Sponsors](https://github.com/sponsors/babenkoivan).
