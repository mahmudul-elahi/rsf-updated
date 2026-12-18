<?php

use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

/*
 * Runs from one cron job on the host: * * * * * php /path/to/artisan schedule:run
 *
 * Tasks run inside the scheduler's own PHP process instead of Schedule::command(), which starts a new process
 * through proc_open: shared hosts often disable that function, and the task would then fail without a trace.
 */
Schedule::call(fn () => Artisan::call('model:prune'))->name('model:prune')->daily();
