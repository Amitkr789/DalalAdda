<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use App\Models\AdsPost;
use Carbon\Carbon;

class ExpireAds extends Command
{
    protected $signature = 'ads:expire';

    protected $description =
        'Deactivate expired ads';

    public function handle()
    {
        /*
        =====================================
        EXPIRED SLOT IDS
        =====================================
        */

        $expiredAds = DB::table('ad_slots')

            ->where(
                'end_time',
                '<',
                now()
            )

            ->pluck('ad_id');

        /*
        =====================================
        UPDATE STATUS
        =====================================
        */

        AdsPost::whereIn(
            'id',
            $expiredAds
        )
        ->update([

            'status' => 'Blocked'

        ]);

        $this->info(
            'Expired ads deactivated successfully'
        );
    }
}