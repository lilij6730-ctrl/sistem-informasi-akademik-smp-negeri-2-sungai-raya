<?php

namespace App\Services\Academic;

use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\DB;

class GradeRecapService implements GradeRecapServiceInterface
{
    public function getTeacherClassrooms(int $teacherId, int $academicYearId): array
    {
        $classrooms = DB::table('schedules as sch')
            ->join('classrooms as c', 'c.id', '=', 'sch.classroom_id')
            ->where('sch.teacher_id', $teacherId)
            ->where('sch.academic_year_id', $academicYearId)
            ->groupBy('c.id', 'c.name')
            ->orderBy('c.name')
            ->get(['c.id', 'c.name']);

        return $classrooms->map(fn($c) => ['id' => $c->id, 'name' => $c->name])->all();
    }

    public function getTeacherSubjects(int $teacherId, int $academicYearId, ?int $classroomId = null): array
    {
        $subjects = DB::table('schedules as sch')
            ->join('subjects as s', 's.id', '=', 'sch.subject_id')
            ->where('sch.teacher_id', $teacherId)
            ->where('sch.academic_year_id', $academicYearId)
            ->when($classroomId, fn($q) => $q->where('sch.classroom_id', $classroomId))
            ->groupBy('s.id', 's.name')
            ->orderBy('s.name')
            ->get(['s.id', 's.name']);

        return $subjects->map(fn($s) => ['id' => $s->id, 'name' => $s->name])->all();
    }

    public function recapQuery(int $teacherId, int $academicYearId, int $classroomId, int $subjectId): Builder
    {
        $base = DB::table('classroom_student as cs')
            ->join('students as st', 'st.id', '=', 'cs.student_id')
            ->join('users as u', 'u.id', '=', 'st.user_id')
            ->where('cs.classroom_id', $classroomId)
            ->where('cs.academic_year_id', $academicYearId)
            ->select(['st.id as student_id', 'st.nisn', 'u.name as student_name']);

        $gradesAgg = DB::table('grades as g')
            ->where('g.teacher_id', $teacherId)
            ->where('g.academic_year_id', $academicYearId)
            ->where('g.subject_id', $subjectId)
            ->select([
                'g.student_id',
                DB::raw("MAX(CASE WHEN g.type = 'Tugas' THEN g.score END) AS tugas"),
                DB::raw("MAX(CASE WHEN g.type = 'Ulangan Harian' THEN g.score END) AS ulhar"),
                DB::raw("MAX(CASE WHEN g.type = 'UTS' THEN g.score END) AS uts"),
                DB::raw("MAX(CASE WHEN g.type = 'UAS' THEN g.score END) AS uas"),
                DB::raw("ROUND(AVG(g.score), 2) AS rata2"),
            ])
            ->groupBy('g.student_id');

        return DB::query()
            ->fromSub($base, 's')
            ->leftJoinSub($gradesAgg, 'gg', 'gg.student_id', '=', 's.student_id')
            ->select([
                's.student_id',
                's.nisn',
                's.student_name',
                'gg.tugas',
                'gg.ulhar',
                'gg.uts',
                'gg.uas',
                'gg.rata2',
            ])
            ->orderBy('s.student_name');
    }
}
