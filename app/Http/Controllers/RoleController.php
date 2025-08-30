<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class RoleController extends Controller
{
    public function testRoles()
    {
        $roles = \App\Models\Role::get()->pluck('id')->toArray();

        $rolesId = [2,5,7];

        $user = \App\Models\User::first();

//    $user->roles()->detach($role->id);

//    $user->roles()->attach($roles);

        $user->roles()->sync($rolesId);

        dd($user->roles);
//    dd($role, $user);
//    return $roles;
    }
}
