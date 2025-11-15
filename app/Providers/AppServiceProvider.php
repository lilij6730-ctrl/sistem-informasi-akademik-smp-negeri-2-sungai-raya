<?php

namespace App\Providers;

use App\Services\Auth\AuthService;
use App\Services\Auth\AuthServiceInterface;
use App\Services\Academic\AcademicYearService;
use App\Services\Academic\AcademicYearServiceInterface;
use App\Services\UserManagement\UserManagementService;
use App\Services\UserManagement\UserManagementServiceInterface;
use Illuminate\Support\ServiceProvider;
use App\Services\Academic\SubjectServiceInterface;
use App\Services\Academic\SubjectService;
use App\Services\Academic\ClassroomServiceInterface;
use App\Services\Academic\ClassroomService;
use App\Services\Academic\PromotionServiceInterface;
use App\Services\Academic\PromotionService;
use App\Services\Academic\ScheduleServiceInterface;
use App\Services\Academic\ScheduleService;
use App\Services\Academic\MonitoringServiceInterface;
use App\Services\Academic\MonitoringService;
use App\Services\Academic\ReportsServiceInterface;
use App\Services\Academic\ReportsService;
use App\Services\Academic\AnnouncementServiceInterface;
use App\Services\Academic\AnnouncementService;
use App\Services\Academic\GradeServiceInterface;
use App\Services\Academic\GradeService;
use App\Services\Academic\GradeRecapServiceInterface;
use App\Services\Academic\GradeRecapService;
use App\Services\Academic\AttendanceServiceInterface;
use App\Services\Academic\AttendanceService;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(AuthServiceInterface::class, AuthService::class);
        $this->app->bind(UserManagementServiceInterface::class, UserManagementService::class);
        $this->app->bind(AcademicYearServiceInterface::class, AcademicYearService::class);
        $this->app->bind(SubjectServiceInterface::class, SubjectService::class);
        $this->app->bind(ClassroomServiceInterface::class, ClassroomService::class);
        $this->app->bind(PromotionServiceInterface::class, PromotionService::class);
        $this->app->bind(ScheduleServiceInterface::class, ScheduleService::class);
        $this->app->bind(MonitoringServiceInterface::class, MonitoringService::class);
        $this->app->bind(ReportsServiceInterface::class, ReportsService::class);
        $this->app->bind(AnnouncementServiceInterface::class, AnnouncementService::class);
        $this->app->bind(GradeServiceInterface::class, GradeService::class);
        $this->app->bind(GradeRecapServiceInterface::class, GradeRecapService::class);
        $this->app->bind(AttendanceServiceInterface::class, AttendanceService::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
