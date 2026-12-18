<?php

namespace App\Http\Controllers\V3\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    protected $user;
    protected $role;

    public function __construct(User $user, Role $role)
    {
        $this->middleware('permission:user-list', ['only' => ['index']]);
        $this->middleware('permission:user-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:user-edit', ['only' => ['edit']]);
        $this->middleware('permission:user-update', ['only' => ['update']]);
        $this->middleware('permission:user-delete', ['only' => ['destroy']]);

        $this->user = $user;
        $this->role = $role;
    }

    /**
     * Menampilkan daftar user dengan roles (Eager Loading)
     */
    public function index(Request $request)
    {
        $query = $this->user->with('roles')->orderBy('created_at', 'desc');

        // Pencarian berdasarkan nama, username, atau email
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('username', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        // Filter berdasarkan Role (Spatie Permission)
        if ($request->filled('role')) {
            $query->role($request->role);
        }

        $data['users'] = $query->paginate(10)->withQueryString();
        $data['roles'] = $this->role->pluck('name', 'name')->all();

        return view('backend.v3.admin.users.index', $data)->with('i', ($request->input('page', 1) - 1) * 10);
    }

    /**
     * Menampilkan form tambah user
     */
    public function create()
    {
        $data['roles'] = $this->role->pluck('name', 'name')->all();
        return view('backend.v3.admin.users.create', $data);
    }

    /**
     * Menyimpan user baru ke database
     */
    public function store(Request $request)
    {
        $this->validate($request, [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6|same:confirm-password',
            'roles' => 'required|array'
        ], [
            'name.required' => 'Nama User wajib diisi.',
            'email.required' => 'Email User wajib diisi.',
            'email.unique' => 'Email sudah terdaftar.',
            'password.required' => 'Password wajib diisi.',
            'password.same' => 'Konfirmasi Password harus sama.',
            'roles.required' => 'Role User wajib dipilih.',
        ]);

        DB::beginTransaction();
        try {
            $input = $request->only(['name', 'email']);
            $input['generate'] = Str::uuid()->toString();
            $input['username'] = strtolower(Str::of($request->name)->explode(' ')->get(0)) . mt_rand(11111, 99999);
            $input['password'] = Hash::make($request->password);

            $user = $this->user->create($input);
            $user->assignRole($request->input('roles'));

            DB::commit();
            return redirect()->route('admin.users.index')
                ->with('success', 'User Berhasil Dibuat');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->withInput()
                ->with('error', 'Terjadi kesalahan saat membuat user.');
        }
    }

    /**
     * Menampilkan form edit user berdasarkan UUID generate
     */
    public function edit($generate)
    {
        $user = $this->user->where('generate', $generate)->first();
        if (empty($user)) {
            return redirect()->route('admin.users')->with('error', 'User Tidak Ditemukan');
        }

        $roles = $this->role->pluck('name', 'name')->all();
        $userRole = $user->roles->pluck('name', 'name')->all();

        return view('backend.v3.admin.users.edit', compact('user', 'roles', 'userRole'));
    }

    /**
     * Memperbarui data user
     */
    public function update(Request $request, $generate)
    {
        $user = $this->user->where('generate', $generate)->first();
        if (empty($user)) {
            return redirect()->route('admin.users.index')->with('error', 'User Tidak Ditemukan');
        }

        $this->validate($request, [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'password' => 'nullable|min:6|same:confirm-password',
            'roles' => 'required|array'
        ], [
            'name.required' => 'Nama User Wajib diisi',
            'email.required' => 'Email User Wajib diisi',
            'email.unique' => 'Email sudah digunakan oleh user lain',
            'password.same' => 'Password User Harus Sama',
            'roles.required' => 'Roles User Wajib diisi',
        ]);

        DB::beginTransaction();
        try {
            $input = $request->only(['name', 'email']);
            if (!empty($request->password)) {
                $input['password'] = Hash::make($request->password);
            }

            $user->update($input);
            $user->syncRoles($request->input('roles'));

            DB::commit();
            return redirect()->route('admin.users.index')
                ->with('success', 'User Berhasil Diupdate');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->withInput()
                ->with('error', 'Terjadi kesalahan saat mengupdate user.');
        }
    }

    /**
     * Menghapus user berdasarkan UUID generate
     */
    public function destroy($generate)
    {
        $user = $this->user->where('generate', $generate)->first();
        if (empty($user)) {
            return redirect()->route('admin.users.index')->with('error', 'User Tidak Ditemukan');
        }

        $user->delete();
        return redirect()->route('admin.users.index')
            ->with('success', 'User Berhasil Dihapus');
    }
}
