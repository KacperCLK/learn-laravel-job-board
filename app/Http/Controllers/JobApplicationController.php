<?php

namespace App\Http\Controllers;

use App\Models\Job;
use Illuminate\Http\Request;

class JobApplicationController extends Controller
{
    public function index()
    {
        //
    }

    public function create(Job $job)
    {
        $this->authorize('apply', $job); // Działanie zdefiniowane w pliku JobPolicy - Ogólnie jak juz aplikowałeś, to znów nie możesz

        return view("job_application.create", ['job' => $job]);
    }

    public function store(Job $job, Request $request)
    {
        $this->authorize('apply', $job); // Działanie zdefiniowane w pliku JobPolicy - Ogólnie jak juz aplikowałeś, to znów nie możesz
        
        $validatedData = $request->validate([
            'expected_salary' => 'required|min:1|max:1000000',
            'cv' => 'required|file|mimes:pdf|max:2048'
        ]);

        $file = $request->file('cv');
        $path = $file->store('cvs', 'private');

        // Pamiętaj! w JobApplication dodaj protected $fillable = ['expected_salary', 'user_id', 'job_id', 'cv_path'];
        $job->jobApplications()->create([
            'user_id' => $request->user()->id,
            'expected_salary'=> $validatedData['expected_salary'],
            'cv_path' => $path,
        ]);
        

        return redirect()->route('jobs.show', $job)
            ->with('success', 'Job application submitted.');
    }

    public function show($id)
    {
        //
    }

    public function edit($id)
    {
        //
    }

    public function update(Request $request, $id)
    {
        //
    }

    public function destroy($id)
    {
        //
    }
}
