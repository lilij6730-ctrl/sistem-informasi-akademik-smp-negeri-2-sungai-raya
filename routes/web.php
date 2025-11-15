<?php

use App\Http\Controllers\Admin\AcademicYearController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\AnnouncementController as AdminAnnouncementController;
use App\Http\Controllers\Admin\ClassroomController;
use App\Http\Controllers\Admin\MonitoringController;
use App\Http\Controllers\Admin\ParentController;
use App\Http\Controllers\Admin\PromotionController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\ScheduleController;
use App\Http\Controllers\Admin\StudentController;
use App\Http\Controllers\Admin\SubjectController;
use App\Http\Controllers\Admin\TeacherController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Teacher\AnnouncementController as TeacherAnnouncementController;
use App\Http\Controllers\Teacher\AttendanceController as TeacherAttendanceController;
use App\Http\Controllers\Teacher\GradeController as TeacherGradeController;
use App\Http\Controllers\Teacher\GradeRecapController as TeacherGradeRecapController;
use App\Http\Controllers\Student\GradeController as StudentGradeController;
use App\Models\User as UserModel;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;


Route::middleware('auth')->group(function () {
    Route::get('/', function () {
        $user = Auth::user();
        if ($user?->role === UserModel::ROLE_ADMIN) return redirect()->route('dashboard.admin');
        if ($user?->role === UserModel::ROLE_TEACHER) return redirect()->route('dashboard.teacher');
        if ($user?->role === UserModel::ROLE_STUDENT) return redirect()->route('dashboard.student');
        if ($user?->role === UserModel::ROLE_PARENT) return redirect()->route('dashboard.parent');
        return view('home');
    })->name('home');

    // Admin
    Route::middleware('role:admin')->group(function () {
        Route::view('/dasbor/admin', 'dashboard.admin')->name('dashboard.admin');

        Route::prefix('admin')->name('admin.')->group(function () {
            // Manajemen Pengguna
            Route::get('pengguna', function () {
                return redirect()->route('admin.teachers.index');
            })->name('users');

            Route::resource('administrator', AdminController::class)
                ->names('admins')
                ->parameters(['administrator' => 'admin'])
                ->except(['show']);
            Route::resource('guru', TeacherController::class)
                ->names('teachers')
                ->parameters(['guru' => 'teacher'])
                ->except(['show']);
            Route::resource('siswa', StudentController::class)
                ->names('students')
                ->parameters(['siswa' => 'student'])
                ->except(['show']);
            Route::resource('orang-tua', ParentController::class)
                ->names('parents')
                ->parameters(['orang-tua' => 'parent'])
                ->except(['show']);

            // Manajemen Akademik
            Route::put('tahun-ajaran/{academic_year}/aktifkan', [AcademicYearController::class, 'activate'])->name('academic-years.activate');
            Route::resource('tahun-ajaran', AcademicYearController::class)
                ->names('academic-years')
                ->parameters(['tahun-ajaran' => 'academic_year'])
                ->except(['show']);
            Route::resource('mata-pelajaran', SubjectController::class)
                ->names('subjects')
                ->parameters(['mata-pelajaran' => 'subject'])
                ->except(['show']);

            // Manajemen Kelas
            Route::get('kelas/siswa-tersedia', [ClassroomController::class, 'availableStudents'])->name('classrooms.available-students');
            Route::resource('kelas', ClassroomController::class)
                ->names('classrooms')
                ->parameters(['kelas' => 'classroom'])
                ->except(['show']);

            // Kenaikan Kelas & Kelulusan
            Route::get('kenaikan', [PromotionController::class, 'index'])->name('promotions.index');
            Route::get('kenaikan/kelas', [PromotionController::class, 'classes'])->name('promotions.classes');
            Route::get('kenaikan/siswa', [PromotionController::class, 'students'])->name('promotions.students');
            Route::post('kenaikan/naik-kelas', [PromotionController::class, 'promote'])->name('promotions.promote');
            Route::post('kenaikan/kelulusan', [PromotionController::class, 'graduate'])->name('promotions.graduate');

            // Manajemen Jadwal Pelajaran
            Route::resource('jadwal', ScheduleController::class)
                ->names('schedules')
                ->parameters(['jadwal' => 'schedule'])
                ->except(['show']);

            // Manajemen Pengumuman
            Route::resource('pengumuman', AdminAnnouncementController::class)
                ->names('announcements')
                ->parameters(['pengumuman' => 'announcement'])
                ->except(['show']);

            // Pemantauan
            Route::prefix('pemantauan')->name('monitoring.')->group(function () {
                Route::get('nilai', [MonitoringController::class, 'grades'])->name('grades');
                Route::get('absensi', [MonitoringController::class, 'attendance'])->name('attendance');
            });

            // Laporan Akademik
            Route::prefix('laporan')->name('reports.')->group(function () {
                Route::get('/', [ReportController::class, 'index'])->name('index');
                Route::get('/data-siswa', [ReportController::class, 'studentsData'])->name('students-data');
                Route::post('/rapor', [ReportController::class, 'reportCard'])->name('report-card');
                Route::post('/rekap-absensi', [ReportController::class, 'attendanceRecap'])->name('attendance-recap');
                Route::post('/transkrip', [ReportController::class, 'transcript'])->name('transcript');
            });
        });
    });

    Route::middleware('role:guru')->group(function () {
        Route::view('/dasbor/guru', 'dashboard.teacher')->name('dashboard.teacher');

        Route::prefix('guru')->name('teacher.')->group(function () {
            // Manajemen Nilai
            Route::get('nilai', [TeacherGradeController::class, 'index'])->name('grades.index');
            Route::get('nilai/create', [TeacherGradeController::class, 'create'])->name('grades.create');
            Route::post('nilai', [TeacherGradeController::class, 'store'])->name('grades.store');
            Route::get('nilai/{grade}/edit', [TeacherGradeController::class, 'edit'])->name('grades.edit');
            Route::put('nilai/{grade}', [TeacherGradeController::class, 'update'])->name('grades.update');

            // Manajemen Absensi
            Route::get('absensi', [TeacherAttendanceController::class, 'index'])->name('attendance.index');
            Route::get('absensi/create', [TeacherAttendanceController::class, 'create'])->name('attendance.create');
            Route::post('absensi', [TeacherAttendanceController::class, 'store'])->name('attendance.store');
            Route::get('absensi/{schedule}/edit', [TeacherAttendanceController::class, 'edit'])->name('attendance.edit');
            Route::put('absensi/update', [TeacherAttendanceController::class, 'update'])->name('attendance.update');

            // Rekap Nilai
            Route::get('nilai/rekap', [TeacherGradeRecapController::class, 'index'])->name('grades.recap');
            Route::get('nilai/rekap/kelas', [TeacherGradeRecapController::class, 'classrooms'])->name('grades.recap.classrooms');
            Route::get('nilai/rekap/mata-pelajaran', [TeacherGradeRecapController::class, 'subjects'])->name('grades.recap.subjects');
            Route::get('nilai/rekap/data', [TeacherGradeRecapController::class, 'data'])->name('grades.recap.data');

            // Manajemen Pengumuman
            Route::resource('pengumuman', TeacherAnnouncementController::class)
                ->names('announcements')
                ->parameters(['pengumuman' => 'announcement'])
                ->except(['show']);
        });
    });

    Route::middleware('role:siswa')->group(function () {
        Route::view('/dasbor/siswa', 'dashboard.student')->name('dashboard.student');

        // Lihat Nilai
        Route::get('/siswa/nilai', [StudentGradeController::class, 'index'])->name('student.grades');
        
        // Lihat Absensi
        Route::get('/siswa/absensi', [\App\Http\Controllers\Student\AttendanceController::class, 'index'])->name('student.attendance');

        // Lihat Pengumuman
        Route::get('/siswa/pengumuman', [\App\Http\Controllers\Student\AnnouncementController::class, 'index'])->name('student.announcements');
        Route::get('/siswa/pengumuman/{announcement}', [\App\Http\Controllers\Student\AnnouncementController::class, 'show'])->name('student.announcements.show');
    });

    Route::middleware('role:orang_tua')->group(function () {
        Route::view('/dasbor/orang-tua', 'dashboard.parent')->name('dashboard.parent');
        
        // Lihat Nilai
        Route::get('/orang-tua/nilai', [\App\Http\Controllers\Parents\GradeController::class, 'index'])->name('parent.grades');
        
        // Lihat Absensi
        Route::get('/orang-tua/absensi', [\App\Http\Controllers\Parents\AttendanceController::class, 'index'])->name('parent.attendance');
        
        // Lihat Pengumuman
        Route::get('/orang-tua/pengumuman', [\App\Http\Controllers\Parents\AnnouncementController::class, 'index'])->name('parent.announcements');
        Route::get('/orang-tua/pengumuman/{announcement}', [\App\Http\Controllers\Parents\AnnouncementController::class, 'show'])->name('parent.announcements.show');
    });


    Route::post('/logout', [AuthController::class, 'destroy'])->name('logout');
    Route::post('/keluar', [AuthController::class, 'destroy']);
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'create'])->name('login');
    Route::post('/login', [AuthController::class, 'store'])
        ->middleware('throttle:5,1')
        ->name('login.attempt');

    Route::get('/masuk', [AuthController::class, 'create']);
    Route::post('/masuk', [AuthController::class, 'store'])->middleware('throttle:5,1');
});
