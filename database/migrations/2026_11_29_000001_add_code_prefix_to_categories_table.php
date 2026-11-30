<?php

use App\Models\Category;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('categories', function (Blueprint $table) {
            $table->string('code_prefix', 10)->nullable()->unique()->after('name');
        });

        // Isi awalan untuk kategori yang sudah ada.
        Category::orderBy('id')->get()->each(function (Category $c) {
            $c->forceFill(['code_prefix' => Category::makePrefix($c->name, $c->id)])->save();
        });
    }

    public function down(): void
    {
        Schema::table('categories', function (Blueprint $table) {
            $table->dropUnique(['code_prefix']);
            $table->dropColumn('code_prefix');
        });
    }
};
