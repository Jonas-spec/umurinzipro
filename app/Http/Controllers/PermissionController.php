<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User;
use App\Models\Team;
use App\Models\Technician;
use App\Models\Activity;
use App\Events\ActivityCreated;

class PermissionController extends Controller {

    // =========================
    // Display roles, permissions, and users
    // =========================
    public function index() {
        // Broadcast activity
        $activity = Activity::create([
            'message' => 'Accessed roles and permissions page.',
            'icon' => 'fas fa-user-shield',
        ]);
        broadcast(new ActivityCreated($activity))->toOthers();

        return view('admin.roles_permissions', [
            'roles' => Role::with('permissions')->get()->map(fn($r) => [
                'id'=> $r->id, 'name'=> $r->name,
                'permissions'=> $r->permissions->pluck('name'),
            ]),
            'permissions' => Permission::pluck('name'),
            'users' => User::select('id','name')->get(),
            'team' => Team::select('id','full_name')->get(),
            'technicians' => Technician::select('id','name')->get(),
        ]);
    }

    // =========================
    // Create a new role
    // =========================
    public function storeRole(Request $req) {
        $role = Role::create(['name'=> $req->name, 'guard_name'=>'web']);

        // Broadcast activity
        $activity = Activity::create([
            'message' => 'New role created: ' . $role->name,
            'icon' => 'fas fa-plus-circle',
        ]);
        broadcast(new ActivityCreated($activity))->toOthers();

        return response()->json(['ok']);
    }

    // =========================
    // Update role permissions
    // =========================
    public function updatePermissions(Request $req) {
        $r = Role::findOrFail($req->role_id);
        $r->syncPermissions($req->permissions);

        // Broadcast activity
        $activity = Activity::create([
            'message' => 'Updated permissions for role: ' . $r->name,
            'icon' => 'fas fa-key',
        ]);
        broadcast(new ActivityCreated($activity))->toOthers();

        return response()->json(['ok']);
    }

    // =========================
    // Assign role to users
    // =========================
    public function assignRole(Request $req) {
        $role = Role::findOrFail($req->role_id);
        foreach ($req->user_ids as $uid) {
            $u = User::find($uid);
            if ($u) {
                $u->assignRole($role);

                // Broadcast activity per user
                $activity = Activity::create([
                    'message' => 'Assigned role "' . $role->name . '" to user: ' . $u->name,
                    'icon' => 'fas fa-user-plus',
                ]);
                broadcast(new ActivityCreated($activity))->toOthers();
            }
        }

        return response()->json(['ok']);
    }
}
