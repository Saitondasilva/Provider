<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateLogbookRegisterTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('logbook_register', function (Blueprint $table) {
            $table->id();
            $table->integer('id_aluno');   
            $table->integer('id_uc');         
            $table->date('data_registo');
            $table->string('descricao_atividade');
            $table->string('objetivo_resumido');
            $table->string('enviado_envira');
            $table->date('data_envio');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('logbook_register');
    }
}
