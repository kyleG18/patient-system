<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class LogMembersJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $members;

    /**
     * Create a new job instance.
     */
    public function __construct($members)
    {
        $this->members = $members;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        Log::info('Group Members: ' . implode(', ', $this->members));
    }
}
