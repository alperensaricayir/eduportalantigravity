<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    /**
     * Display a listing of the users.
     */
    public function index(Request $request)
    {
        $query = User::query()->withTrashed();

        // Search
        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        // Filter by Role
        if ($role = $request->input('role')) {
            $query->where('role', $role);
        }

        // Filter by Status (active / trashed)
        if ($status = $request->input('status')) {
            if ($status === 'active') {
                $query->whereNull('deleted_at');
            } elseif ($status === 'trashed') {
                $query->whereNotNull('deleted_at');
            }
        }

        // Filter by Enrollment Status
        if ($enrolled = $request->input('enrolled')) {
            if ($enrolled === 'yes') {
                $query->has('enrollments');
            } elseif ($enrolled === 'no') {
                $query->doesntHave('enrollments');
            }
        }

        $users = $query->orderBy('created_at', 'desc')->paginate(15)->withQueryString();

        return view('admin.users.index', compact('users'));
    }

    /**
     * Show the form for creating a new user.
     */
    public function create()
    {
        return view('admin.users.create');
    }

    /**
     * Store a newly created user in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'role' => ['required', 'string', Rule::in(['admin', 'editor', 'user'])],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'role.in' => 'Geçersiz rol seçimi.',
            'email.unique' => 'Bu e-posta adresi zaten kullanılıyor.',
            'password.required' => 'Şifre alanı zorunludur.',
            'password.min' => 'Şifre en az 8 karakter olmalıdır.',
            'password.confirmed' => 'Şifre onayı eşleşmiyor.'
        ]);

        // Safety: Prevent non-admins from creating admin users
        if ($validated['role'] === 'admin' && !auth()->user()->isAdmin()) {
            return back()->with('error', 'Sadece yöneticiler yeni bir yönetici hesabı oluşturabilir.')->withInput();
        }

        DB::transaction(function () use ($validated) {
            User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'role' => $validated['role'],
                'password' => Hash::make($validated['password']),
            ]);
        }, 5);

        return redirect()->route('admin.users.index')->with('success', 'Yeni kullanıcı başarıyla oluşturuldu.');
    }

    /**
     * Show the form for editing the specified user.
     */
    public function edit($id)
    {
        $user = User::withTrashed()->withCount('enrollments')->findOrFail($id);

        return view('admin.users.edit', compact('user'));
    }

    /**
     * Update the specified user in storage.
     */
    public function update(Request $request, $id)
    {
        $user = User::withTrashed()->findOrFail($id);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'role' => ['required', 'string', Rule::in(['admin', 'editor', 'user'])],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ], [
            'role.in' => 'Geçersiz rol seçimi.',
            'email.unique' => 'Bu e-posta adresi zaten kullanılıyor.',
            'password.min' => 'Şifre en az 8 karakter olmalıdır.',
            'password.confirmed' => 'Şifre onayı eşleşmiyor.'
        ]);

        // Safety: Prevent demoting the last admin
        if ($user->role === 'admin' && $validated['role'] !== 'admin') {
            $adminCount = User::where('role', 'admin')->count();
            if ($adminCount <= 1) {
                return back()->with('error', 'Sistemde her zaman en az bir yönetici (admin) bulunmalıdır. Bu kullanıcının yetkisini düşüremezsiniz.');
            }
        }

        $user->name = $validated['name'];
        $user->email = $validated['email'];
        $user->role = $validated['role'];

        if (!empty($validated['password'])) {
            $user->password = Hash::make($validated['password']);
        }

        DB::transaction(function () use ($user) {
            $user->save();
        }, 5);

        return redirect()->route('admin.users.index')->with('success', 'Kullanıcı bilgileri başarıyla güncellendi.');
    }

    /**
     * Remove the specified user from storage.
     */
    public function destroy($id)
    {
        $user = User::findOrFail($id);

        // Safety: Prevent deleting self
        if (auth()->id() === $user->id) {
            return back()->with('error', 'Kendi hesabınızı silemezsiniz.');
        }

        // Safety: Prevent deleting the last admin
        if ($user->role === 'admin') {
            $adminCount = User::where('role', 'admin')->count();
            if ($adminCount <= 1) {
                return back()->with('error', 'Son kalan yönetici hesabını silemezsiniz.');
            }
        }

        DB::transaction(function () use ($user) {
            $user->delete(); // Soft delete
        }, 5);

        return back()->with('success', 'Kullanıcı başarıyla silindi (çöp kutusuna taşındı).');
    }

    /**
     * Restore the specified soft-deleted user.
     */
    public function restore($id)
    {
        $user = User::withTrashed()->findOrFail($id);

        DB::transaction(function () use ($user) {
            $user->restore();
        }, 5);

        return back()->with('success', 'Kullanıcı başarıyla geri getirildi.');
    }
}
