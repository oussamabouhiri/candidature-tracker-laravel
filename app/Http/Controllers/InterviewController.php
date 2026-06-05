<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreInterviewRequest;
use App\Http\Requests\UpdateInterviewRequest;
use App\Models\Application;
use App\Models\Interview;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class InterviewController extends Controller
{
    /**
     * Enforce security: Ensure the application belongs to the logged-in user.
     * 
     * This helper method prevents a user from typing another user's application ID
     * in the URL to view or edit their interviews.
     */
    private function authorizeApplicationAccess(Application $application): void
    {
        abort_if($application->user_id !== request()->user()->id, 403, 'Accès refusé.');
    }

    /**
     * Display a listing of the resource.
     * 
     * NOTE: Since we are going to display interviews directly inside the 
     * Application details page (applications/show.blade.php), this index 
     * method is optional, but included for completeness.
     */
    public function index(Application $application): View
    {
        $this->authorizeApplicationAccess($application);

        // Get all interviews for this application, ordered by date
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
        $this->authorizeApplicationAccess($application);

        return view('interviews.create', [
            'application' => $application,
        ]);
    }

    /**
     * Store a newly created interview in storage.
     */
    public function store(StoreInterviewRequest $request, Application $application): RedirectResponse
    {
        $this->authorizeApplicationAccess($application);

        // Use the Eloquent relationship to automatically set the application_id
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
        $this->authorizeApplicationAccess($application);

        // Security check: make sure this interview actually belongs to this application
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
        $this->authorizeApplicationAccess($application);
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
        $this->authorizeApplicationAccess($application);
        abort_if($interview->application_id !== $application->id, 404);

        $interview->update($request->validated());

        return redirect()
            ->route('applications.show', $application)
            ->with('success', 'Entretien mis à jour avec succès !');
    }

    /**
     * Remove the specified interview from storage.
     * 
     * Interviews do NOT use SoftDeletes, so this permanently deletes the row.
     */
    public function destroy(Application $application, Interview $interview): RedirectResponse
    {
        $this->authorizeApplicationAccess($application);
        abort_if($interview->application_id !== $application->id, 404);

        $interview->delete();

        return redirect()
            ->route('applications.show', $application)
            ->with('success', 'Entretien supprimé avec succès !');
    }
}
