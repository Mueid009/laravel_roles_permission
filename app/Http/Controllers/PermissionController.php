<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Redirect;
use Spatie\Permission\Models\Permission;

class PermissionController extends Controller
{
    public function index(){

        // $permissions = Permission::all();
        $permissions = Permission::orderBy('created_at', 'DESC')-> paginate(10);
        return view('permissions.list', ['permissions' => $permissions]);

    }

    public function create(){
        return view('permissions.create');
    }



    public function store(Request $request){
        $validator = Validator::make($request->all(),[
            'name' => 'required|unique:permissions|min:3'
        ]);

        if ($validator->passes()) {
            Permission::create(['name' => $request->name]);

            return redirect()->route('permissions.list')->with('success','Permission added Successfully');
        } else {
            return redirect()->route('permissions.create')->withInput()->withErrors($validator);
        }
    }



    public function edit($id){
        $permissions = Permission::findOrFail($id);

        return view('permissions.edit',['permissions' => $permissions]);
    }
    public function update($id , Request $request){
        $permissions = Permission::findOrFail($id);
        $validator = Validator::make($request->all(),[
            'name' => 'required|min:3|unique:permissions,name,'.$id 
        ]);

        if($validator -> passes()){
            $permissions->name = $request->name;
            $permissions->save();

            return redirect()->route('permissions.list')->with('success','Updated Successfully');
        } else {
            return redirect()->route('permissions.edit',$id)->withInput()->withErrors($validator);
        }
    }
    public function destroy($id)
    {
        $permission = Permission::find($id);

        if ($permission == null) {
            return redirect()
                ->route('permissions.list')
                ->with('error', 'Permission Not Found');
        }

        $permission->delete();

        return redirect()
            ->route('permissions.list')
            ->with('success', 'Permission deleted Successfully');
    }
}
