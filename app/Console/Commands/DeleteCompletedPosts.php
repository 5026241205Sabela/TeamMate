<?php

namespace App\Console\Commands;

use App\Models\Post;
use Illuminate\Console\Command;

class DeleteCompletedPosts extends Command
{
    protected $signature = 'posts:delete-completed';

    protected $description = 'Delete completed posts after their scheduled deletion time';

    public function handle(): int
    {
        $deleted = 0;

        Post::query()
            ->where('post_status', 'completed')
            ->whereNotNull('deletion_schedule')
            ->where('deletion_schedule', '<=', now())
            ->chunkById(50, function ($posts) use (&$deleted): void {
                foreach ($posts as $post) {
                    $post->deleteWithRelations();
                    $deleted++;
                }
            }, 'post_id');

        $this->info("{$deleted} completed post(s) deleted.");

        return self::SUCCESS;
    }
}
