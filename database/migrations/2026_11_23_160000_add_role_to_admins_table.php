<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('admins', function (Blueprint $table) {
            $table->string('role', 20)->default('admin')->after('password');
        });

        // The account that already existed before roles must keep full access,
        // otherwise nobody is able to open the role management page.
        $firstAdminId = DB::table('admins')->orderBy('created_at')->orderBy('id')->value('id');

        if ($firstAdminId) {
            DB::table('admins')->where('id', $firstAdminId)->update(['role' => 'superadmin']);
        }
    }

    public function down(): void
    {
        Schema::table('admins', function (Blueprint $table) {
            $table->dropColumn('role');
        });
    }
};
