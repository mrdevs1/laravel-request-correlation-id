
<?php

namespace Tests\Feature;

use App\Http\Middleware\AssignRequestCorrelationId;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Context;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;
use Tests\TestCase;

class RequestCorrelationIdTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Route::middleware(AssignRequestCorrelationId::class)
            ->get('/_test/request-id', function (Request $request) {
                return response()->json([
                    'request_id' => $request->attributes->get('request_id'),
                ]);
            });
    }

    public function test_it_generates_a_request_id(): void
    {
        $response = $this->get('/_test/request-id');

        $requestId = $response->headers->get('X-Request-ID');

        $response->assertOk();

        $this->assertNotNull($requestId);
        $this->assertTrue(Str::isUuid($requestId));

        $response->assertJson([
            'request_id' => $requestId,
        ]);

        $this->assertSame(
            $requestId,
            Context::get('request_id')
        );
    }

    public function test_it_preserves_a_valid_incoming_request_id(): void
    {
        $requestId = (string) Str::uuid();

        $response = $this->withHeader(
            'X-Request-ID',
            $requestId
        )->get('/_test/request-id');

        $response->assertOk();

        $response->assertHeader(
            'X-Request-ID',
            $requestId
        );

        $this->assertSame(
            $requestId,
            Context::get('request_id')
        );
    }

    public function test_it_replaces_an_invalid_incoming_request_id(): void
    {
        $response = $this->withHeader(
            'X-Request-ID',
            'invalid-request-id'
        )->get('/_test/request-id');

        $requestId = $response->headers->get('X-Request-ID');

        $response->assertOk();

        $this->assertNotSame(
            'invalid-request-id',
            $requestId
        );

        $this->assertTrue(Str::isUuid($requestId));
    }
}
