<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\School;
use Illuminate\Http\Request;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Support\Facades\Hash;

class UserManagementController extends Controller
{
    //
    public function school_list () {
        $schools = School::all();
        return view('admin.school_list',['schools'=>$schools]);
    }

    public function school_create () {
        return view('admin.school_create');
    }

    public function school_store (Request $request) {
        $request->validate([
           'name' =>'required',
           'slug' =>'required',
        ]);
        $template = School::create([
           'name' => $request->name,
           'slug' => $request->slug
        ]);
        return redirect()->route('school.list')->with('success', 'New School created successfully!');
    }

    public function school_edit($id)
    {
        $school = School::findOrFail($id);
        return view('admin.school_edit', compact('school'));
    }

    public function school_update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required',
            'slug' => 'required',
        ]);

        $school = School::findOrFail($id);
        $school->update([
            'name' => $request->name,
            'slug' => $request->slug,
        ]);

        return redirect()->route('school.list')->with('success', 'School updated successfully!');
    }

    public function school_delete($id)
    {
        $school = School::findOrFail($id);
        $school->delete();

        return redirect()->route('school.list')->with('success', 'School deleted successfully!');
    }

    public function checkSlug(Request $request)
    {
        $slug = $request->get('slug');
        $exclude = $request->get('exclude');

        if (!$slug) {
            return response()->json(['available' => false, 'message' => 'Slug is required']);
        }

        $query = School::where('slug', $slug);

        // Exclude current school when editing
        if ($exclude) {
            $query->where('id', '!=', $exclude);
        }

        $exists = $query->exists();

        return response()->json([
            'available' => !$exists,
            'message' => $exists ? 'Slug already exists' : 'Slug is available'
        ]);
    }






    public function user_list () {
        $users = User::with(['school'])->paginate(10);
        return view('admin.users.user_list',['users'=>$users]);
    }

    public function user_create()
    {
        return view('admin.users.user_create', [
            'schools' => School::all(),
            // 'roles' => Role::all(),
            // 'permissions' => Permission::all(),

        ]);
    }

    public function user_store(Request $request)
    {
        // dd( $request->all() );
        $request->validate([
            'school'     => 'required',
            'name'       => 'required|string|max:255',
            'email'      => 'required|email|unique:users,email',
            'password'   => 'required|min:6|confirmed',
            'role'       => 'nullable|exists:roles,name',
            'permissions'=> 'nullable|array',
        ]);
        // dd($request->school);
        $user = User::create([
            'school_id'   => $request->school,
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
        ]);

        // $user->assignRole($request->role);

        // if ($request->permissions) {
        //     $user->givePermissionTo($request->permissions);
        // }

        return redirect()->route('admin.user.list')->with('success', 'User created successfully!');
    }


    public function user_edit(User $user)
    {
        $schools = School::all();
        $roles = Role::all();
        $permissions = Permission::all();

        return view('admin.users.user_edit', compact('user', 'schools', 'roles', 'permissions'));
    }
    public function user_update(Request $request, User $user)
    {
        $request->validate([
            'school'     =>'required',
            'name'       =>'required|string|max:255',
            'email'      =>'required|email|unique:users,email,'.$user->id,
            'password'   =>'nullable|min:6|confirmed',
            'role'       =>'nullable|exists:roles,name',
            'permissions'=> 'nullable|array',
        ])  ;
        $user->update([
           'school_id'   => $request->school,
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => $request->password ? Hash::make($request->password) : $user->password,
        ]);
        $user->syncRoles([$request->role]);
        if ($request->permissions) {
            $user->syncPermissions($request->permissions);
        }
        return redirect()->route('admin.user.list')->with('success', 'User updated successfully!');
    }

    public function user_destroy(User $user)
    {
        $user->delete();
        return redirect()->route('admin.user.list')->with('success', 'User deleted successfully!');
    }




}
