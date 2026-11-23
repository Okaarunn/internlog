<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Support\Capabilities;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class AccountController extends Controller
{
    private const ASSIGNABLE_ROLES = [
        Admin::ROLE_ADMIN,
        Admin::ROLE_SUPERADMIN,
    ];

    public function index(Request $request)
    {
        $search = $request->input('search');

        $accounts = Admin::query()
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('username', 'like', "%{$search}%");
                });
            })
            ->orderByRaw("role = 'superadmin' desc")
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('admin.account', compact('accounts'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'username' => ['required', 'string', 'max:100', 'unique:admins,username'],
            'role' => ['required', Rule::in(self::ASSIGNABLE_ROLES)],
            'password' => ['required', 'confirmed', Password::min(8)],
        ]);

        Admin::create([
            'name' => $request->name,
            'username' => $request->username,
            'role' => $request->role,
            'password' => Hash::make($request->password),
        ]);

        noty()
            ->theme('sunset')
            ->closeWith(['click', 'button'])
            ->success('Akun admin berhasil dibuat.');

        return redirect()->back();
    }

    public function update(Request $request, $id)
    {
        $account = Admin::findOrFail($id);

        $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'username' => ['required', 'string', 'max:100', Rule::unique('admins', 'username')->ignore($account->id)],
            'role' => ['required', Rule::in(self::ASSIGNABLE_ROLES)],
            'password' => ['nullable', 'confirmed', Password::min(8)],
        ]);

        // Demoting the last superadmin would leave the system with nobody able
        // to manage accounts, so the change is refused.
        if ($account->isSuperadmin() && $request->role !== Admin::ROLE_SUPERADMIN && $this->isLastSuperadmin($account)) {
            noty()
                ->theme('sunset')
                ->closeWith(['click', 'button'])
                ->error('Role tidak bisa diubah: ini satu-satunya akun superadmin.');

            return redirect()->back();
        }

        $data = [
            'name' => $request->name,
            'username' => $request->username,
            'role' => $request->role,
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $account->update($data);

        noty()
            ->theme('sunset')
            ->closeWith(['click', 'button'])
            ->success('Akun ' . $account->name . ' berhasil diperbarui.');

        return redirect()->back();
    }

    public function destroy($id)
    {
        $account = Admin::findOrFail($id);

        if ($account->id === Auth::guard('admins')->id()) {
            noty()
                ->theme('sunset')
                ->closeWith(['click', 'button'])
                ->error('Anda tidak dapat menghapus akun sendiri.');

            return redirect()->back();
        }

        if ($account->isSuperadmin() && $this->isLastSuperadmin($account)) {
            noty()
                ->theme('sunset')
                ->closeWith(['click', 'button'])
                ->error('Akun tidak bisa dihapus: ini satu-satunya superadmin.');

            return redirect()->back();
        }

        $account->delete();

        noty()
            ->theme('sunset')
            ->closeWith(['click', 'button'])
            ->success('Akun admin berhasil dihapus.');

        return redirect()->back();
    }

    private function isLastSuperadmin(Admin $account): bool
    {
        return Admin::superadmins()->whereKeyNot($account->id)->doesntExist();
    }
}
