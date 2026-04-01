<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ChangeQuestionsTableForeignKey extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('questions', function (Blueprint $table) {
            // Drop existing foreign key and column
            $table->dropForeign(['part_id']);
            $table->dropColumn('part_id');
            
            // Add new lesson_id column with foreign key
            $table->unsignedBigInteger('lesson_id')->after('id');
            $table->foreign('lesson_id')->references('id')->on('lessons');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('questions', function (Blueprint $table) {
            // Rollback: drop lesson_id and add back part_id
            $table->dropForeign(['lesson_id']);
            $table->dropColumn('lesson_id');
            
            $table->unsignedBigInteger('part_id')->after('id');
            $table->foreign('part_id')->references('id')->on('parts');
        });
    }
}
