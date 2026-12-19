use App\Http\Middleware\AssignRequestCorrelationId;
use Illuminate\Foundation\Configuration\Middleware;

// Add this to the existing application configuration chain.

->withMiddleware(function (Middleware $middleware): void {
    $middleware->append(AssignRequestCorrelationId::class);
})
