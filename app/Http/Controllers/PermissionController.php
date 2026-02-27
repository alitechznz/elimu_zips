<?php

namespace App\Http\Controllers;

use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Http\Request;

class PermissionController extends Controller
{
    public function index(Role $role)
    {
        return view('permissions', [
            'role' => $role,
            'groups' => Permission::distinct()->get("group"),
            'permissions' => Permission::all(),
        ]);
    }

    public function storePermission(Request $request, Role $role)
    {
        $role->syncPermissions($request->input('permissions'));

        return redirect()->route('roles')->with('success', 'Permission Synced');
    }
}
