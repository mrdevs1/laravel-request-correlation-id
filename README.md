# Laravel Request Correlation ID

A lightweight Laravel middleware that assigns a unique ID to every incoming HTTP request.

The ID can be used to connect application logs with the HTTP response and identify which request caused a particular issue.

## Features

- Generates a UUID for each incoming request.
- Accepts a valid UUID from the `X-Request-ID` request header.
- Replaces invalid request IDs with a newly generated UUID.
- Adds the ID to Laravel's application context.
- Makes the ID available through request attributes.
- Returns the ID in the `X-Request-ID` response header.
- Supports Laravel context propagation to dispatched jobs.

## Requirements

- PHP 8.3 or later
- Laravel 13.x

## Installation

Copy the middleware into your Laravel application:

`app/Http/Middleware/AssignRequestCorrelationId.php`

## Middleware Registration

Open `bootstrap/app.php` and register the middleware globally:

```php
use App\Http\Middleware\AssignRequestCorrelationId;
use Illuminate\Foundation\Configuration\Middleware;

->withMiddleware(function (Middleware $middleware): void {
    $middleware->append(AssignRequestCorrelationId::class);
})
```

Add this to your existing `Application::configure()` chain. Do not replace the rest of your bootstrap configuration.

## How It Works

Every incoming request receives a unique request ID.

Example response header:

```text
X-Request-ID: 550e8400-e29b-41d4-a716-446655440000
```

You can retrieve the ID from the request:

```php
$requestId = request()->attributes->get('request_id');
```

You can also retrieve it from Laravel's context:

```php
use Illuminate\Support\Facades\Context;

$requestId = Context::get('request_id');
```

## Logging Example

Laravel automatically includes context information in application logs.

```php
use Illuminate\Support\Facades\Log;

Log::info('Order processing started.');
```

The log entry will include the current request ID as context metadata.

## Using an Existing Request ID

A client or upstream service can send a UUID through the `X-Request-ID` header.

```text
X-Request-ID: 550e8400-e29b-41d4-a716-446655440000
```

Valid UUID values are preserved. Invalid values are replaced with a newly generated UUID.

## Running Tests

Run the feature tests:

```bash
php artisan test --filter=RequestCorrelationIdTest
```

## Important Notes

- Request IDs are for tracing and troubleshooting, not authentication.
- Do not use request IDs as access tokens or authorization credentials.
- Only valid UUID values are accepted from incoming headers.
- Ensure your reverse proxy or API gateway forwards the `X-Request-ID` header when needed.
- Laravel context can be propagated to jobs dispatched during the request.

## License

MIT
