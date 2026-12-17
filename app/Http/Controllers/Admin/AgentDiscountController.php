<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Agent;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AgentDiscountController extends Controller
{
    /**
     * Menampilkan daftar agen dan diskon masing-masing.
     */
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));

        $query = Agent::with('user');

        if ($search !== '') {
            $query->where(function ($builder) use ($search) {
                $builder
                    ->where('agent_code', 'like', "%{$search}%")
                    ->orWhere('store_name', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($userQuery) use ($search) {
                        $userQuery
                            ->where('name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%");
                    });
            });
        }

        $agents = $query
            ->orderBy('store_name')
            ->paginate(15)
            ->withQueryString();

        return view(
            'admin.agent-discounts.index',
            compact('agents', 'search')
        );
    }

    /**
     * Menyimpan persentase diskon agen.
     */
    public function update(
        Request $request,
        Agent $agent
    ): RedirectResponse {
        $validated = $request->validate([
            'discount_percentage' => [
                'required',
                'numeric',
                'min:0',
                'max:100',
            ],
        ], [
            'discount_percentage.required' =>
                'Persentase diskon wajib diisi.',
            'discount_percentage.numeric' =>
                'Diskon harus berupa angka.',
            'discount_percentage.min' =>
                'Diskon tidak boleh kurang dari 0%.',
            'discount_percentage.max' =>
                'Diskon tidak boleh lebih dari 100%.',
        ]);

        $agent->discount_percentage = round(
            (float) $validated['discount_percentage'],
            2
        );

        $agent->save();

        return redirect()
            ->route('admin.agent-discounts.index', $request->only('search'))
            ->with(
                'success',
                'Diskon agen ' .
                ($agent->store_name ?: $agent->agent_code) .
                ' berhasil diperbarui menjadi ' .
                number_format(
                    (float) $agent->discount_percentage,
                    2,
                    ',',
                    '.'
                ) .
                '%.'
            );
    }
}