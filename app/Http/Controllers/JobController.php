<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Job;

class JobController extends Controller
{
    public function index()
    {
        $jobs = Job::where('is_active', true)->latest()->paginate(10);
        return view('jobs.index', compact('jobs'));
    }
}
