<?php

use Illuminate\Support\Facades\Schedule;

Schedule::command('posts:delete-completed')
    ->everyMinute()
    ->withoutOverlapping();
