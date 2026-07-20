<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBlogsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('blogs', function (Blueprint $table) {
            $table->id();
            $table->string('title')->unique();
            $table->string('slug')->unique();
            $table->string('media_type');
            $table->boolean('popular')->default(0);
            $table->boolean('status')->default(1); 
            $table->string('content')->nullable();
            $table->foreignId('category_id')->constrained()->onDelete('cascade');
            $table->string('meta_title');
            $table->string('meta_keyword');
            $table->string('meta_description');      
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('blogs');
    }
}
