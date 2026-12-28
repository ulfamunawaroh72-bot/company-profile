<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('portfolios', function (Blueprint $table) {
            $table->renameColumn('image', 'thumbnail');
            $table->renameColumn('completed_date', 'project_date');

            $table->string('slug')->nullable()->unique();
            $table->boolean('is_featured')->default(false);
        });

        DB::table('portfolios')->orderBy('id')->get()->each(function ($portfolio) {
            DB::table('portfolios')
                ->where('id', $portfolio->id)
                ->update([
                    'slug' => Str::slug($portfolio->title).'-'.Str::lower(Str::random(4)),
                ]);
        });
    }

    public function down(): void
    {
        Schema::table('portfolios', function (Blueprint $table) {
            $table->dropUnique(['slug']);
            $table->dropColumn(['slug', 'is_featured']);

            $table->renameColumn('thumbnail', 'image');
            $table->renameColumn('project_date', 'completed_date');
        });
    }
};
