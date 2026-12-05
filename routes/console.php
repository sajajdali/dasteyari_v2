<?php

use Illuminate\Support\Facades\Schedule;

Schedule::command('sms:release-held')->everyFiveMinutes();
Schedule::command('pledges:mark-late')->dailyAt('00:10');
