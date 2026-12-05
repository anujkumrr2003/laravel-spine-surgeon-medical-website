<?php

use Illuminate\Support\Facades\Artisan;

Artisan::command('starter:hello', function () {
    $this->comment('Laravel + React starter is ready.');
})->purpose('Check that the starter console command works');
