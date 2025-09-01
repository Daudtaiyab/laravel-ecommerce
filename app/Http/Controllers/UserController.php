<?php
namespace App\Http\Controllers;

use App\Models\User;

class UserController extends Controller
{
    public function list()
    {
        $users = User::where('role', '!=', '1')->get();
        return view("admin.users.list", compact("users"));
    }
    public function create()
    {
        $users           = new User();
        $users->name     = "Aabid Khan";
        $users->email    = "aabidkhan@gmail.com";
        $users->password = "aabid@123";
        $users->save();
        return redirect()->route("users.list")->with('success', 'User Created Successfully');
    }
}