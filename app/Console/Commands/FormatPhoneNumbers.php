<?php

namespace App\Console\Commands;

use App\Models\Member;
use Illuminate\Console\Command;
use Illuminate\Support\Str;

class FormatPhoneNumbers extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'members:format-phones';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Format phone numbers to ensure they start with 0';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $this->info('Starting phone number formatting...');

        // Get all members
        $members = Member::all();
        $count = 0;

        foreach ($members as $member) {
            // Skip if phone is null or empty
            if (empty($member->phone)) {
                continue;
            }

            // Check if phone doesn't start with 0
            if (!Str::startsWith($member->phone, '0')) {
                $oldPhone = $member->phone;
                $member->phone = '0' . $member->phone;
                $member->save();

                $this->line("Updated member #{$member->id}: {$oldPhone} -> {$member->phone}");
                $count++;
            }
        }

        $this->info("Completed! {$count} phone numbers were updated.");

        return 0;
    }
}
