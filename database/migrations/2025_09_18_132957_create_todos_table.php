<?php

use App\TodoStatus;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

use function Laravel\Prompts\table;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('todos', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->string('title');
            $table->string('assignee')->nullable();
            $table->date("due_date");
            $table->unsignedBigInteger('time_tracked')->default(0);
            $table->enum('status', ['pending', 'open', 'in_progress', 'completed'])->default(TodoStatus::PENDING->value);
            $table->enum('priority', ['low', 'medium', 'high']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('todos');
    }
};
