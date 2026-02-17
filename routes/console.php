<?php

use Illuminate\Support\Facades\Schedule;

Schedule::command('chat:close-stale-rooms --inactive=180')->everyMinute();
