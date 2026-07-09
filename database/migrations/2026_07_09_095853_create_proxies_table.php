<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('proxies', function (Blueprint $table) {
            $table->id();
            $table->string('ip', 45);
            $table->integer('port');
            $table->enum('protocol', ['http', 'https', 'socks4', 'socks5']);
            $table->string('country', 2)->nullable();
            $table->float('speed')->nullable();
            $table->boolean('status')->default(false);
            $table->timestamp('last_checked_at')->nullable();
            $table->timestamps();

            $table->index(['status', 'last_checked_at']);
            $table->unique(['ip', 'port', 'protocol']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('proxies');
    }
};
