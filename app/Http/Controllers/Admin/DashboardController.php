<?php

namespace App\Http\Controllers\Admin;

use App\Models\Category;
use App\Models\User;
use App\Models\post;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{

    public function index()
    {
        $categories = Category::count();
        $posts = post::count();
        $users = User::where('role_as', '0')->count();
        $admins = User::where('role_as', '1')->count();

        return view('admin.dashboard',compact('categories','posts','users','admins'));
    }
}
