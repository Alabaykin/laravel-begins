<?php

namespace App\Console\Commands;

use App\Models\Submission;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

#[Signature('submissions:import-json')]
#[Description('Перенести JSON-заявки первого этапа в БД без повторного добавления')]
class ImportSubmissions extends Command
{
    public function handle(): int
    {
        $disk = Storage::disk('local');
        $files = array_filter($disk->files('submissions'), fn (string $file): bool => str_ends_with($file, '.json'));
        $imported = 0;

        DB::transaction(function () use ($disk, $files, &$imported): void {
            foreach ($files as $file) {
                if (Submission::withTrashed()->where('source_file', basename($file))->exists()) {
                    continue;
                }

                $data = json_decode($disk->get($file), true, 512, JSON_THROW_ON_ERROR);
                $validated = Validator::make(is_array($data) ? $data : [], [
                    'name' => ['required', 'string', 'max:100'],
                    'email' => ['required', 'string', 'email', 'max:254'],
                    'subject' => ['required', 'string', 'max:150'],
                    'message' => ['required', 'string', 'min:10', 'max:5000'],
                ])->validate();

                $submission = new Submission($validated);
                $submission->source_file = basename($file);
                $submission->save();
                $imported++;
            }
        });

        $this->info('Импортировано заявок: '.$imported.'. Исходные JSON-файлы сохранены.');

        return self::SUCCESS;
    }
}