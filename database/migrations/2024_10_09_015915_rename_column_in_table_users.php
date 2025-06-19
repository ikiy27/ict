<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            Schema::table('users', function (Blueprint $table) {
                // Create a new column
                $table->unsignedBigInteger('role_id')->nullable()->after('password'); // Adjust type as necessary
    
                // Copy data from the old column to the new column
                // DB::table('users')->update(['role_id' => DB::raw('role')]);
    
                // Drop the old column
                $table->dropColumn('role');
            });
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            // Create the old column back
            $table->string('role')->after('password'); // Adjust type as necessary

            // Drop the new column
            $table->dropColumn('role_id');
        });
    }
};
