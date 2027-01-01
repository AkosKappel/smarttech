<?php

namespace Tests\Feature\Support;

use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabaseState;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use RuntimeException;
use Tests\TestCase;

/**
 * Without RefreshDatabase: the reset drops the tables and reconnects, which ends the trait's transaction.
 */
class DemoResetTest extends TestCase
{
    private string $directory;

    protected function setUp(): void
    {
        parent::setUp();

        // the reset deletes sessions and uploads and turns maintenance mode on: keep it away from the real folders
        $this->directory = sys_get_temp_dir().'/demo-reset-'.Str::random(8);
        foreach (['storage/app', 'storage/framework/sessions', 'public/images'] as $folder) {
            File::ensureDirectoryExists("{$this->directory}/{$folder}");
        }
        $this->app->useStoragePath($this->directory.'/storage');
        $this->app->usePublicPath($this->directory.'/public');

        $this->artisan('migrate:fresh');
    }

    protected function tearDown(): void
    {
        File::deleteDirectory($this->directory);
        $this->artisan('migrate:fresh');
        RefreshDatabaseState::$migrated = false;

        parent::tearDown();
    }

    private function addView(string $path, string $at): void
    {
        DB::table('page_views')->insert(['path' => $path, 'device' => 'desktop', 'browser' => 'Firefox', 'visitor' => 'abc', 'created_at' => $at]);
    }

    private function failingReset(): void
    {
        $this->app->bind(DatabaseSeeder::class, fn () => throw new RuntimeException('Seeding failed'));
        try {
            $this->artisan('demo:reset', ['--force' => true])->run();
            $this->fail('The reset should have failed.');
        } catch (RuntimeException $e) {
            $this->assertSame('Seeding failed', $e->getMessage());
        }
        $this->app->offsetUnset(DatabaseSeeder::class);
    }

    public function test_visitor_statistics_survive_failed_resets()
    {
        $this->addView('/too-old', now()->subDays(91));
        $this->addView('/first', now()->subDays(3));
        $this->addView('/second', now()->subDays(2));

        $this->failingReset();
        $this->assertSame(0, DB::table('page_views')->count());

        // the shop runs on after the failure, and the next night fails too
        $this->addView('/third', now()->subDay());
        $this->failingReset();

        $this->artisan('demo:reset', ['--force' => true])->assertSuccessful();
        $this->assertSame(['/first', '/second', '/third'], DB::table('page_views')->orderBy('id')->pluck('path')->all());
        $this->assertSame([], File::files($this->directory.'/storage/app'));

        // new views get ids after the restored ones
        $this->addView('/fourth', now());
        $this->assertSame(4, DB::table('page_views')->count());
    }

    public function test_views_still_in_the_table_are_not_restored_twice()
    {
        $this->addView('/first', now()->subDays(2));
        $row = Arr::except((array) DB::table('page_views')->first(), 'id');
        File::put($this->directory.'/storage/app/page-views-backup.jsonl', json_encode($row)."\n");
        $this->addView('/second', now()->subDay());

        $this->artisan('demo:reset', ['--force' => true])->assertSuccessful();

        $this->assertSame(['/first', '/second'], DB::table('page_views')->orderBy('id')->pluck('path')->all());
    }
}
