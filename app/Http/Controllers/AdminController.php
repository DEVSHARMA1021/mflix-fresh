<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Wishlist;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdminController extends Controller
{
    public function index(Request $request): View
    {
        $users = User::query()
            ->select(['id', 'name', 'email', 'is_admin', 'created_at'])
            ->where('id', '!=', auth()->id())
            ->when($request->filled('search'), function ($query) use ($request): void {
                $search = $request->string('search')->trim()->toString();

                $query->where(function ($query) use ($search): void {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        return view('admin.dashboard', [
            'totalUsers' => User::query()->count(),
            'newUsersThisMonth' => User::query()
                ->where('created_at', '>=', now()->startOfMonth())
                ->count(),
            'adminUsers' => User::query()->where('is_admin', true)->count(),
            'savedMovies' => Wishlist::query()->where('media_type', 'movie')->count(),
            'savedSeries' => Wishlist::query()->where('media_type', 'tv')->count(),
            'users' => $users,
        ]);
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        abort_if($user->is(auth()->user()), 403);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
        ]);

        $user->update($validated);

        return back()->with('status', "Updated {$user->name}'s account.");
    }

    public function updateRole(Request $request, User $user): RedirectResponse
    {
        abort_if($user->is(auth()->user()), 403);

        $validated = $request->validate([
            'is_admin' => ['required', 'boolean'],
        ]);

        $isAdmin = (bool) $validated['is_admin'];

        if ($user->is_admin && ! $isAdmin && ! User::query()
            ->where('is_admin', true)
            ->whereKeyNot($user->id)
            ->exists()) {
            return back()->withErrors(['admin' => 'The last administrator cannot be demoted.']);
        }

        $user->is_admin = $isAdmin;
        $user->save();

        return back()->with('status', $isAdmin
            ? "{$user->name} is now an administrator."
            : "Administrator access was removed from {$user->name}.");
    }

    public function destroy(User $user): RedirectResponse
    {
        abort_if($user->is(auth()->user()), 403);

        if ($user->is_admin && ! User::query()
            ->where('is_admin', true)
            ->whereKeyNot($user->id)
            ->exists()) {
            return back()->withErrors(['admin' => 'The last administrator account cannot be deleted.']);
        }

        $userName = $user->name;
        $user->delete();

        return back()->with('status', "Removed {$userName}'s account and watchlist.");
    }
}
