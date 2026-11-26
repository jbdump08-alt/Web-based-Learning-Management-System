<?php

namespace App\Http\Controllers;

use App\Models\AdminPasswordResetRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\View;
use App\Support\InputSanitizer;

class AdminUserController extends Controller
{
    private function ensureAdmin(): void
    {
        abort_unless(auth()->user()?->role === 'admin', 403);
    }

    public function index(Request $request)
    {
        $this->ensureAdmin();

        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'role' => ['nullable', 'in:student,instructor,admin'],
            'status' => ['nullable', 'in:active,inactive,pending,declined'],
        ]);

        $users = User::query()
            ->when($filters['search'] ?? null, function ($query, $search) {
                $query->where(function ($query) use ($search) {
                    $query->where('name', 'like', '%' . $search . '%')
                        ->orWhere('email', 'like', '%' . $search . '%');
                });
            })
            ->when($filters['role'] ?? null, fn ($query, $role) => $query->where('role', $role))
            ->when($filters['status'] ?? null, function ($query, $status) {
                if ($status === 'pending') {
                    return $query->where('is_approved', false)
                        ->where('role', 'student')
                        ->where('is_rejected', false);
                }

                if ($status === 'declined') {
                    return $query->where('role', 'student')
                        ->where('is_rejected', true);
                }

                return $query->where('is_approved', true)
                    ->where('is_active', $status === 'active');
            })
            ->orderBy('role')
            ->orderBy('name')
            ->get();

        return View::make('dashboard.admin-users.index', [
            'users' => $users,
            'filters' => $filters,
        ]);
    }

    public function create()
    {
        $this->ensureAdmin();

        return View::make('dashboard.admin-users.create');
    }

    public function store(Request $request)
    {
        $this->ensureAdmin();
        $request->merge(InputSanitizer::clean($request->all()));

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'role' => ['required', 'in:student,instructor,admin'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'role' => $data['role'],
            'password' => Hash::make($data['password']),
            'is_active' => true,
            'is_approved' => true,
            'is_rejected' => false,
        ]);

        return Redirect::route('admin.users.index')->with('success', 'User created successfully.');
    }

    public function edit(User $user)
    {
        $this->ensureAdmin();

        return View::make('dashboard.admin-users.edit', ['user' => $user]);
    }

    public function update(Request $request, User $user)
    {
        $this->ensureAdmin();
        $request->merge(InputSanitizer::clean($request->all()));

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email,' . $user->id],
            'role' => ['required', 'in:student,instructor,admin'],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ]);

        $roleChanged = $user->role !== $data['role'];
        $user->fill([
            'name' => $data['name'],
            'email' => $data['email'],
            'role' => $data['role'],
        ]);

        if ($roleChanged) {
            $user->is_approved = $data['role'] !== 'student';
            $user->is_rejected = false;
        }

        if (! empty($data['password'])) {
            $user->password = Hash::make($data['password']);
        }

        $user->save();

        return Redirect::route('admin.users.index')->with('success', 'User updated successfully.');
    }

    public function destroy(User $user)
    {
        $this->ensureAdmin();

        if ($user->id === auth()->id()) {
            return Redirect::route('admin.users.index')->with('error', 'You cannot delete yourself.');
        }

        $user->delete();

        return Redirect::route('admin.users.index')->with('success', 'User deleted successfully.');
    }

    public function destroySelected(Request $request)
    {
        $this->ensureAdmin();

        $data = $request->validate([
            'selected_users' => ['required', 'array', 'min:1'],
            'selected_users.*' => ['integer', 'exists:users,id'],
        ]);

        $deletedCount = User::whereIn('id', $data['selected_users'])
            ->where('id', '!=', auth()->id())
            ->delete();

        if ($deletedCount === 0) {
            return Redirect::route('admin.users.index')->with('error', 'Select at least one other user to delete.');
        }

        return Redirect::route('admin.users.index')->with('success', $deletedCount . ' user(s) deleted successfully.');
    }

    public function toggleStatus(Request $request, User $user)
    {
        $this->ensureAdmin();
        $returnToPendingApprovals = ($request->validate([
            'return_to' => ['nullable', 'in:pending-approvals'],
        ])['return_to'] ?? null) === 'pending-approvals';
        $redirect = fn () => $returnToPendingApprovals
            ? Redirect::to(route('dashboard.admin') . '#pending-approvals')
            : Redirect::route('admin.users.index');

        if ($user->id === auth()->id()) {
            return $redirect()->with('error', 'You cannot deactivate yourself.');
        }

        if ($user->role === 'student' && $user->is_rejected) {
            $user->update(['is_rejected' => false, 'is_approved' => false, 'is_active' => true]);

            return $redirect()->with('success', 'Student account returned to pending approval.');
        }

        if ($user->role === 'student' && ! $user->is_approved) {
            $user->update(['is_approved' => true, 'is_rejected' => false, 'is_active' => true]);

            return $redirect()->with('success', 'User account approved successfully.');
        }

        $user->update(['is_active' => ! $user->is_active]);

        return $redirect()->with('success', 'User account status updated successfully.');
    }

    public function decline(User $user)
    {
        $this->ensureAdmin();
        abort_unless($user->role === 'student' && ! $user->is_approved && ! $user->is_rejected, 404);

        $user->update([
            'is_approved' => false,
            'is_rejected' => true,
            'is_active' => false,
        ]);

        return Redirect::to(route('dashboard.admin') . '#pending-approvals')
            ->with('success', 'Student account declined.');
    }

    public function resetRequestedUserPassword(Request $request, AdminPasswordResetRequest $passwordResetRequest): RedirectResponse
    {
        $this->ensureAdmin();
        $passwordResetRequest->load('user');
        abort_unless($passwordResetRequest->user && in_array($passwordResetRequest->user->role, ['student', 'instructor'], true), 404);

        $data = $request->validate([
            'password' => [
                'required',
                'string',
                'min:8',
                'confirmed',
                'regex:/[a-z]/',
                'regex:/[A-Z]/',
                'regex:/[0-9]/',
                'regex:/[@$!%*#?&]/',
            ],
        ], [
            'password.regex' => 'Password must include an uppercase letter, a lowercase letter, a number, and a symbol.',
        ]);

        DB::transaction(function () use ($passwordResetRequest, $data): void {
            $passwordResetRequest->user->update([
                'password' => Hash::make($data['password']),
            ]);
            $passwordResetRequest->delete();
        });

        return Redirect::to(route('dashboard.admin') . '#password-reset-requests')
            ->with('success', 'Password updated for ' . $passwordResetRequest->user->email . '.');
    }
}
