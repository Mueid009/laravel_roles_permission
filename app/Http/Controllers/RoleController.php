<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RoleController extends Controller
{
    public function index(){
        $roles = Role::orderBy('name','ASC')->paginate(10);
        return view('roles.list',['roles' => $roles ]);
    }
    public function Create(){

        $permissions = Permission::orderby('name','ASC')->get();
        return view('roles.create',['permissions' => $permissions]);
    }
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|unique:roles|min:3'
        ]);

        $role = Role::create(['name' => $request->name]);

        if ($request->has('permission')) {
            $role->syncPermissions($request->permission);
        }

        return redirect()->route('roles.index')
            ->with('success','Role created successfully');
    }

    public function edit($id)
    {
        $role = Role::findOrFail($id);
        $permissions = Permission::orderBy('name')->get();

        return view('roles.edit', compact('role','permissions'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|min:3|unique:roles,name,' . $id
        ]);

        $role = Role::findOrFail($id);
        $role->update(['name' => $request->name]);

        $role->syncPermissions($request->permission ?? []);

        return redirect()->route('roles.index')
            ->with('success','Role updated successfully');
    }

    public function destroy($id)
    {
        Role::findOrFail($id)->delete();

        return redirect()->route('roles.index')
            ->with('success','Role deleted successfully');
    }

}
