<?php

use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment('Inspire yourself.');
})->purpose('Display an inspiring quote');
