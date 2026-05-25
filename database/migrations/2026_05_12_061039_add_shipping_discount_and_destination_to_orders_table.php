<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddShippingDiscountAndDestinationToOrdersTable extends Migration
{
    public function up()
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->integer('shipping_cost')->default(0)->after('total_price');
            $table->integer('discount_amount')->default(0)->after('shipping_cost');
            $table->decimal('distance_km', 8, 2)->nullable()->after('discount_amount');
            $table->decimal('destination_lat', 10, 7)->nullable()->after('address');
            $table->decimal('destination_lng', 10, 7)->nullable()->after('destination_lat');
        });
    }

    public function down()
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['shipping_cost', 'discount_amount', 'distance_km', 'destination_lat', 'destination_lng']);
        });
    }
}
