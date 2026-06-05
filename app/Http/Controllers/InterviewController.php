<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreInterviewRequest;
use App\Http\Requests\UpdateInterviewRequest;
use App\Models\Application;
use App\Models\Interview;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class InterviewController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Application $application): View
    {
        // Check if user owns the application using ApplicationPolicy
        Gate::authorize('view', $application);

        $interviews = $application->interviews()->orderBy('scheduled_at')->get();

        return view('interviews.index', [
            'application' => $application,
            'interviews' => $interviews,
        ]);
    }

    /**
     * Show the form for creating a new interview.
     */
    public function create(Application $application): View
    {
        // To create an interview, user must own the application
        Gate::authorize('view', $application);

        return view('interviews.create', [
            'application' => $application,
        ]);
    }

    /**
     * Store a newly created interview in storage.
     */
    public function store(StoreInterviewRequest $request, Application $application): RedirectResponse
    {
        Gate::authorize('view', $application);

        $application->interviews()->create($request->validated());

        return redirect()
            ->route('applications.show', $application)
            ->with('success', 'Entretien programmé avec succès !');
    }

    /**
     * Display the specified interview.
     */
    public function show(Application $application, Interview $interview): View
    {
        // Enforce the InterviewPolicy 'view' method
        Gate::authorize('view', $interview);
        abort_if($interview->application_id !== $application->id, 404);

        return view('interviews.show', [
            'application' => $application,
            'interview' => $interview,
        ]);
    }

    /**
     * Show the form for editing the specified interview.
     */
    public function edit(Application $application, Interview $interview): View
    {
        // Enforce the InterviewPolicy 'update' method
        Gate::authorize('update', $interview);
        abort_if($interview->application_id !== $application->id, 404);

        return view('interviews.edit', [
            'application' => $application,
            'interview' => $interview,
        ]);
    }

    /**
     * Update the specified interview in storage.
     */
    public function update(UpdateInterviewRequest $request, Application $application, Interview $interview): RedirectResponse
    {
        Gate::authorize('update', $interview);
        abort_if($interview->application_id !== $application->id, 404);

        $interview->update($request->validated());

        return redirect()
            ->route('applications.show', $application)
            ->with('success', 'Entretien mis à jour avec succès !');
    }

    /**
     * Remove the specified interview from storage.
     */
    public function destroy(Application $application, Interview $interview): RedirectResponse
    {
        // Enforce the InterviewPolicy 'delete' method
        Gate::authorize('delete', $interview);
        abort_if($interview->application_id !== $application->id, 404);

        $interview->delete();

        return redirect()
            ->route('applications.show', $application)
            ->with('success', 'Entretien supprimé avec succès !');
    }
}
