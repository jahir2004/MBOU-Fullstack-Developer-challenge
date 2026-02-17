<?php

use Illuminate\Support\Facades\Route;

Route::get('/tasks', function () {
    return [
        ['id' => 1, 'title' => 'Eerste taak'],
        ['id' => 2, 'title' => 'Tweede taak'],
    ];
});

