<?php

use App\Models\Category;
use App\Models\Comment;
use App\Models\Post;
use App\Models\Submission;
use App\Models\Tag;
use Illuminate\Contracts\Console\Kernel as ConsoleKernel;
use Illuminate\Contracts\Http\Kernel as HttpKernel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\Response;

require __DIR__.'/../vendor/autoload.php';

foreach (['APP_ENV' => 'testing', 'DB_CONNECTION' => 'sqlite', 'DB_DATABASE' => ':memory:', 'SESSION_DRIVER' => 'array'] as $key => $value) {
    putenv($key.'='.$value);
    $_ENV[$key] = $value;
    $_SERVER[$key] = $value;
}

$app = require __DIR__.'/../bootstrap/app.php';
$app->make(ConsoleKernel::class)->bootstrap();

function expectSame(mixed $expected, mixed $actual, string $message = ''): void
{
    if ($expected !== $actual) {
        throw new RuntimeException($message.' Expected '.var_export($expected, true).', got '.var_export($actual, true));
    }
}

/** @param array<string, mixed> $data */
function requestApp(string $method, string $uri, array $data = [], bool $json = false): Response
{
    $server = ['HTTP_HOST' => 'localhost', 'HTTP_REFERER' => 'http://localhost/'];
    if ($json) {
        $server['HTTP_ACCEPT'] = 'application/json';
        $server['CONTENT_TYPE'] = 'application/json';
    }

    $request = Request::create($uri, $method, $json ? [] : $data, [], [], $server, $json ? json_encode($data, JSON_THROW_ON_ERROR) : null);
    $kernel = app(HttpKernel::class);
    $response = $kernel->handle($request);
    $kernel->terminate($request, $response);

    return $response;
}

/** @return array<string, mixed> */
function jsonBody(Response $response): array
{
    return json_decode($response->getContent(), true, 512, JSON_THROW_ON_ERROR);
}

/** @return array{title: string, content: string, is_published: bool} */
function postData(string $title = 'Тестовая публикация'): array
{
    return ['title' => $title, 'content' => 'Полный текст тестовой публикации.', 'is_published' => true];
}

/** @return array{name: string, email: string, subject: string, message: string} */
function submissionData(): array
{
    return ['name' => 'Иван', 'email' => 'ivan@example.com', 'subject' => 'Вопрос', 'message' => 'Текст заявки для проверки.'];
}

Artisan::call('migrate', ['--force' => true]);
$tests = [];

$tests['API CRUD, casts and validation'] = function (): void {
    $category = Category::create(['name' => 'Новости']);
    $tag = Tag::create(['name' => 'Laravel']);
    $response = requestApp('POST', '/api/posts', [
        ...postData(), 'category_id' => $category->id, 'tags' => [$tag->id],
    ], true);
    expectSame(201, $response->getStatusCode(), $response->getContent());
    $data = jsonBody($response)['data'];
    $id = $data['id'];
    expectSame(true, $data['is_published']);
    expectSame($category->id, $data['category']['id']);
    expectSame('Laravel', $data['tags'][0]['name']);

    expectSame(200, requestApp('GET', '/api/posts/'.$id)->getStatusCode());
    expectSame(422, requestApp('PATCH', '/api/posts/'.$id, ['title' => '', 'category_id' => 999999], true)->getStatusCode());
    expectSame(422, requestApp('PATCH', '/api/posts/'.$id, ['tags' => [999999]], true)->getStatusCode());
    expectSame('Тестовая публикация', Post::findOrFail($id)->title);

    $response = requestApp('PATCH', '/api/posts/'.$id, ['title' => 'Новый заголовок', 'tags' => []], true);
    expectSame(200, $response->getStatusCode());
    expectSame('Новый заголовок', jsonBody($response)['data']['title']);
    expectSame([], jsonBody($response)['data']['tags']);
    expectSame('Полный текст тестовой публикации.', Post::findOrFail($id)->content);
    expectSame(200, requestApp('DELETE', '/api/posts/'.$id, [], true)->getStatusCode());
    expectSame(null, Post::find($id));
    expectSame(true, Post::withTrashed()->findOrFail($id)->trashed());
    expectSame(404, requestApp('GET', '/api/posts/'.$id)->getStatusCode());
    expectSame(404, requestApp('GET', '/api/posts/999999')->getStatusCode());
};

$tests['API defaults, published/recent/category scopes and pagination'] = function (): void {
    $category = Category::create(['name' => 'Категория']);
    $other = Category::create(['name' => 'Другая']);
    $recent = Post::create([...postData('Свежий пост'), 'category_id' => $category->id]);
    $old = Post::create([...postData('Старый пост'), 'category_id' => $category->id]);
    $old->created_at = now()->subDays(9);
    $old->save();
    Post::create([...postData('Другая категория'), 'category_id' => $other->id]);
    Post::create([...postData('Черновик'), 'is_published' => false]);

    $response = requestApp('GET', '/api/posts?recent=1&category='.$category->id);
    expectSame(200, $response->getStatusCode(), $response->getContent());
    expectSame([$recent->id], array_column(jsonBody($response)['data'], 'id'));
    expectSame(3, jsonBody(requestApp('GET', '/api/posts'))['meta']['total']);
    expectSame(1, jsonBody(requestApp('GET', '/api/posts?status=draft'))['meta']['total']);

    $response = requestApp('POST', '/api/posts', ['title' => 'Без статуса', 'content' => 'Текст публикации без статуса.'], true);
    expectSame(201, $response->getStatusCode());
    expectSame(false, jsonBody($response)['data']['is_published']);
    expectSame(422, requestApp('GET', '/api/posts?category=invalid')->getStatusCode());

    for ($index = 0; $index < 11; $index++) {
        Post::create(postData('Пост '.$index));
    }
    $response = requestApp('GET', '/api/posts');
    expectSame(10, count(jsonBody($response)['data']));
    expectSame(14, jsonBody($response)['meta']['total']);
};

$tests['Web posts: create, show, edit, sync tags, delete and restore'] = function (): void {
    expectSame(200, requestApp('GET', '/posts/create')->getStatusCode());
    $response = requestApp('POST', '/posts', [
        ...postData(), 'is_published' => '1', 'new_category' => 'Объявления', 'new_tags' => 'PHP, Laravel, PHP',
    ]);
    expectSame(302, $response->getStatusCode(), $response->getContent());
    $post = Post::firstOrFail();
    expectSame(2, $post->tags()->count());
    expectSame('Объявления', $post->category->name);
    expectSame(1, $post->category->posts()->count());
    expectSame(1, $post->tags->first()->posts()->count());
    expectSame(200, requestApp('GET', '/posts/'.$post->id)->getStatusCode());
    expectSame(200, requestApp('GET', '/posts/'.$post->id.'/edit')->getStatusCode());

    $response = requestApp('PUT', '/posts/'.$post->id, [
        'title' => 'Изменённый пост', 'content' => 'Обновлённый текст публикации.', 'category_id' => '',
    ]);
    expectSame(302, $response->getStatusCode());
    expectSame(false, $post->fresh()->is_published);
    expectSame(null, $post->fresh()->category_id);
    expectSame(0, $post->fresh()->tags()->count());
    expectSame(302, requestApp('DELETE', '/posts/'.$post->id)->getStatusCode());
    expectSame(404, requestApp('GET', '/posts/'.$post->id)->getStatusCode());
    expectSame(200, requestApp('GET', '/posts?trash=1')->getStatusCode());
    expectSame(302, requestApp('POST', '/posts/'.$post->id.'/restore')->getStatusCode());
    expectSame(false, $post->fresh()->trashed());
};

$tests['Submissions CRUD, reviewed scope, errors and restore'] = function (): void {
    expectSame(200, requestApp('GET', '/')->getStatusCode());
    expectSame(200, requestApp('GET', '/submissions/create')->getStatusCode());
    expectSame(422, requestApp('POST', '/submissions', ['email' => 'invalid'], true)->getStatusCode());
    expectSame(0, Submission::count());
    expectSame(302, requestApp('POST', '/submissions', submissionData())->getStatusCode());
    $submission = Submission::firstOrFail();
    expectSame(false, $submission->is_reviewed);
    expectSame(200, requestApp('GET', '/submissions/'.$submission->id)->getStatusCode());
    expectSame(200, requestApp('GET', '/submissions/'.$submission->id.'/edit')->getStatusCode());
    expectSame(302, requestApp('PUT', '/submissions/'.$submission->id, [...submissionData(), 'is_reviewed' => '1'])->getStatusCode());
    expectSame(1, Submission::reviewed()->count());
    expectSame(0, Submission::reviewed(false)->count());
    expectSame(true, $submission->fresh()->is_reviewed);
    expectSame(200, requestApp('GET', '/submissions?reviewed=1')->getStatusCode());
    expectSame(302, requestApp('DELETE', '/submissions/'.$submission->id)->getStatusCode());
    expectSame(0, Submission::count());
    expectSame(1, Submission::onlyTrashed()->count());
    expectSame(200, requestApp('GET', '/submissions?trash=1')->getStatusCode());
    expectSame(302, requestApp('POST', '/submissions/'.$submission->id.'/restore')->getStatusCode());
    expectSame(1, Submission::count());

    expectSame(302, requestApp('POST', '/submissions', ['name' => 'Иван'])->getStatusCode());
    $response = requestApp('GET', '/');
    expectSame(true, str_contains($response->getContent(), 'role="alert"'));
};

$tests['Polymorphic comments on both model types and HTML escaping'] = function (): void {
    $post = Post::create(postData());
    $submission = Submission::create(submissionData());
    expectSame(302, requestApp('POST', '/posts/'.$post->id.'/comments', ['body' => '<script>alert(1)</script>'])->getStatusCode());
    expectSame(302, requestApp('POST', '/submissions/'.$submission->id.'/comments', ['body' => 'Ответ по заявке'])->getStatusCode());
    expectSame(2, Comment::count());
    expectSame(Post::class, $post->comments()->firstOrFail()->commentable::class);
    expectSame(Submission::class, $submission->comments()->firstOrFail()->commentable::class);
    $html = requestApp('GET', '/posts/'.$post->id)->getContent();
    expectSame(true, str_contains($html, '&lt;script&gt;'));
    expectSame(false, str_contains($html, '<script>alert(1)</script>'));
    expectSame(422, requestApp('POST', '/posts/'.$post->id.'/comments', ['body' => ''], true)->getStatusCode());
    expectSame(1, jsonBody(requestApp('GET', '/api/posts/'.$post->id))['data']['comments_count']);
    expectSame(1, count(jsonBody(requestApp('GET', '/api/posts/'.$post->id))['data']['comments']));
    $post->delete();
    expectSame(404, requestApp('POST', '/posts/'.$post->id.'/comments', ['body' => 'Нельзя'], true)->getStatusCode());
    $post->restore();
    expectSame(1, $post->comments()->count());
};

$tests['Seed data can be run twice'] = function (): void {
    Artisan::call('db:seed', ['--force' => true]);
    Artisan::call('db:seed', ['--force' => true]);
    expectSame(1, Post::count());
    expectSame(1, Category::count());
    expectSame(2, Tag::count());
    expectSame(1, Comment::count());
};

$tests['Legacy JSON import is repeatable and preserves source files'] = function (): void {
    $originalRoot = config('filesystems.disks.local.root');
    $directory = storage_path('framework/testing-'.bin2hex(random_bytes(6)));
    mkdir($directory.'/submissions', 0777, true);
    $filename = $directory.'/submissions/legacy.json';
    file_put_contents($filename, json_encode(submissionData(), JSON_THROW_ON_ERROR));
    config(['filesystems.disks.local.root' => $directory]);
    Storage::forgetDisk('local');

    try {
        expectSame(0, Artisan::call('submissions:import-json'));
        expectSame(1, Submission::count());
        Submission::firstOrFail()->delete();
        expectSame(0, Artisan::call('submissions:import-json'));
        expectSame(1, Submission::withTrashed()->count());
        expectSame(true, is_file($filename));
    } finally {
        config(['filesystems.disks.local.root' => $originalRoot]);
        Storage::forgetDisk('local');
        unlink($filename);
        rmdir($directory.'/submissions');
        rmdir($directory);
    }
};

$failures = 0;
foreach ($tests as $name => $test) {
    DB::beginTransaction();
    app('session')->driver()->flush();
    try {
        $test();
        echo 'PASS '.$name.PHP_EOL;
    } catch (Throwable $exception) {
        $failures++;
        echo 'FAIL '.$name.': '.$exception->getMessage().PHP_EOL;
    } finally {
        while (DB::transactionLevel() > 0) {
            DB::rollBack();
        }
    }
}

try {
    Artisan::call('migrate:rollback', ['--force' => true]);
    expectSame(false, Schema::hasTable('posts'));
    expectSame(false, Schema::hasTable('comments'));
    expectSame(false, Schema::hasTable('submissions'));
    expectSame(false, Schema::hasTable('post_tag'));
    expectSame(false, Schema::hasTable('tags'));
    expectSame(false, Schema::hasTable('categories'));
    Artisan::call('migrate', ['--force' => true]);
    expectSame(true, Schema::hasTable('posts'));
    echo 'PASS Migration rollback and reapply'.PHP_EOL;
} catch (Throwable $exception) {
    $failures++;
    echo 'FAIL Migrations: '.$exception->getMessage().PHP_EOL;
}

echo (count($tests) + 1).' scenarios, '.$failures.' failures'.PHP_EOL;
exit($failures === 0 ? 0 : 1);