<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Submission;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function storeForPost(Request $request, Post $post): RedirectResponse
    {
        $post->comments()->create($request->validate([
            'body' => ['required', 'string', 'max:1000'],
        ]));

        return to_route('posts.show', $post)->with('success', 'Комментарий добавлен.');
    }

    public function storeForSubmission(Request $request, Submission $submission): RedirectResponse
    {
        $submission->comments()->create($request->validate([
            'body' => ['required', 'string', 'max:1000'],
        ]));

        return to_route('submissions.show', $submission)->with('success', 'Комментарий добавлен.');
    }
}