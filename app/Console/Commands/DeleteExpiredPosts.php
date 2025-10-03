<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Post;

class DeleteExpiredPosts extends Command
{
    protected $signature = 'posts:delete-expired';
    protected $description = 'Delete posts that have expired';

    public function handle()
    {
        $count = Post::where('expires_at', '<=', now())->delete();
        $this->info("Deleted {$count} expired posts.");
        return 0;
    }
}