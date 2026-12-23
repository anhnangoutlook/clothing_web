<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ActivityLogController extends Controller
{
    public function index(Request $request): View
    {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'role' => ['nullable', Rule::in(['super_admin', 'admin', 'staff', 'cashier', 'delivery', 'customer', 'user'])],
        ]);
        $search = trim($validated['search'] ?? '');
        $logs = ActivityLog::with('user')
            ->when($search !== '', function ($query) use ($search): void {
                $term = '%'.$search.'%';
                $query->where(function ($builder) use ($term): void {
                    $builder->where('action', 'like', $term)
                        ->orWhere('description', 'like', $term)
                        ->orWhere('detail', 'like', $term)
                        ->orWhere('ip_address', 'like', $term)
                        ->orWhereHas('user', fn ($user) => $user->where('name', 'like', $term)->orWhere('email', 'like', $term));
                });
            })
            ->when(isset($validated['role']), fn ($query) => $query->where('role', $validated['role']))
            ->latest('created_at')
            ->latest('id')
            ->paginate(20)
            ->withQueryString();

        return view('backend.logs.index', compact('logs'));
    }
}
