<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DeduplicateHistoriesAndAddUniqueIndex extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        $duplicateGroups = DB::table('histories')
            ->select('user_id', 'phone', 'date')
            ->groupBy('user_id', 'phone', 'date')
            ->havingRaw('COUNT(*) > 1')
            ->get();

        foreach ($duplicateGroups as $group) {
            $rows = DB::table('histories')
                ->where('user_id', $group->user_id)
                ->where('phone', $group->phone)
                ->where('date', $group->date)
                ->orderByRaw("CASE WHEN file_path IS NOT NULL AND file_path <> '' THEN 0 ELSE 1 END")
                ->orderBy('id')
                ->get(['id']);

            $keepId = $rows->first()->id;
            $deleteIds = $rows->slice(1)->pluck('id')->all();

            if (!empty($deleteIds)) {
                DB::table('histories')->whereIn('id', $deleteIds)->delete();
            }
        }

        Schema::table('histories', function (Blueprint $table) {
            $table->unique(['user_id', 'phone', 'date'], 'histories_user_phone_date_unique');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('histories', function (Blueprint $table) {
            $table->dropUnique('histories_user_phone_date_unique');
        });
    }
}
