<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateFileItemsTable extends Migration
{
    public function up()
    {
        Schema::create('file_items', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('folder_id')->nullable();

            $table->string('title');
            $table->string('original_name');
            $table->string('file_name');
            $table->string('file_path');
            $table->string('file_type')->nullable();

            $table->integer('file_size')->default(0);
            $table->string('tags')->nullable();

            $table->integer('version')->default(1);
            $table->string('access_type')->default('private');

            $table->string('share_token')->nullable();
            $table->boolean('is_shared')->default(false);

            $table->timestamps();

            $table->foreign('folder_id')
                ->references('id')
                ->on('folders')
                ->onDelete('set null');
        });
    }

    public function down()
    {
        Schema::dropIfExists('file_items');
    }
}