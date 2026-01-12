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
        Schema::table('students', function (Blueprint $table) {
            //
            $table->string('name', 150)->nullable()->change();

            //$table->dropColumn('batch');

            Schema::hasColumn('students', 'batch') && Schema::table('students', fn (Blueprint $table) => $table->dropColumn('batch'));

            //$table->renameColumn('old_name', 'new_name');

            $table->boolean('status')->default(true)->after('email');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('students', function (Blueprint $table) {
            //
            $table->string('name', 100)->nullable(false)->change();

            $table->string('phone')->nullable();
            
        });
    }
};
