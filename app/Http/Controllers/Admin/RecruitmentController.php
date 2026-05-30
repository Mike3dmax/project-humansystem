<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\AjaxResponse;
use App\Http\Controllers\Controller;
use App\Models\JobOpening;
use App\Models\JobApplication;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RecruitmentController extends Controller
{
    use AjaxResponse;
    public function index()
    {
        $jobOpenings = JobOpening::all();
        $applications = DB::table('job_applications')
            ->join('job_openings', 'job_applications.job_opening_id', '=', 'job_openings.id')
            ->select('job_applications.*', 'job_openings.title as job_title')
            ->orderBy('job_applications.created_at', 'desc')
            ->get()
            ->all();

        $stats = JobOpening::countByStatus();
        $appStats = JobApplication::countByStatus();

        return view('admin.recruitment.index', compact('jobOpenings', 'applications', 'stats', 'appStats'));
    }

    public function create()
    {
        return view('admin.recruitment.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'department' => 'required|string|max:255',
            'description' => 'required|string',
            'requirements' => 'required|string',
            'location' => 'nullable|string|max:255',
            'vacancies' => 'required|integer|min:1',
            'closes_at' => 'nullable|date|after:today',
        ]);

        JobOpening::create([
            'title' => $request->title,
            'department' => $request->department,
            'description' => $request->description,
            'requirements' => $request->requirements,
            'location' => $request->location,
            'vacancies' => $request->vacancies,
            'status' => 'open',
            'posted_at' => now(),
            'closes_at' => $request->closes_at,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return $this->jsonOrRedirect($request, 'Job opening created successfully.', route('admin.recruitment.index'));
    }

    public function edit(int $id)
    {
        $job = JobOpening::find($id);
        if (!$job) abort(404);
        return view('admin.recruitment.edit', compact('job'));
    }

    public function update(Request $request, int $id)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'department' => 'required|string|max:255',
            'description' => 'required|string',
            'requirements' => 'required|string',
            'location' => 'nullable|string|max:255',
            'vacancies' => 'required|integer|min:1',
            'status' => 'required|in:open,closed,on_hold',
            'closes_at' => 'nullable|date',
        ]);

        JobOpening::update($id, [
            'title' => $request->title,
            'department' => $request->department,
            'description' => $request->description,
            'requirements' => $request->requirements,
            'location' => $request->location,
            'vacancies' => $request->vacancies,
            'status' => $request->status,
            'closes_at' => $request->closes_at,
            'updated_at' => now(),
        ]);

        return $this->jsonOrRedirect($request, 'Job opening updated successfully.', route('admin.recruitment.index'));
    }

    public function updateApplication(Request $request, int $id)
    {
        $request->validate([
            'status' => 'required|in:pending,reviewed,shortlisted,rejected,hired',
            'notes' => 'nullable|string|max:500',
        ]);

        JobApplication::update($id, [
            'status' => $request->status,
            'notes' => $request->notes,
            'updated_at' => now(),
        ]);

        return $this->jsonOrRedirect($request, 'Application status updated.');
    }
}
