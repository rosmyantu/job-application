<?php

namespace App\Http\Controllers;

use App\Models\Candidate;
use Illuminate\Http\Request;

class CandidateController extends Controller
{
    // GET ALL
    public function index()
    {
        $candidates = Candidate::paginate(10);

        return response()->json([
            'status' => true,
            'data' => $candidates
        ]);
    }

    // GET SINGLE
    public function show($id)
    {
        $candidate = Candidate::find($id);

        if (!$candidate) {
            return response()->json([
                'status' => false,
                'message' => 'Candidate not found'
            ], 404);
        }

        return response()->json([
            'status' => true,
            'data' => $candidate
        ]);
    }

    // CREATE
    public function add_candidate(Request $request)
    {
        $request->validate([
            'job_id' => 'required',
            'name_val' => 'required',
            'phone_number' => 'required',
            'email_id' => 'required|email',
        ]);

        $candidate = Candidate::create($request->all());

        return response()->json([
            'status' => true,
            'message' => 'Candidate created successfully',
            'data' => $candidate
        ], 201);
    }

    // UPDATE (STATUS WILL CHANGE HERE)
    public function update(Request $request, $id)
    {
        $candidate = Candidate::find($id);

        if (!$candidate) {
            return response()->json([
                'status' => false,
                'message' => 'Candidate not found'
            ], 404);
        }

        $candidate->update($request->all());

        return response()->json([
            'status' => true,
            'message' => 'Candidate updated successfully',
            'data' => $candidate
        ]);
    }

    // DELETE
    public function destroy($id)
    {
        $candidate = Candidate::find($id);

        if (!$candidate) {
            return response()->json([
                'status' => false,
                'message' => 'Candidate not found'
            ], 404);
        }

        $candidate->delete();

        return response()->json([
            'status' => true,
            'message' => 'Candidate deleted successfully'
        ]);
    }

    // FETCH WITH JOB
    public function fetch_candidate_job()
    {
        $data = Candidate::with('job')->get();

        return response()->json([
            'status' => true,
            'data' => $data
        ]);
    }
}