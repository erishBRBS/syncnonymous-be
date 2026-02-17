<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('waiting_queues', function (Blueprint $table) {
            $table->id();
            $table->foreignId('guest_id')->constrained('guests')->cascadeOnDelete();
            $table->timestamp('enqueued_at')->useCurrent();

            $table->unique('guest_id');
            $table->index('enqueued_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('waiting_queues');
    }
};
