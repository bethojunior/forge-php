<?php

use Illuminate\Database\Capsule\Manager as Capsule;

$schema = Capsule::schema();

$schema->create('table_name', function ($table) {
    $table->id();
    $table->string('name');
    $table->timestamps();
});
