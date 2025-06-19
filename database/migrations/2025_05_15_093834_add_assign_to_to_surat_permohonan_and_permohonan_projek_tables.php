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
        Schema::table('surat_permohonan', function (Blueprint $table) {
            $table->text('assign_to')->nullable()->after('attachment');
        });
    
        Schema::table('permohonan_projeks', function (Blueprint $table) {
            $table->text('assign_to')->nullable()->after('attachment');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('to_surat_permohonan_and_permohonan_projek_tables', function (Blueprint $table) {
            //
        });
    }
};
