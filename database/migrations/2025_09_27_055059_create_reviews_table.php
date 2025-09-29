<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('reviews', function (Blueprint $table) {
            $table->id(); // primary key

            // reference to user who wrote review
            $table->foreignId('user_id')->constrained()->onDelete('cascade');

            // reference to product being reviewed
            $table->foreignId('product_id')->constrained()->onDelete('cascade');

            $table->tinyInteger('rating')->unsigned()->default(5); // 1-5 stars
            $table->string('title')->nullable();
            $table->text('body'); // review content

            $table->timestamps(); // created_at & updated_at
        });
    }

    public function down()
    {
        Schema::dropIfExists('reviews');
    }
};
