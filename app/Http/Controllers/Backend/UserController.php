<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $users = User::when($request->filled('search'), function ($query) use ($request): void {
            $term = '%'.$request->string('search')->toString().'%';
            $query->where(fn ($builder) => $builder->where('name', 'like', $term)->orWhere('email', 'like', $term));
        })->latest()->paginate(12)->withQueryString();

        return view('backend.users.index', ['users' => $users, 'totalUsers' => User::count(), 'activeUsers' => User::where('status', 'active')->count()]);
    }

    public function recent(): View
    {
        return view('backend.users.recent', ['users' => User::latest()->take(10)->get()]);
    }

    public function create(Request $request): View
    {
        return view('backend.users.create', ['defaultRole' => \in_array($request->query('role'), ['super_admin', 'admin', 'staff', 'cashier', 'delivery', 'customer', 'user'], true) ? $request->query('role') : 'customer']);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validated($request);
        $validated['name'] = trim($validated['first_name'].' '.$validated['last_name']);
        unset($validated['first_name'], $validated['last_name']);
        if ($request->hasFile('profile_image')) {
            $validated['profile_image'] = $request->file('profile_image')->store('profiles', 'public');
        }
        DB::transaction(function () use ($validated): void {
            $user = User::create($validated);
            ActivityLog::record('user_created', 'Created user '.$user->name.' ('.$user->email.') with role '.$user->role.'.', $user);
        });

        return to_route('admin.users.index')->with('success', 'User created.');
    }

    public function edit(User $user): View
    {
        return view('backend.users.edit', compact('user'));
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $validated = $this->validated($request, $user);
        $validated['name'] = trim($validated['first_name'].' '.$validated['last_name']);
        unset($validated['first_name'], $validated['last_name']);
        if (blank($validated['password'])) {
            unset($validated['password']);
        }
        if ($request->hasFile('profile_image')) {
            $validated['profile_image'] = $request->file('profile_image')->store('profiles', 'public');
        }
        DB::transaction(function () use ($user, $validated): void {
            $lockedUser = User::query()->lockForUpdate()->findOrFail($user->getKey());
            $previousRole = $lockedUser->role;
            $lockedUser->update($validated);
            ActivityLog::record('user_updated', 'Updated user '.$lockedUser->name.' ('.$lockedUser->email.').', $lockedUser);
            if ($previousRole !== $lockedUser->role) {
                ActivityLog::record('user_role_changed', 'Changed role for '.$lockedUser->email.' from '.$previousRole.' to '.$lockedUser->role.'.', $lockedUser);
            }
        });

        return to_route('admin.users.index')->with('success', 'User updated.');
    }

    public function destroy(Request $request, User $user): JsonResponse|RedirectResponse
    {
        DB::transaction(function () use ($user): void {
            $lockedUser = User::query()->lockForUpdate()->findOrFail($user->getKey());
            abort_if($lockedUser->is(auth()->user()), 422, 'You cannot remove your own account.');
            ActivityLog::record('user_deleted', 'Deleted user '.$lockedUser->name.' ('.$lockedUser->email.').', $lockedUser);
            $lockedUser->delete();
        });

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json(['success' => true, 'message' => 'User deleted.']);
        }

        return back()->with('success', 'User deleted.');
    }

    private function validated(Request $request, ?User $user = null): array
    {
        return $request->validate([
            'first_name' => ['required', 'string', 'max:80'],
            'last_name' => ['required', 'string', 'max:80'],
            'gender' => ['nullable', Rule::in(['male', 'female', 'other'])],
            'phone' => ['nullable', 'string', 'max:30', Rule::unique('users', 'phone')->ignore($user?->getKey(), 'user_id')],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user?->getKey(), 'user_id')],
            'role' => ['required', Rule::in(['super_admin', 'admin', 'staff', 'cashier', 'delivery', 'customer', 'user'])],
            'status' => ['required', Rule::in(['active', 'inactive'])],
            'country' => ['nullable', 'string', 'max:100'],
            'city' => ['nullable', 'string', 'max:100'],
            'password' => [$user ? 'nullable' : 'required', 'string', 'min:8'],
            'profile_image' => ['nullable', 'image', 'max:4096'],
        ]);
    }
}
