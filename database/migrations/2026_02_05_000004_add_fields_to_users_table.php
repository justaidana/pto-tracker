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
        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', ['admin', 'manager', 'staff'])->default('staff')->after('password');
            $table->foreignId('employment_type_id')->nullable()->after('role')->constrained()->nullOnDelete();
            $table->string('invitation_token')->nullable()->after('remember_token');
            $table->timestamp('invitation_sent_at')->nullable()->after('invitation_token');
            $table->timestamp('invitation_accepted_at')->nullable()->after('invitation_sent_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['employment_type_id']);
            $table->dropColumn(['role', 'employment_type_id', 'invitation_token', 'invitation_sent_at', 'invitation_accepted_at']);
        });
    }
};
