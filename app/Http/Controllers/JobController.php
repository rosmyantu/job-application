<?php

namespace App\Http\Controllers;

use App\Models\Job;
use Illuminate\Http\Request;

class JobController extends Controller
{

    public function index()
    {
        $jobs = Job::paginate(10);

        return response()->json([
            'status' => true,
            'data' => $jobs
        ]);
    }
    public function show($id)
    {
       $job = Job::find($id);

        if (!$job) {
            return response()->json([
                'status' => false,
                'message' => 'Job not found'
            ], 404);
        }

        return response()->json([
            'status' => true,
            'data' => $job
        ]);
    }
      public function add_job(Request $request)
    {
        $request->validate([
            'job_title' => 'required',
            'description_val' => 'required',
            'salary_val' => 'required',
            'experience_val' => 'required'
        ]);
    
        $job = Job::create($request->all());
         return response()->json([
            'status' => true,
            'message' => 'Job created successfully',
            'data' => $job
        ], 201);
    }
    
public function update(Request $request, $id)
    {
        $job = Job::find($id);

        if (!$job) {
            return response()->json([
                'status' => false,
                'message' => 'Job not found'
            ], 404);
        }

        $job->update($request->all());

        return response()->json([
            'status' => true,
            'message' => 'Job updated successfully',
            'data' => $job
        ]);
    }

    public function destroy($id)
    {
        $job = Job::find($id);

        if (!$job) {
            return response()->json([
                'status' => false,
                'message' => 'Job not found'
            ], 404);
        }

        $job->delete();

        return response()->json([
            'status' => true,
            'message' => 'Job deleted successfully'
        ]);
    }
    public function aggregate()
{
    $data = [
        'total_jobs' => Job::count(),
        'total_salary' => Job::sum('salary_val'),
        'average_salary' => Job::avg('salary_val'),
        'min_salary' => Job::min('salary_val'),
        'max_salary' => Job::max('salary_val'),
    ];

    return response()->json([
        'status' => true,
        'data' => $data
    ]);
}
}