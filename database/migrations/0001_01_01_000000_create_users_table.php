<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
public function up() {

Schema::create('users', function (Blueprint $table) {
$table->id();
$table->string('name');
$table->string('email')->unique();
$table->string('phone')->unique();
$table->string('password');
$table->enum('role', ['driver','passenger','admin'])->default('passenger');
$table->string('avatar')->nullable();
$table->unsignedBigInteger('vehicle_id')->nullable();
$table->decimal('balance', 10, 2)->default(0);
$table->timestamps();
});
}

public function down() {
Schema::dropIfExists('users');
}
};
