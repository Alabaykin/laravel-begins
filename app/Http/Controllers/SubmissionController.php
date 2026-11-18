<?php

namespace App\Http\Controllers;

use App\Http\Requests\SubmissionRequest;
use App\Models\Submission;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SubmissionController extends Controller
{
    public function index(Request $request): View
    {
        $request->validate([
            'reviewed' => ['nullable', 'in:0,1'],
            'trash' => ['nullable', 'boolean'],
        ]);

        $query = Submission::withCount('comments')->latest('id');

        if ($request->filled('reviewed')) {
            $query->reviewed($request->boolean('reviewed'));
        }
        if ($request->boolean('trash')) {
            $query->onlyTrashed();
        }

        return view('submissions.index', [
            'submissions' => $query->paginate(10)->withQueryString(),
        ]);
    }

    public function create(): View
    {
        return view('submissions.create');
    }

    public function store(SubmissionRequest $request): RedirectResponse
    {
        $submission = Submission::create($request->safe()->except('is_reviewed'));

        return to_route('submissions.show', $submission)->with('success', 'Заявка сохранена в базе данных.');
    }

    public function show(Submission $submission): View
    {
        return view('submissions.show', ['submission' => $submission->load('comments')]);
    }

    public function edit(Submission $submission): View
    {
        return view('submissions.edit', compact('submission'));
    }

    public function update(SubmissionRequest $request, Submission $submission): RedirectResponse
    {
        $submission->update([
            ...$request->validated(),
            'is_reviewed' => $request->boolean('is_reviewed'),
        ]);

        return to_route('submissions.show', $submission)->with('success', 'Заявка обновлена.');
    }

    public function destroy(Submission $submission): RedirectResponse
    {
        $submission->delete();

        return to_route('submissions.index')->with('success', 'Заявка перемещена в корзину.');
    }

    public function restore(int $submission): RedirectResponse
    {
        Submission::onlyTrashed()->findOrFail($submission)->restore();

        return to_route('submissions.index')->with('success', 'Заявка восстановлена.');
    }
}