<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\PosCustomer;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Symfony\Component\HttpFoundation\StreamedResponse;

class CustomerController extends Controller
{
    /**
     * Display registered App customers and saved POS Counter customers with KPIs, filters & export.
     */
    public function index(Request $request)
    {
        if (auth()->user()?->role === 'Chef') {
            abort(403, 'Unauthorized. Chefs are not allowed to access Customer Management.');
        }

        $tab = $request->input('tab', 'app') === 'pos' ? 'pos' : 'app';
        $search = trim($request->input('search', ''));
        $filter = $request->input('filter', 'all'); // all, active, recurring, new
        $roleFilter = $request->input('role', '');

        $adminRoles = ['Super Admin', 'System Admin', 'HR', 'Chef', 'POS'];

        // Base query for App customers
        $customerBase = User::query();

        // Check if explicit 'Customer' role exists in the DB
        $hasCustomerRole = User::where('role', 'Customer')->exists();

        if (!empty($roleFilter) && $roleFilter !== 'all') {
            $customerBase->where('role', $roleFilter);
        } elseif ($hasCustomerRole) {
            $customerBase->where('role', 'Customer');
        } else {
            $nonStaffCount = User::where(function ($q) use ($adminRoles) {
                $q->whereNotIn('role', $adminRoles)
                  ->orWhereNull('role');
            })->count();

            if ($nonStaffCount > 0) {
                $customerBase->where(function ($q) use ($adminRoles) {
                    $q->whereNotIn('role', $adminRoles)
                      ->orWhereNull('role');
                });
            }
        }

        // KPI Metrics for App Customers
        $totalCustomers = (clone $customerBase)->count();
        $activeCustomers = (clone $customerBase)->has('orders')->count();
        $recurringCustomers = (clone $customerBase)->has('orders', '>=', 2)->count();

        $customerIds = (clone $customerBase)->pluck('id');
        $totalCustomerSpend = Order::whereIn('user_id', $customerIds)->sum('total_price');
        $avgSpendPerCustomer = $totalCustomers > 0 ? ($totalCustomerSpend / $totalCustomers) : 0;

        $stats = [
            'total_customers'        => $totalCustomers,
            'active_customers'       => $activeCustomers,
            'recurring_customers'    => $recurringCustomers,
            'total_customer_spend'   => $totalCustomerSpend,
            'avg_spend_per_customer' => $avgSpendPerCustomer,
        ];

        // KPI Metrics & Paginated Directory for POS Counter Customers
        $hasPosTable = Schema::hasTable('pos_customers');
        $posTotal = $hasPosTable ? PosCustomer::count() : 0;
        $posReturning = $hasPosTable ? PosCustomer::where('total_orders', '>=', 2)->count() : 0;
        $posRecent = $hasPosTable ? PosCustomer::where('last_visit_at', '>=', now()->subDays(30))->count() : 0;
        $posTotalSpend = $hasPosTable ? (float) PosCustomer::sum('total_spent') : 0.0;
        $posAvgSpend = $posTotal > 0 ? ($posTotalSpend / $posTotal) : 0.0;

        $posStats = [
            'total_customers'        => $posTotal,
            'active_customers'       => $posRecent,
            'recurring_customers'    => $posReturning,
            'total_customer_spend'   => $posTotalSpend,
            'avg_spend_per_customer' => $posAvgSpend,
        ];

        $customers = null;
        $posCustomers = null;

        if ($tab === 'pos' && $hasPosTable) {
            $posQuery = PosCustomer::query()
                ->with(['orders' => function ($q) {
                    $q->latest('id')->limit(10);
                }]);

            if (!empty($search)) {
                $digits = preg_replace('/\D+/', '', $search) ?? '';
                $posQuery->where(function ($q) use ($search, $digits) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('phone', 'like', "%{$search}%")
                      ->orWhere('notes', 'like', "%{$search}%");
                    if ($digits !== '' && $digits !== $search) {
                        $q->orWhere('phone', 'like', "%{$digits}%");
                    }
                });
            }

            if ($filter === 'recurring') {
                $posQuery->where('total_orders', '>=', 2);
            } elseif ($filter === 'new') {
                $posQuery->where('created_at', '>=', now()->subDays(30));
            } elseif ($filter === 'active') {
                $posQuery->where('last_visit_at', '>=', now()->subDays(30));
            }

            $posCustomers = $posQuery
                ->orderByDesc('last_visit_at')
                ->orderByDesc('id')
                ->paginate(15)
                ->withQueryString();
        } else {
            // App Customers listing query
            $query = (clone $customerBase)
                ->withCount('orders')
                ->withSum(['orders as total_spent' => function ($q) {
                    $q->whereIn('status', ['completed', 'delivered', 'processing', 'pending']);
                }], 'total_price')
                ->with(['orders' => function ($q) {
                    $q->latest()->limit(1);
                }]);

            if (!empty($search)) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%")
                      ->orWhere('phone', 'like', "%{$search}%")
                      ->orWhere('address', 'like', "%{$search}%")
                      ->orWhere('dinner_address', 'like', "%{$search}%");
                });
            }

            if ($filter === 'active') {
                $query->has('orders');
            } elseif ($filter === 'recurring') {
                $query->has('orders', '>=', 2);
            } elseif ($filter === 'new') {
                $query->where('created_at', '>=', now()->subDays(30));
            }

            $customers = $query->latest()->paginate(15)->withQueryString();
        }

        return view('customers.index', compact(
            'tab',
            'customers',
            'posCustomers',
            'stats',
            'posStats',
            'search',
            'filter',
            'roleFilter'
        ));
    }

    /**
     * Update a saved POS counter customer record.
     */
    public function updatePosCustomer(Request $request, PosCustomer $posCustomer)
    {
        if (auth()->user()?->role === 'Chef') {
            abort(403);
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'phone' => ['required', 'string', 'max:30'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $normalizedPhone = PosCustomer::normalizePhone($validated['phone']);
        if ($normalizedPhone === null || strlen(preg_replace('/\D+/', '', $normalizedPhone)) < 7) {
            return redirect()
                ->route('customers.index', ['tab' => 'pos'])
                ->with('warning', 'Please enter a valid phone number (at least 7 digits).');
        }

        $duplicate = PosCustomer::where('phone', $normalizedPhone)
            ->where('id', '!=', $posCustomer->id)
            ->exists();

        if ($duplicate) {
            return redirect()
                ->route('customers.index', ['tab' => 'pos'])
                ->with('warning', "Another POS customer already uses phone number {$normalizedPhone}.");
        }

        $posCustomer->update([
            'name' => trim($validated['name']),
            'phone' => $normalizedPhone,
            'notes' => trim((string) ($validated['notes'] ?? '')) ?: null,
        ]);

        return redirect()
            ->route('customers.index', ['tab' => 'pos'])
            ->with('success', "POS customer '{$posCustomer->name}' updated successfully.");
    }

    /**
     * Delete a saved POS counter customer record (historical POS orders remain intact).
     */
    public function destroyPosCustomer(PosCustomer $posCustomer)
    {
        if (auth()->user()?->role === 'Chef') {
            abort(403);
        }

        $name = $posCustomer->name;
        $posCustomer->delete();

        return redirect()
            ->route('customers.index', ['tab' => 'pos'])
            ->with('success', "POS customer '{$name}' removed successfully.");
    }

    /**
     * Export saved POS counter customers as UTF-8 CSV.
     */
    public function exportPosCustomers(Request $request): StreamedResponse
    {
        if (auth()->user()?->role === 'Chef') {
            abort(403);
        }

        $search = trim($request->input('search', ''));
        $filter = $request->input('filter', 'all');

        $query = PosCustomer::query();

        if ($search !== '') {
            $digits = preg_replace('/\D+/', '', $search) ?? '';
            $query->where(function ($q) use ($search, $digits) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%")
                  ->orWhere('notes', 'like', "%{$search}%");
                if ($digits !== '' && $digits !== $search) {
                    $q->orWhere('phone', 'like', "%{$digits}%");
                }
            });
        }

        if ($filter === 'recurring') {
            $query->where('total_orders', '>=', 2);
        } elseif ($filter === 'new') {
            $query->where('created_at', '>=', now()->subDays(30));
        } elseif ($filter === 'active') {
            $query->where('last_visit_at', '>=', now()->subDays(30));
        }

        $records = $query->orderByDesc('last_visit_at')->orderByDesc('id')->get();
        $filename = 'menu-pos-customers-' . now()->format('Y-m-d') . '.csv';

        return response()->streamDownload(function () use ($records) {
            $handle = fopen('php://output', 'w');
            // UTF-8 BOM for clean Excel opening
            fwrite($handle, "\xEF\xBB\xBF");
            fputcsv($handle, [
                'ID',
                'Customer Name',
                'Phone Number',
                'Total Visits',
                'Total Spent (Rs.)',
                'Last Visit',
                'Notes',
                'First Recorded',
            ]);

            foreach ($records as $customer) {
                fputcsv($handle, [
                    $customer->id,
                    $customer->name,
                    $customer->phone,
                    (int) $customer->total_orders,
                    number_format((float) $customer->total_spent, 2, '.', ''),
                    $customer->last_visit_at ? $customer->last_visit_at->format('Y-m-d H:i') : '',
                    $customer->notes ?? '',
                    $customer->created_at ? $customer->created_at->format('Y-m-d H:i') : '',
                ]);
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    /**
     * Remove the specified App customer account.
     */
    public function destroy(User $customer)
    {
        if (auth()->user()?->role === 'Chef') {
            abort(403);
        }

        if ($customer->id === auth()->id()) {
            return back()->with('warning', 'You cannot delete your own account.');
        }

        $name = $customer->name;
        $customer->delete();

        return redirect()->route('customers.index')->with('success', "Customer '{$name}' account removed successfully.");
    }
}
