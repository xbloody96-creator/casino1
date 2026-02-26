<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddVkIdToUsersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            // Добавляем поле vk_id после поля id
            // nullable() - может быть пустым (для обычных пользователей)
            // unique() - уникальное значение (один vk_id на одного пользователя)
            $table->string('vk_id')->nullable()->unique()->after('id');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            // При откате удаляем поле vk_id
            $table->dropColumn('vk_id');
        });
    }
}
