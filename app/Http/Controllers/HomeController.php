<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;


class HomeController extends Controller
{
    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\View\View
     */
    public function index()

    {
    //     $user = Auth::user();
    //     // crrer un role admin
    //    $role = Role::firstOrCreate(['name' => 'admin']);
    //    $permissions = Permission::pluck('id','id')->all();
    //    $role->syncPermissions($permissions);
    //    $user->assignRole($role);
        return view('home');

    }

}
