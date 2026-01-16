<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::table('orders', function (Blueprint $table) {
        // Menambahkan kolom baru
        $table->string('customer_name')->after('user_id');
        $table->string('phone_number')->after('customer_name');
        $table->string('payment_proof')->nullable()->after('status'); 
    });
}

public function down()
{
    Schema::table('orders', function (Blueprint $table) {
        // Menghapus kolom jika migration di-rollback
        $table->dropColumn(['customer_name', 'phone_number', 'payment_proof']);
    });
}
};
