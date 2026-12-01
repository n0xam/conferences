<?php

namespace App\Http\Controllers;

use App\Http\Requests\ConferenceRequest;
use App\Models\Conference;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ConferenceController extends Controller
{
    public function index(): View
    {
        $conferences = Conference::query()->orderBy('date')->get();

        return view('conferences.index', compact('conferences'));
    }

    public function create(): View
    {
        return view('conferences.create');
    }

    public function store(ConferenceRequest $request): RedirectResponse
    {
        $conference = Conference::query()->create($request->validated());

        return redirect()
            ->route('conferences.show', $conference)
            ->with('success', __('app.conference_created'));
    }

    public function show(Conference $conference): View
    {
        return view('conferences.show', compact('conference'));
    }

    public function edit(Conference $conference): View
    {
        return view('conferences.edit', compact('conference'));
    }

    public function update(ConferenceRequest $request, Conference $conference): RedirectResponse
    {
        $conference->update($request->validated());

        return redirect()
            ->route('conferences.show', $conference)
            ->with('success', __('app.conference_updated'));
    }

    public function destroy(Conference $conference): RedirectResponse
    {
        $conference->delete();

        return redirect()
            ->route('conferences.index')
            ->with('success', __('app.conference_deleted'));
    }
}
