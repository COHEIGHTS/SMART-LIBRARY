<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('borrows', function (Blueprint $table) {

            if (!Schema::hasColumn('borrows', 'penalty')) {

                $table->decimal('penalty', 10, 2)
                      ->default(0)
                      ->after('return_date');

            }

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('borrows', function (Blueprint $table) {

            if (Schema::hasColumn('borrows', 'penalty')) {

                $table->dropColumn('penalty');

            }

        });
    }
};