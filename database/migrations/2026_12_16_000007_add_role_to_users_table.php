<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Phân quyền: admin | librarian (thủ thư) | reader (độc giả)
        Schema::table('users', function (Blueprint $table) {
            $table->string('role')->default('reader')->after('password');
            // Tài khoản độc giả liên kết với hồ sơ độc giả
            $table->foreignId('reader_id')->nullable()->after('role')->constrained()->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropConstrainedForeignId('reader_id');
            $table->dropColumn('role');
        });
    }
};
