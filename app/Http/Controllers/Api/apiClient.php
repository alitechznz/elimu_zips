<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
// use App\Models\Project;

class ProjectController extends Controller
{
    public function index(Request $request)
    {
        // $institution = $request->get('institution_code');

        // return Project::where('institution_code', $institution)->get();
    }

    public function store(Request $request)
    {
        // validation & save
    }
}
