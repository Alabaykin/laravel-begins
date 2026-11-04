<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class SubmissionController extends Controller
{
    public function index(): View
    {
        $disk = Storage::disk('local');
        $submissions = [];

        foreach ($disk->files('submissions') as $file) {
            $submissions[] = json_decode($disk->get($file), true, 512, JSON_THROW_ON_ERROR);
        }

        return view('submissions.index', compact('submissions'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'string', 'email', 'max:254'],
            'subject' => ['required', 'string', 'max:150'],
            'message' => ['required', 'string', 'min:10', 'max:5000'],
        ], [], [
            'name' => 'Имя',
            'email' => 'Электронная почта',
            'subject' => 'Тема',
            'message' => 'Сообщение',
        ]);

        $saved = Storage::disk('local')->put(
            'submissions/'.Str::uuid().'.json',
            json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR),
        );

        if (! $saved) {
            return to_route('home')->withInput($data)
                ->withErrors(['storage' => 'Не удалось сохранить заявку. Попробуйте ещё раз.']);
        }

        return to_route('submissions.index')->with('success', 'Заявка успешно сохранена.');
    }
}
