<?php declare(strict_types=1);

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
        Schema::create('workplace_services', function (Blueprint $table): void {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->unsignedBigInteger('workplace_id');

            $table->string('title', 255);
            $table->string('service_type', 50);
            $table->string('service_url', 2000)->nullable();
            $table->text('content_body')->nullable();
            $table->string('csv_path', 2048)->nullable();

            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->foreign('workplace_id')
                ->references('id')
                ->on('workplaces')
                ->cascadeOnDelete();

            $table->index(['workplace_id', 'service_type']);
            $table->unique(['workplace_id', 'title']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('workplace_services');
    }
};

