<?php

namespace App\Services\Academic;

use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\DB;

class MonitoringService implements MonitoringServiceInterface
{
    public function gradesQuery(array $filters = []): Builder
    {
        $query = DB::table('grades')
            ->join('students', 'students.id', '=', 'grades.student_id')
            ->join('users as su', 'su.id', '=', 'students.user_id')
            ->leftJoin('classroom_student as cs', function ($join) {
                $join->on('cs.student_id', '=', 'students.id')
                    ->on('cs.academic_year_id', '=', 'grades.academic_year_id');
            })
            ->leftJoin('classrooms', 'classrooms.id', '=', 'cs.classroom_id')
            ->join('subjects', 'subjects.id', '=', 'grades.subject_id')
            ->join('teachers', 'teachers.id', '=', 'grades.teacher_id')
            ->join('users as tu', 'tu.id', '=', 'teachers.user_id')
            ->join('academic_years as ay', 'ay.id', '=', 'grades.academic_year_id')
            ->select([
                'grades.id',
                'su.name as student_name',
                'students.nisn as nisn',
                'classrooms.name as classroom_name',
                'subjects.name as subject_name',
                'tu.name as teacher_name',
                DB::raw("CONCAT(ay.year, ' - ', ay.semester) as academic_year"),
                'grades.type',
                'grades.score',
            ]);

        // Apply filters
        if (!empty($filters['academic_year_id'])) {
            $query->where('grades.academic_year_id', $filters['academic_year_id']);
        }
        if (!empty($filters['subject_id'])) {
            $query->where('grades.subject_id', $filters['subject_id']);
        }
        if (!empty($filters['teacher_id'])) {
            $query->where('grades.teacher_id', $filters['teacher_id']);
        }
        if (!empty($filters['classroom_id'])) {
            $query->where('classrooms.id', $filters['classroom_id']);
        }
        if (!empty($filters['type'])) {
            $query->where('grades.type', $filters['type']);
        }

        return $query;
    }

    public function attendanceQuery(array $filters = []): Builder
    {
        $query = DB::table('attendances')
            ->join('students', 'students.id', '=', 'attendances.student_id')
            ->join('users as su', 'su.id', '=', 'students.user_id')
            ->join('schedules', 'schedules.id', '=', 'attendances.schedule_id')
            ->join('subjects', 'subjects.id', '=', 'schedules.subject_id')
            ->leftJoin('classroom_student as cs', function ($join) {
                $join->on('cs.student_id', '=', 'students.id')
                    ->on('cs.academic_year_id', '=', 'schedules.academic_year_id');
            })
            ->leftJoin('classrooms', 'classrooms.id', '=', 'cs.classroom_id')
            ->join('teachers', 'teachers.id', '=', 'schedules.teacher_id')
            ->join('users as tu', 'tu.id', '=', 'teachers.user_id')
            ->join('academic_years as ay', 'ay.id', '=', 'schedules.academic_year_id')
            ->select([
                'attendances.id',
                'attendances.date',
                'attendances.status',
                'attendances.notes',
                'su.name as student_name',
                'students.nisn as nisn',
                'classrooms.name as classroom_name',
                'subjects.name as subject_name',
                'tu.name as teacher_name',
                DB::raw("CONCAT(ay.year, ' - ', ay.semester) as academic_year"),
            ]);

        // Filters
        if (!empty($filters['academic_year_id'])) {
            $query->where('schedules.academic_year_id', $filters['academic_year_id']);
        }
        if (!empty($filters['subject_id'])) {
            $query->where('schedules.subject_id', $filters['subject_id']);
        }
        if (!empty($filters['teacher_id'])) {
            $query->where('schedules.teacher_id', $filters['teacher_id']);
        }
        if (!empty($filters['classroom_id'])) {
            $query->where('classrooms.id', $filters['classroom_id']);
        }
        if (!empty($filters['status'])) {
            $query->where('attendances.status', $filters['status']);
        }
        if (!empty($filters['date_from'])) {
            $query->whereDate('attendances.date', '>=', $filters['date_from']);
        }
        if (!empty($filters['date_to'])) {
            $query->whereDate('attendances.date', '<=', $filters['date_to']);
        }

        return $query;
    }
}
