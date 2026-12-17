<?php

namespace App\Http\Controllers;

use App\Models\AgentOwnedProductStock;
use App\Models\Order;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth('web')->user();

        abort_unless($user, 401);

        // Dashboard Agen.
        if (in_array($user->role, ['agen', 'agent'], true)) {
            return view('dashboard.agen');
        }

        // Dashboard Member dan Premium.
        if ($user->role === 'customer') {
            $orderCount = $user->orders()->count();

            $totalSpent = (float) $user->orders()
                ->where('payment_status', 'paid')
                ->sum('grand_total');

            $isPremium = $user->isPremium();
            $isAgen = $user->isAgen();

            $activeMembership = $user->activeMembership;
            $expiredAt = $activeMembership?->expired_at;

            $remainingDays = $expiredAt
                ? max(0, now()->startOfDay()->diffInDays(
                    $expiredAt->copy()->startOfDay(),
                    false
                ))
                : null;

            $statusLabel = $isPremium
                ? 'Premium Member'
                : 'Regular Member';

            $displayName = $user->full_name ?? $user->name;

            $photoUrl = $user->photo
                ? asset('storage/' . $user->photo)
                : null;

            return view('dashboard.member', compact(
                'user',
                'orderCount',
                'totalSpent',
                'isPremium',
                'isAgen',
                'activeMembership',
                'expiredAt',
                'remainingDays',
                'statusLabel',
                'displayName',
                'photoUrl'
            ));
        }

        abort(403, 'Anda tidak memiliki akses ke dashboard Member.');
    }

    /**
     * Menampilkan stok pribadi milik Agen yang sedang login.
     */
    public function agentStocks(Request $request)
    {
        $user = auth('web')->user();

        abort_unless($user, 401);

        abort_unless(
            in_array($user->role, ['agen', 'agent'], true),
            403,
            'Halaman ini hanya dapat diakses oleh Agen.'
        );

        $agent = $user->agent;

        abort_unless(
            $agent,
            403,
            'Data keagenan Anda belum tersedia. Silakan hubungi administrator.'
        );

        $search = trim((string) $request->query('search', ''));

        $stocks = AgentOwnedProductStock::query()
            ->with('product')
            ->where('agent_id', $agent->id)
            ->whereHas('product', function ($query) use ($search) {
                $query->where('status', true);

                if ($search !== '') {
                    $query->where(function ($q) use ($search) {
                        $q->where('name', 'like', '%' . $search . '%')
                            ->orWhere('sku', 'like', '%' . $search . '%');
                    });
                }
            })
            ->orderByDesc('updated_at')
            ->paginate(12)
            ->withQueryString();

        $totalBags = (int) AgentOwnedProductStock::query()
            ->where('agent_id', $agent->id)
            ->sum('stock_bags');

        $totalPieces = (int) AgentOwnedProductStock::query()
            ->where('agent_id', $agent->id)
            ->selectRaw('COALESCE(SUM(stock_bags * pcs_per_bag), 0) as total')
            ->value('total');

        $totalProducts = (int) AgentOwnedProductStock::query()
            ->where('agent_id', $agent->id)
            ->where('stock_bags', '>', 0)
            ->count();

        return view('agent.stocks.index', compact(
            'agent',
            'stocks',
            'search',
            'totalBags',
            'totalPieces',
            'totalProducts'
        ));
    }
}
