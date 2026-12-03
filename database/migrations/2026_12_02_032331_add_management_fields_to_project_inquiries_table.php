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
        Schema::table('project_inquiries', function (Blueprint $table) {
            $table->string('status', 20)->default('new')->index();
            $table->text('admin_notes')->nullable();
            $table->foreignId('status_updated_by')->nullable()->constrained('users')->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('project_inquiries', function (Blueprint $table) {
            $table->dropForeign(['status_updated_by']);
            $table->dropIndex(['status']);
            $table->dropColumn(['status_updated_by', 'admin_notes', 'status']);
        });
    }
};
