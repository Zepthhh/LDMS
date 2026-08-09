<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Schema;
use App\Models\SeminarApplication;
use App\Notifications\LdmsUpdateNotification;
use App\Models\AuditLog;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Supports older MySQL/MariaDB installations with a 767-byte index limit.
        Schema::defaultStringLength(191);
        SeminarApplication::updated(function (SeminarApplication $application): void {
            AuditLog::create(['user_id'=>auth()->id(),'action'=>'Updated application status','module'=>'seminar_applications','record_id'=>$application->id,'old_values'=>$application->getOriginal(),'new_values'=>$application->getChanges(),'ip_address'=>request()?->ip(),'user_agent'=>request()?->userAgent()]);
            if ($application->wasChanged('status')) {
                $application->employee->notify(new LdmsUpdateNotification("Your seminar application is now {$application->status}.", route('applications.index')));
            }
        });
        SeminarApplication::created(function (SeminarApplication $application): void {
            AuditLog::create(['user_id'=>$application->submitted_by,'action'=>'Submitted seminar application','module'=>'seminar_applications','record_id'=>$application->id,'new_values'=>$application->getAttributes(),'ip_address'=>request()?->ip(),'user_agent'=>request()?->userAgent()]);
        });
    }
}
