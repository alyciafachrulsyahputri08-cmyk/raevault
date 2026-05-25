<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddAddressFieldsToUsersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('users', function (Blueprint $row) {
            $row->string('phone')->nullable();
            $row->string('province_id')->nullable();
            $row->string('city_id')->nullable();
            $row->string('district_id')->nullable();
            $row->string('village_id')->nullable();
            $row->text('address_detail')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('users', function (Blueprint $row) {
            $row->dropColumn(['phone', 'province_id', 'city_id', 'district_id', 'village_id', 'address_detail']);
        });
    }
}
