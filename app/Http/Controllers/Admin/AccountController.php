<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\AccountRequest;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Hash;

class AccountController extends Controller
{
    public function index(): View
    {
        return view('admin.accounts.index', [
            'users' => User::query()
                ->whereIn('role', ['member', 'dokter', 'admin'])
                ->when(request('q'), fn ($query, $search) => $query->where(
                    fn ($users) => $users->where('name', 'like', "%{$search}%")->orWhere('email', 'like', "%{$search}%"),
                ))
                ->orderBy('role')->orderBy('name')->paginate(15)->withQueryString(),
        ]);
    }

    public function create(): View
    {
        return view('admin.accounts.form', ['account' => new User()]);
    }

    public function store(AccountRequest $request): RedirectResponse
    {
        $data = $request->safe()->only(['name', 'email', 'phone', 'role', 'specialization', 'nik', 'bpjs', 'birth_place', 'birth_date', 'address', 'gender']);
        $data['password'] = Hash::make($request->validated('password'));
        $data['active'] = $request->boolean('active', true);
        User::create($data);

        return redirect()->route('admin.accounts.index')->with('toast', 'Akun berhasil dibuat.');
    }

    public function edit(User $user): View
    {
        abort_if($user->role === 'super_admin', 404);

        return view('admin.accounts.form', ['account' => $user]);
    }

    public function update(AccountRequest $request, User $user): RedirectResponse
    {
        abort_if($user->role === 'super_admin', 404);
        abort_if($user->is(auth()->user()) && ! $request->boolean('active'), 422, 'Anda tidak dapat menonaktifkan akun sendiri.');
        $data = $request->safe()->only(['name', 'email', 'phone', 'role', 'specialization', 'nik', 'bpjs', 'birth_place', 'birth_date', 'address', 'gender']);
        $data['active'] = $request->boolean('active');
        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->validated('password'));
        }
        $user->update($data);

        return redirect()->route('admin.accounts.index')->with('toast', 'Akun berhasil diperbarui.');
    }

    public function destroy(User $user): RedirectResponse
    {
        abort_if($user->role === 'super_admin' || $user->is(auth()->user()), 403);
        $user->delete();

        return back()->with('toast', 'Akun berhasil dihapus.');
    }
}
