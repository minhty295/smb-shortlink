<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $users = User::with(['role', 'permissions'])
            ->withCount('shortLinks')
            ->when($request->filled('search'), function ($q) use ($request) {
                $search = $request->search;
                $q->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->when($request->filled('role'), function ($q) use ($request) {
                $q->where('role_id', $request->role);
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $roles = Role::all();

        return view('admin.users.index', compact('users', 'roles'));
    }

    public function edit(User $user)
    {
        $roles = Role::all();
        $allPermissions = Permission::all();
        $userPermissions = $user->permissions->pluck('id')->toArray();

        return view('admin.users.edit', compact('user', 'roles', 'allPermissions', 'userPermissions'));
    }

    public function updatePermissions(Request $request, User $user)
    {
        if ($user->isAdmin()) {
            return back()->with('error', 'Admin đã có tất cả quyền, không cần cấp thêm.');
        }

        $permissionIds = $request->input('permissions', []);

        $syncData = [];
        foreach ($permissionIds as $id) {
            $syncData[$id] = [
                'granted_at' => now(),
                'granted_by' => auth()->id(),
            ];
        }

        $user->permissions()->sync($syncData);

        return back()->with('success', 'Đã cập nhật quyền cho người dùng.');
    }

    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name'  => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
        ], [
            'name.required'  => 'Vui lòng nhập tên.',
            'email.required' => 'Vui lòng nhập email.',
            'email.email'    => 'Email không hợp lệ.',
            'email.unique'   => 'Email đã được sử dụng.',
        ]);

        $user->update([
            'name'  => $validated['name'],
            'email' => $validated['email'],
        ]);

        return redirect()->route('admin.users.index')
            ->with('success', 'Đã cập nhật người dùng thành công.');
    }

    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Không thể xóa tài khoản của chính mình.');
        }

        $user->delete();

        return redirect()->route('admin.users.index')
            ->with('success', 'Đã xóa người dùng thành công.');
    }
}
