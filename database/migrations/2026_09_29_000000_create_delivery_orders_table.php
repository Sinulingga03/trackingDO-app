<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('delivery_orders', function (Blueprint $t) {
            $t->id();
            $t->string('tip', 10)->nullable()->index();      // TIP NMS/SLM (SIM, SSM, SLM, ...)
            $t->date('tgl_po')->nullable();
            $t->string('ship')->nullable()->index();
            $t->string('company')->nullable();
            $t->string('pr_no')->nullable();
            $t->string('po_no')->nullable()->index();
            $t->unsignedInteger('no_urut')->nullable();
            $t->text('item_name')->nullable();
            $t->decimal('qty', 12, 2)->nullable();
            $t->string('unit', 20)->nullable();
            $t->date('tgl_in')->nullable();
            $t->string('no_do')->nullable()->index();
            $t->string('status', 20)->nullable()->index();  // DELIVERED, COMPLETE, IN PROGRESS, dll
            $t->date('tgl_kirim')->nullable();
            $t->string('pic', 10)->nullable()->index();
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('delivery_orders');
    }
};
