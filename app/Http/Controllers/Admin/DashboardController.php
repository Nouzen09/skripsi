<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\File;
use App\Models\Teacher;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {       
        $dataTotal = [
            'teachers' => Teacher::count(),
            'activeTeachers' => Teacher::query()->active()->count(),
            'inactiveTeachers' => Teacher::query()->inActive()->count(),
            'documents' => File::count(),
            'educationHistories' => Teacher::withCount('educationHistories')->get()->sum('education_histories_count'),
            'jobHistories' => Teacher::withCount('jobHistories')->get()->sum('job_histories_count'),
            'teachingHistories' => Teacher::withCount('teachingHistories')->get()->sum('teaching_histories_count'),
        ];

        $recentTeachers = Teacher::latest()->take(5)->get();

        $teachersBySubject = Teacher::select('subject')
            ->selectRaw('COUNT(*) as total')
            ->groupBy('subject')
            ->get();

       $teachersCompleteness = Teacher::withCount([
            'files',
            'educationHistories',
            'jobHistories',
            'teachingHistories',
        ])
        ->latest()
        ->paginate(5);
        return view('pages.admin.index', compact('dataTotal', 'recentTeachers', 'teachersBySubject', 'teachersCompleteness'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
