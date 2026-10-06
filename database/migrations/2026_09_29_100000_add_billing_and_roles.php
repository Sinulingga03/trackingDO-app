<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('delivery_orders', function (Blueprint $t) {
            $t->date('tgl_ttd')->nullable()->after('pic');             // berkas PO & DO ditandatangani pihak ketiga
            $t->date('tgl_berkas_finance')->nullable()->after('tgl_ttd'); // berkas dikirim ke finance
            $t->string('no_invoice')->nullable()->after('tgl_berkas_finance');
            $t->date('tgl_invoice')->nullable()->after('no_invoice');
        });

        Schema::table('users', function (Blueprint $t) {
            // admin | logistik | finance | viewer (default paling terbatas)
            $t->string('role', 20)->default('viewer')->after('email');
        });
    }

    public function down(): void
    {
        Schema::table('delivery_orders', function (Blueprint $t) {
            $t->dropColumn(['tgl_ttd', 'tgl_berkas_finance', 'no_invoice', 'tgl_invoice']);
        });
        Schema::table('users', function (Blueprint $t) {
            $t->dropColumn('role');
        });
    }
};
