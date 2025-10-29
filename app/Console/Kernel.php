<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * Define the application's command schedule.
     */
    protected function schedule(Schedule $schedule): void
    {
        // Send low stock alerts
        $schedule->command('inventory:check-low-stock')->daily();
        
        // Process pending stock alerts
        $schedule->command('alerts:process-stock')->hourly();
        
        // Clean up expired carts
        $schedule->command('cart:cleanup')->daily();
        
        // Generate daily sales report
        $schedule->command('reports:daily-sales')->dailyAt('23:55');
    }

    /**
     * Register the commands for the application.
     */
    protected function commands(): void
    {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
    }
}
