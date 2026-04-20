<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;


class ProjectController extends Controller
{
    public function project()
    {
        return view('users.project');
    }
}
