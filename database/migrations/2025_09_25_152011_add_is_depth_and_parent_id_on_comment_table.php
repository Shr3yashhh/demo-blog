<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table("comments", function (Blueprint $table) {
            $table->unsignedSmallInteger("depth")->default(0)->after("id");
            $table->index("depth");

            $table->foreignId("parent_id")
                ->nullable()
                ->after("depth")
                ->constrained("comments")
                ->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table("comments", function (Blueprint $table) {
            $table->dropForeign(["parent_id"]);
            $table->dropColumn("parent_id");

            $table->dropIndex(["depth"]);
            $table->dropColumn("depth");    
        });
    }
};
