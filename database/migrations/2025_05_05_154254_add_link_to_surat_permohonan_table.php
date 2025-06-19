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
            $table->string('attachment')->nullable()->after('tarikh_permohonan'); // Add 'link' column after 'pemohon'
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('surat_permohonan', function (Blueprint $table) {
            $table->dropColumn('attachment'); // Remove 'attachment' column
        });
    }
};
