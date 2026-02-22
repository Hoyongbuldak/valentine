<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/for-her', function () {

    $memories = [
        [
            'title' => 'First Moment',
            'gif' => 'memory1.gif',
            'text' => 'The day I realized you were different.'
        ],
        [
            'title' => 'Random Laugh',
            'gif' => 'memory2.gif',
            'text' => 'That stupid joke that still lives in my head.'
        ],
        [
            'title' => 'Soft Night',
            'gif' => 'memory3.gif',
            'text' => 'When everything felt calm just because of you.'
        ],
    ];

    $quote = "You didn’t just enter my life. You rewrote it.";

    return view('valentine', compact('memories', 'quote'));
});