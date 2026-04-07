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
        Schema::create('timezones', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('name')->unique()->comment('IANA identifier; use this for DateTimeZone and backend logic');
            $table->string('abbreviation', 32)->nullable()->comment('Short zone abbreviation from format T; display only');
            $table->string('offset', 16)->comment('ISO 8601 offset e.g. +05:30; display only');
            $table->text('label')->comment('Human-readable row for dropdowns');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('timezones');
    }
};
