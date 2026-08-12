<?php

use Illuminate\Support\Facades\Route;
use App\Models\SubscriptionPayment;
use App\Models\Subscription;
use App\Http\Resources\SubscriptionPaymentResource;
use Illuminate\Http\Request;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

Route::get('/posts/enhance', function () {
    return view('posts.enhance');
})->middleware(['auth', 'roles:admin,encoder']);

// ── Admin: Payment Approval Workflow ──────────────────────────────────

Route::middleware(['auth'])->prefix('admin')->group(function () {

    // Main dashboard page (JS handles all data loading client-side)
    Route::get('/payments', function () {
        try {
            $user = auth()->user();
            if (!$user || !$user->hasAnyRole(['admin', 'encoder'])) {
                abort(403, 'Unauthorized');
            }
            return view('admin.payments');
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Payments dashboard error: ' . $e->getMessage());
            return view('admin.payments');
        }
    });

    // JSON endpoint for JS to fetch paginated payment data
    Route::get('/payments/data', function (Request $request) {
        try {
            $user = auth()->user();
            if (!$user || !$user->hasAnyRole(['admin', 'encoder'])) {
                abort(403, 'Unauthorized');
            }

            $status = $request->query('status', '');
            $page = (int) $request->query('page', 1);

            $query = SubscriptionPayment::with('user', 'plan');

            if ($status && in_array($status, ['pending', 'approved', 'rejected'])) {
                $query->where('status', $status);
            }

            $payments = $query->latest()->paginate(20, ['*'], 'page', $page);
            $data = SubscriptionPaymentResource::collection($payments);

            return response()->json([
                'success' => true,
                'data'    => $data,
                'meta'    => [
                    'current_page' => $payments->currentPage(),
                    'per_page'     => $payments->perPage(),
                    'total'        => $payments->total(),
                    'last_page'    => $payments->lastPage(),
                ],
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
                'data'    => [],
            ], 500);
        }
    });

    // Approve payment (POST)
    Route::post('/payments/{id}/approve', function ($id) {
        try {
            $user = auth()->user();
            if (!$user || !$user->hasAnyRole(['admin', 'encoder'])) {
                abort(403, 'Unauthorized');
            }

            $service = app(\App\Services\SubscriptionPaymentService::class);
            $payment = $service->approvePayment((int) $id, $user);

            return response()->json([
                'success' => true,
                'message' => 'Payment approved successfully. Premium activated for user.',
                'data'    => new SubscriptionPaymentResource($payment),
            ]);
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Payment approval error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 400);
        }
    });

    // Reject payment (POST)
    Route::post('/payments/{id}/reject', function (Request $request, $id) {
        try {
            $user = auth()->user();
            if (!$user || !$user->hasAnyRole(['admin', 'encoder'])) {
                abort(403, 'Unauthorized');
            }

            $reason = $request->input('notes', '');

            $service = app(\App\Services\SubscriptionPaymentService::class);
            $payment = $service->rejectPayment((int) $id, $user, $reason);

            return response()->json([
                'success' => true,
                'message' => 'Payment rejected successfully.',
                'data'    => new SubscriptionPaymentResource($payment),
            ]);
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Payment rejection error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    });
});

// ── Admin: Revenue Dashboard ──────────────────────────────────────────

Route::get('/admin/revenue', function () {
    try {
        $user = auth()->user();
        if (!$user || !$user->hasAnyRole(['admin', 'encoder'])) {
            abort(403, 'Unauthorized');
        }
        $service = app(\App\Services\AdminBiDashboardService::class);
        $data = $service->getRevenueAnalytics();
        return view('admin.revenue', ['revenueData' => $data]);
    } catch (\Exception $e) {
        \Illuminate\Support\Facades\Log::error('Revenue dashboard error: ' . $e->getMessage());
        return view('admin.revenue', ['revenueData' => []]);
    }
})->middleware(['auth']);

Route::fallback(function () {
    return view('welcome');
});
