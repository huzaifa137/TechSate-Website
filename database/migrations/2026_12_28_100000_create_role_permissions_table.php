<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('role_permissions', function (Blueprint $table) {
            $table->string('role');
            $table->string('module');
            $table->primary(['role', 'module']);
        });

        foreach (config('console.defaults') as $role => $modules) {
            foreach ($modules as $module) {
                DB::table('role_permissions')->insert(compact('role', 'module'));
            }
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('role_permissions');
    }
};
