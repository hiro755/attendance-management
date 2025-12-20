<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('request_applications', function (Blueprint $table) {
            $table->string('clock_in_after')->nullable()->after('status');
            $table->string('clock_out_after')->nullable()->after('clock_in_after');

            $table->string('break_start_1_after')->nullable()->after('clock_out_after');
            $table->string('break_end_1_after')->nullable()->after('break_start_1_after');

            $table->string('break_start_2_after')->nullable()->after('break_end_1_after');
            $table->string('break_end_2_after')->nullable()->after('break_start_2_after');

            $table->text('note_after')->nullable()->after('break_end_2_after');
        });
    }

    public function down()
    {
        Schema::table('request_applications', function (Blueprint $table) {
            $table->dropColumn([
                'clock_in_after',
                'clock_out_after',
                'break_start_1_after',
                'break_end_1_after',
                'break_start_2_after',
                'break_end_2_after',
                'note_after',
            ]);
        });
    }
};
