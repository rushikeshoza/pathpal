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
        $this->addColumnIfMissing('show_religion', 'religion');
        $this->addColumnIfMissing('show_education_level', 'education_level');
        $this->addColumnIfMissing('show_children', 'children');
        $this->addColumnIfMissing('show_pets', 'pets');
        $this->addColumnIfMissing('show_occupation', 'occupation');
        $this->addColumnIfMissing('show_relationship_type', 'relationship_type');
        $this->addColumnIfMissing('show_grief', 'grief');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $columns = [
            'show_religion',
            'show_education_level',
            'show_children',
            'show_pets',
            'show_occupation',
            'show_relationship_type',
            'show_grief',
        ];

        $columnsToDrop = array_values(array_filter(
            $columns,
            static fn (string $column): bool => Schema::hasColumn('user_profiles', $column)
        ));

        if ($columnsToDrop === []) {
            return;
        }

        Schema::table('user_profiles', function (Blueprint $table) use ($columnsToDrop): void {
            $table->dropColumn($columnsToDrop);
        });
    }

    /**
     * @param string $column
     * @param string $after
     * @return void
     */
    private function addColumnIfMissing(string $column, string $after): void
    {
        if (Schema::hasColumn('user_profiles', $column)) {
            return;
        }

        Schema::table('user_profiles', function (Blueprint $table) use ($column, $after): void {
            $table->boolean($column)->default(true)->after($after);
        });
    }
};
