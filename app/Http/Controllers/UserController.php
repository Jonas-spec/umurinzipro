<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;


class UserController extends Controller
{
    /**
     * Display all users with pagination and available roles.
     */
    public function index()
    {
        $users = User::with('roles')->paginate(10);
        $roles = Role::all();
        return view('admin.users', compact('users', 'roles'));
    }

    /**
     * Optional: Alias to index()
     */
    public function users()
    {
        return $this->index();
    }

    /**
     * Create and store a new user.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name'          => 'required|string|max:255',
            'username'      => 'required|string|max:255|unique:users,username',
            'phone'         => 'required|string|max:20',
            'country_code'  => 'nullable|string|max:10',
            'email'         => 'required|email|unique:users,email',
            'password'      => 'required|string|min:6|confirmed',
            'roles'         => 'nullable|array',
            'roles.*'       => 'exists:roles,name',
        ]);

        $user = User::create([
            'name'         => $request->name,
            'username'     => $request->username,
            'phone'        => $request->phone,
            'country_code' => $request->country_code,
            'email'        => $request->email,
            'password'     => Hash::make($request->password),
        ]);

        if ($request->filled('roles')) {
            $user->syncRoles($request->roles); // assign multiple roles by name
        }

        return redirect()->route('admin.users.index')->with('success', 'User added successfully.');
    }

    /**
     * Update existing user.
     */
    public function update(Request $request, User $user)
    {
        $request->validate([
            'name'          => 'required',
            'username'      => 'required|unique:users,username,' . $user->id,
            'phone'         => 'required',
            'country_code'  => 'nullable',
            'email'         => 'required|email|unique:users,email,' . $user->id,
            'password'      => 'nullable|min:6',
            'roles'         => 'nullable|array',
            'roles.*'       => 'exists:roles,name',
        ]);

        $user->update([
            'name'         => $request->name,
            'username'     => $request->username,
            'phone'        => $request->phone,
            'country_code' => $request->country_code,
            'email'        => $request->email,
        ]);

        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
            $user->save();
        }

        if ($request->filled('roles')) {
            $user->syncRoles($request->roles); // update user roles
        }

        return redirect()->route('admin.users.index')->with('success', 'User updated successfully.');
    }

    /**
     * Delete a user.
     */
    public function destroy(User $user)
    {
        $user->delete();
        return redirect()->route('admin.users.index')->with('success', 'User deleted successfully.');
    }

    /**
     * Toggle active/inactive status.
     */
    public function toggleStatus(User $user)
    {
        $user->status = $user->status === 'active' ? 'inactive' : 'active';
        $user->save();

        return redirect()->back()->with('success', 'User status updated successfully.');
    }

    /**
     * Change user role by name (overwrites existing roles).
     */
    public function changeRole(Request $request, User $user)
    {
        $request->validate([
            'role' => 'required|string|exists:roles,name',
        ]);

        $user->syncRoles([$request->role]);

        return redirect()->route('admin.users.index')->with('success', 'User role updated successfully.');
    }

    /**
     * Assign multiple roles by ID (optional use of role IDs).
     */
    public function assignRolesById(Request $request, $userId)
    {
        $request->validate([
            'role_ids'   => 'required|array',
            'role_ids.*' => 'exists:roles,id',
        ]);

        $user = User::findOrFail($userId);
        $user->roles()->sync($request->role_ids);

        return back()->with('success', 'Roles assigned by ID successfully.');
    }

    /**
     * Paginated user fetcher.
     */
   

    public function user()
    {
        $users = User::paginate(10);
        $roles = Role::all(); // fetch roles

        return view('admin.users', compact('users', 'roles'));
    }
    
  

// ...
public function feedbackForm()
{
    $roles = Role::pluck('name')->toArray();
    return view('manager.feedback', compact('roles'));
}

}
