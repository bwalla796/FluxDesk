<?php

use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth', 'fluxdesk.agent'])->group(function () {
    Route::view('/tickets', 'pages.fluxdesk.tickets.index')->name('fluxdesk.tickets.index');
    Route::view('/tickets/{ticket}', 'pages.fluxdesk.tickets.show')->name('fluxdesk.tickets.show');
});
