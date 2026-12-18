<?php

use Illuminate\Support\Facades\Schedule;

/*
 * Runs from one cron job on the host: * * * * * php /path/to/artisan schedule:run
 */
Schedule::command('model:prune')->daily();
