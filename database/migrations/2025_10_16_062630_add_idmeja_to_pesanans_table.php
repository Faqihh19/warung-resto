<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('pesanans', function (Blueprint $table) {
            $table->unsignedBigInteger('idmeja')->nullable()->after('idpelanggan');

            $table->foreign('idmeja')
                ->references('idmeja')
                ->on('mejas')
                ->nullOnDelete();
        });

    }

    public function down(): void
    {
        Schema::table('pesanans', function (Blueprint $table) {
            $table->dropForeign(['idmeja']);
            $table->dropColumn('idmeja');
        });
    }
};
