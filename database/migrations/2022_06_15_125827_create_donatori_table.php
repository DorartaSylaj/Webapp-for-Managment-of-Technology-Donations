<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
  
    public function up()
    {
        Schema::create('crudapp_donacioneteknologjike', function (Blueprint $table) {
            $table->id();
            $table->string('Projekti_umdpt')->nullable();
            $table->string('Donatori_umdpt')->nullable();
            $table->string('ShumaDonacionit_umdpt')->nullable();
            $table->timestamp('DataRegjistrimit')->useCurrent();
        });
    }


    public function down()
    {
        Schema::dropIfExists('crudapp_donacioneteknologjike');
    }
};