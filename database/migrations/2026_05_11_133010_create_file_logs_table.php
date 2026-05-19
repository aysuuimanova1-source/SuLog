<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateFileLogsTable extends Migration
{
    public function up()
    {
        Schema::create('file_logs', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('file_item_id')->nullable();
            $table->string('action');
            $table->string('description')->nullable();

            $table->timestamps();

            $table->foreign('file_item_id')
                ->references('id')
                ->on('file_items')
                ->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('file_logs');
    }
}