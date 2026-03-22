<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('question_bank_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->text('question_text');
            $table->json('metadata')->nullable(); // e.g. difficulty, tags cache, etc.
            $table->timestamps();
        });

        Schema::create('question_bank_options', function (Blueprint $table) {
            $table->id();
            $table->foreignId('question_bank_item_id')->constrained()->onDelete('cascade');
            $table->string('option_text');
            $table->boolean('is_correct')->default(false);
            $table->timestamps();
        });

        Schema::create('question_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->string('slug')->unique();
            $table->timestamps();
        });

        Schema::create('question_category_pivot', function (Blueprint $table) {
            $table->id();
            $table->foreignId('question_bank_item_id')->constrained()->onDelete('cascade');
            $table->foreignId('question_category_id')->constrained('question_categories')->onDelete('cascade');
            $table->timestamps();
        });

        Schema::create('question_tags', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->string('slug')->unique();
            $table->timestamps();
        });

        Schema::create('question_tag_pivot', function (Blueprint $table) {
            $table->id();
            $table->foreignId('question_bank_item_id')->constrained()->onDelete('cascade');
            $table->foreignId('question_tag_id')->constrained('question_tags')->onDelete('cascade');
            $table->timestamps();
        });

        Schema::create('question_bank_survey', function (Blueprint $table) {
            $table->id();
            $table->foreignId('survey_id')->constrained()->onDelete('cascade');
            $table->foreignId('question_bank_item_id')->constrained()->onDelete('cascade');
            $table->unsignedInteger('position')->nullable(); // optional ordering within a survey
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('question_bank_survey');
        Schema::dropIfExists('question_tag_pivot');
        Schema::dropIfExists('question_tags');
        Schema::dropIfExists('question_category_pivot');
        Schema::dropIfExists('question_categories');
        Schema::dropIfExists('question_bank_options');
        Schema::dropIfExists('question_bank_items');
    }
};

