<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreApplicationRequest;
use App\Http\Requests\UpdateApplicationRequest;
use App\Models\Application;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class ApplicationController extends Controller
{
    /**
     * STEP 1 - INDEX: Display a list of the user's applications.
     *
     * What this does:
     * - Gets ONLY the logged-in user's applications (not other users')
     * - Excludes archived (soft-deleted) applications
     * - Paginates results (10 per page)
     * - Orders by most recent first
     */
    public function index(Request $request): View
    {
        // 1. Get the base query for the logged-in user
        $query = $request->user()->applications();

        // 2. Filter by status if it exists in the request
        $query->when($request->filled('status'), function ($q) use ($request) {
            return $q->where('status', $request->status);
        });

        // 3. Filter by priority if it exists in the request
        $query->when($request->filled('priority'), function ($q) use ($request) {
            return $q->where('priority', $request->priority);
        });

        // 4. Order and paginate
        // withQueryString() ensures that when clicking "Page 2", 
        // the filters (?status=...&priority=...) remain in the URL.
        $applications = $query->latest('applied_at')
            ->paginate(10)
            ->withQueryString();

        return view('applications.index', [
            'applications' => $applications,
        ]);
    }

    /**
     * STEP 2 - CREATE: Show the form to create a new application.
     *
     * This just returns the view with the empty form.
     * The form will POST to the store() method.
     */
    public function create(): View
    {
        return view('applications.create');
    }

    /**
     * STEP 3 - STORE: Save a new application to the database.
     *
     * What this does:
     * - StoreApplicationRequest validates the form BEFORE this method runs
     * - If validation fails, Laravel redirects back with errors automatically
     * - If validation passes, we create the application linked to the user
     * - Redirects to the applications list with a success message
     */
    public function store(StoreApplicationRequest $request): RedirectResponse
    {
        // $request->validated() = ONLY the fields that passed validation
        // This is safer than $request->all() because it ignores extra data
        $request->user()->applications()->create($request->validated());

        return redirect()
            ->route('applications.index')
            ->with('success', 'Candidature créée avec succès !');
    }

    /**
     * STEP 4 - SHOW: Display a single application's details.
     *
     * Laravel automatically finds the Application by its ID (Route Model Binding).
     * We also eager-load the interviews to avoid N+1 queries.
     */
    public function show(Application $application): View
    {
        // Enforce the ApplicationPolicy 'view' method
        Gate::authorize('view', $application);

        // Load interviews so we can display them on the detail page
        $application->load('interviews');

        return view('applications.show', [
            'application' => $application,
        ]);
    }

    /**
     * STEP 5 - EDIT: Show the form to edit an existing application.
     *
     * The form will be pre-filled with the application's current data.
     * The form will PUT/PATCH to the update() method.
     */
    public function edit(Application $application): View
    {
        Gate::authorize('update', $application);

        return view('applications.edit', [
            'application' => $application,
        ]);
    }

    /**
     * STEP 6 - UPDATE: Save changes to an existing application.
     *
     * UpdateApplicationRequest validates the form BEFORE this method runs.
     * We use $request->validated() to only update with clean, validated data.
     */
    public function update(UpdateApplicationRequest $request, Application $application): RedirectResponse
    {
        Gate::authorize('update', $application);

        $application->update($request->validated());

        return redirect()
            ->route('applications.show', $application)
            ->with('success', 'Candidature mise à jour avec succès !');
    }

    /**
     * STEP 7 - DESTROY: Soft-delete (archive) an application.
     *
     * Because our Application model uses SoftDeletes,
     * calling delete() does NOT permanently remove the row.
     * It sets the deleted_at column to the current timestamp.
     * The application can be restored later.
     */
    public function destroy(Application $application): RedirectResponse
    {
        Gate::authorize('delete', $application);

        $application->delete();

        return redirect()
            ->route('applications.index')
            ->with('success', 'Candidature archivée avec succès !');
    }

    // ──────────────────────────────────────────────
    // ARCHIVE MANAGEMENT (Soft Deletes)
    // ──────────────────────────────────────────────

    /**
     * ARCHIVED: Display all archived (soft-deleted) applications.
     *
     * onlyTrashed() = shows ONLY the soft-deleted applications
     * (the opposite of the normal index which hides them)
     */
    public function archived(Request $request): View
    {
        $applications = $request->user()
            ->applications()
            ->onlyTrashed()
            ->latest('deleted_at')
            ->paginate(10);

        return view('applications.archived', [
            'applications' => $applications,
        ]);
    }

    /**
     * RESTORE: Un-archive (restore) a soft-deleted application.
     *
     * withTrashed() = allows us to find soft-deleted applications
     * restore() = sets deleted_at back to NULL
     */
    public function restore(int $id, Request $request): RedirectResponse
    {
        // We can't use Route Model Binding here because Laravel
        // normally excludes soft-deleted models. So we find it manually.
        $application = $request->user()
            ->applications()
            ->onlyTrashed()
            ->findOrFail($id);

        $application->restore();

        return redirect()
            ->route('applications.archived')
            ->with('success', 'Candidature restaurée avec succès !');
    }
}
