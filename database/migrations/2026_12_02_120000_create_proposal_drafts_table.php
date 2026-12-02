<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('proposal_drafts', function (Blueprint $table) {
            $table->id();
            $table->string('client');
            $table->string('offer');
            $table->decimal('price', 12, 2)->default(0);
            $table->boolean('sent')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('proposal_drafts');
    }
};
