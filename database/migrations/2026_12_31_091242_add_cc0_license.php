<?php

use App\Models\License;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        License::query()->update([
            'description' => DB::raw("REPLACE(`description`, 'http://', 'https://')"),
        ]);

        License::where('name', 'All Rights Reserved')->update(['orderindex' => 0]);

        License::create([
            'name' => 'Public domain (CC0)',
            'description' => 'This content is dedicated to the public domain as described in Creative Commons CC0. The author waives all rights to the content and places no restrictions on what you are allowed to do with it. https://creativecommons.org/publicdomain/zero/1.0',
            'orderindex' => 1,
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // This will fail if the license is in use
        License::where('name', 'CC0')->delete();

        License::where('name', 'All Rights Reserved')->update(['orderindex' => 1]);

        License::query()->update([
            'description' => DB::raw("REPLACE(`description`, 'https://', 'http://')"),
        ]);
    }
};
