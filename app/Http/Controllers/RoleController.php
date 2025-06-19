<?php 

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\Permission;
use App\Models\PerananAkses;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RoleController extends Controller
{
    public function index()
    {
        $roles = Role::all();
        return view('peranan.index', compact('roles'));
    }

    public function create()
    {
        return view('peranan.form');
    }

    public function store(Request $request)
    {
        $request->validate([
            'peranan' => 'required|unique:peranans,peranan',
        ]);

        Role::create([
            'peranan' => $request->peranan,
        ]);

        return redirect()->route('role.index')->with('success', 'Peranan berjaya ditambah.');
    }

    public function edit($id)
    {
        $peranan = Role::findOrFail($id);
        return view('peranan.form', compact('peranan'));
    }

    public function update(Request $request, $id)
    {
        $peranan = Role::findOrFail($id);

        $request->validate([
            'peranan' => 'required|unique:roles,peranan,' . $peranan->id,
        ]);

        $peranan->update([
            'peranan' => $request->peranan,
        ]);

        return redirect()->route('role.index')->with('success', 'Peranan berjaya dikemaskini.');
    }

    public function destroy($id)
    {
        $peranan = Role::findOrFail($id);
        $peranan->delete();

        return redirect()->route('role.index')->with('success', 'Peranan berjaya dipadam.');
    }

    // public function editPermissions($id)
    // {
    //     $role = Role::with('permissions')->findOrFail($id);
    //     $permissions = Permission::all();

    //     $actions = ['tambah', 'kemaskini', 'lihat', 'hapus'];
    //     $grouped = [];

    //     // Since permission names are just modules
    //     foreach ($permissions as $permission) {
    //         $module = $permission->name; // e.g., 'user'
    //         // assign all actions with null initially or some default logic
    //         foreach ($actions as $action) {
    //             // Here you can check if the role has permission like module.action, or just the module.
    //             // Since you don't have module.action permission records, this is just an example:
    //             $grouped[$module][$action] = null; // or get from DB if you have
    //         }
    //     }

    //     return view('peranan.assign-permissions', compact('role', 'grouped', 'actions', 'permissions'));
    // }

    // public function updatePermissions(Request $request, $id)
    // {
    //     // Validate incoming permissions
    //     $request->validate([
    //         'permissions' => 'array',
    //         'permissions.*' => 'string|exists:permissions,name'
    //     ]);

    //     $roleId = $id;
    //     $permissionNames = $request->input('permissions', []);

    //     // Get IDs from names
    //     $permissionIds = Permission::whereIn('name', $permissionNames)->pluck('id')->toArray();

    //     // Start transaction to ensure consistency
    //     DB::beginTransaction();

    //     try {
    //         dd($permissionIds);
    //         // Remove old permissions
    //         PerananAkses::where('role_id', $id)->delete();

    //         // Add new permissions
    //         foreach ($permissionIds as $permissionId) {
    //             PerananAkses::create([
    //                 'role_id' => $id,
    //                 'permission_id' => $permissionId
    //             ]);
    //         }

    //         DB::commit();

    //         return redirect()->route('role.index')->with('success', 'Kebenaran berjaya dikemaskini.');

    //     } catch (\Exception $e) {
    //         DB::rollBack();
    //         return redirect()->back()->with('error', 'Ralat: ' . $e->getMessage());
    //     }
    // }

    public function editPermissions($id)
    {
        $role = Role::findOrFail($id);
        $permissions = Permission::all();
        $existingAccesses = PerananAkses::where('role_id', $id)->get();

        return view('peranan.assign-permissions', compact('role', 'permissions', 'existingAccesses'));
    }

    public function updatePermissions(Request $request, $id)
    {
        $role = Role::findOrFail($id);
        $inputs = $request->input('permissions', []); // Each item like "5|1"

        $akses = collect($inputs)->map(function ($item) use ($id) {
            [$permissionId, $actionId] = explode('|', $item);
            return [
                'role_id' => $id,
                'permission_id' => $permissionId,
                'action_id' => $actionId,
                // 'created_at' => now(),
                // 'updated_at' => now(),
            ];
        });

        DB::transaction(function () use ($id, $akses) {
            PerananAkses::where('role_id', $id)->delete();
            PerananAkses::insert($akses->toArray());
        });

        return redirect()->route('role.index')->with('success', 'Kebenaran berjaya dikemaskini.');
    }

}
