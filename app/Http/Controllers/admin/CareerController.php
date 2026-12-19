<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\CareerApplication;
use App\Models\CareerJob;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class CareerController extends Controller
{
    public function index(Request $request)
    {
        $query = CareerJob::withCount('applications');

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('title', 'LIKE', "%{$search}%")
                    ->orWhere('department', 'LIKE', "%{$search}%")
                    ->orWhere('location', 'LIKE', "%{$search}%");
            });
        }

        $jobs = $query->orderBy('sort_order', 'asc')->orderBy('id', 'desc')->paginate(15);
        $totalApplications = CareerApplication::count();

        return view('admin.careers.index', compact('jobs', 'totalApplications'));
    }

    public function create()
    {
        return view('admin.careers.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:career_jobs,slug',
            'department' => 'nullable|string|max:255',
            'location' => 'nullable|string|max:255',
            'employment_type' => 'required|string|max:100',
            'experience_required' => 'nullable|string|max:255',
            'salary_range' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'requirements' => 'nullable|string',
            'status' => 'required|in:active,inactive',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        if (empty($validated['slug'])) {
            $validated['slug'] = Str::slug($validated['title']);
        } else {
            $validated['slug'] = Str::slug($validated['slug']);
        }
        $validated['sort_order'] = $validated['sort_order'] ?? 0;

        CareerJob::create($validated);

        Session::flash('msg', 'Job posting created successfully!');
        return redirect()->route('admin.careers.index');
    }

    public function edit(CareerJob $career)
    {
        return view('admin.careers.edit', ['job' => $career]);
    }

    public function update(Request $request, CareerJob $career)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:career_jobs,slug,' . $career->id,
            'department' => 'nullable|string|max:255',
            'location' => 'nullable|string|max:255',
            'employment_type' => 'required|string|max:100',
            'experience_required' => 'nullable|string|max:255',
            'salary_range' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'requirements' => 'nullable|string',
            'status' => 'required|in:active,inactive',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        $validated['slug'] = Str::slug($validated['slug']);
        $validated['sort_order'] = $validated['sort_order'] ?? 0;

        $career->update($validated);

        Session::flash('msg', 'Job posting updated successfully!');
        return redirect()->route('admin.careers.index');
    }

    public function destroy(CareerJob $career)
    {
        $career->delete();
        Session::flash('msg', 'Job posting deleted successfully!');
        return redirect()->route('admin.careers.index');
    }

    public function applications(Request $request)
    {
        $query = CareerApplication::with('job');

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('full_name', 'LIKE', "%{$search}%")
                    ->orWhere('email', 'LIKE', "%{$search}%")
                    ->orWhere('phone', 'LIKE', "%{$search}%")
                    ->orWhere('job_title', 'LIKE', "%{$search}%");
            });
        }

        if ($request->filled('job_id')) {
            $query->where('career_job_id', $request->input('job_id'));
        }

        $applications = $query->orderBy('id', 'desc')->paginate(15);
        $jobs = CareerJob::orderBy('title')->get();

        return view('admin.careers.applications', compact('applications', 'jobs'));
    }

    public function destroyApplication(CareerApplication $application)
    {
        if ($application->resume_path && Storage::disk('public')->exists($application->resume_path)) {
            Storage::disk('public')->delete($application->resume_path);
        }
        if ($application->additional_documents_path && Storage::disk('public')->exists($application->additional_documents_path)) {
            Storage::disk('public')->delete($application->additional_documents_path);
        }

        $application->delete();
        Session::flash('msg', 'Application deleted successfully!');
        return redirect()->route('admin.careers.applications');
    }
}
