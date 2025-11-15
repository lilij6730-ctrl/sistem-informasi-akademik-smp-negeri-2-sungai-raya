<?php

namespace App\Services\Academic;

use Illuminate\Support\Facades\DB;

class ReportsService implements ReportsServiceInterface
{
    public function getReportCardData(int $studentId, int $academicYearId): array
    {
        // Basic info
        $student = DB::table('students')
            ->join('users as u', 'u.id', '=', 'students.user_id')
            ->where('students.id', $studentId)
            ->first(['students.id', 'students.nisn', 'u.name']);

        $ay = DB::table('academic_years')->where('id', $academicYearId)->first(['id', 'year', 'semester']);

        $classroom = DB::table('classroom_student as cs')
            ->join('classrooms as c', 'c.id', '=', 'cs.classroom_id')
            ->where('cs.student_id', $studentId)
            ->where('cs.academic_year_id', $academicYearId)
            ->first(['c.id', 'c.name']);

        $grades = DB::table('grades')
            ->join('subjects as s', 's.id', '=', 'grades.subject_id')
            ->where('grades.student_id', $studentId)
            ->where('grades.academic_year_id', $academicYearId)
            ->select(['s.id as subject_id', 's.name as subject_name', 'grades.type', 'grades.score'])
            ->get();

        $subjects = [];
        foreach ($grades as $g) {
            $sid = $g->subject_id;
            if (!isset($subjects[$sid])) {
                $subjects[$sid] = [
                    'subject' => ['id' => $sid, 'name' => $g->subject_name],
                    'types' => [],
                    'average' => 0.0,
                ];
            }
            $subjects[$sid]['types'][$g->type] = isset($subjects[$sid]['types'][$g->type])
                ? (float)$subjects[$sid]['types'][$g->type] + (float)$g->score
                : (float)$g->score;
        }

        foreach ($subjects as $sid => $row) {
            $values = array_values($row['types']);
            $subjects[$sid]['average'] = count($values) ? round(array_sum($values) / count($values), 2) : 0.0;
        }

        return [
            'student' => (array) $student,
            'academic_year' => (array) $ay,
            'classroom' => $classroom ? (array) $classroom : null,
            'subjects' => array_values($subjects),
        ];
    }

    public function getAttendanceRecapData(int $classroomId, int $academicYearId, int $month, int $year): array
    {
        $classroom = DB::table('classrooms')->where('id', $classroomId)->first(['id', 'name']);
        $ay = DB::table('academic_years')->where('id', $academicYearId)->first(['id', 'year', 'semester']);

        $students = DB::table('classroom_student as cs')
            ->join('students as s', 's.id', '=', 'cs.student_id')
            ->join('users as u', 'u.id', '=', 's.user_id')
            ->where('cs.classroom_id', $classroomId)
            ->where('cs.academic_year_id', $academicYearId)
            ->select(['s.id', 's.nisn', 'u.name'])
            ->get();

        $att = DB::table('attendances as a')
            ->join('schedules as sch', 'sch.id', '=', 'a.schedule_id')
            ->where('sch.classroom_id', $classroomId)
            ->where('sch.academic_year_id', $academicYearId)
            ->whereMonth('a.date', $month)
            ->whereYear('a.date', $year)
            ->select(['a.student_id', 'a.status'])
            ->get();

        $rows = [];
        $byStudent = [];
        foreach ($att as $row) {
            $sid = $row->student_id;
            if (!isset($byStudent[$sid])) {
                $byStudent[$sid] = ['Hadir' => 0, 'Izin' => 0, 'Sakit' => 0, 'Alpha' => 0];
            }
            $status = $row->status;
            if (!isset($byStudent[$sid][$status])) {
                $status = 'Alpha';
            }
            $byStudent[$sid][$status]++;
        }

        foreach ($students as $s) {
            $counts = $byStudent[$s->id] ?? ['Hadir' => 0, 'Izin' => 0, 'Sakit' => 0, 'Alpha' => 0];
            $total = array_sum($counts);
            $rows[] = [
                'student' => ['id' => $s->id, 'nisn' => $s->nisn, 'name' => $s->name],
                'hadir' => $counts['Hadir'],
                'izin' => $counts['Izin'],
                'sakit' => $counts['Sakit'],
                'alpha' => $counts['Alpha'],
                'total' => $total,
            ];
        }

        return [
            'classroom' => (array) $classroom,
            'academic_year' => (array) $ay,
            'month' => $month,
            'year' => $year,
            'rows' => $rows,
        ];
    }

    public function getTranscriptData(int $studentId): array
    {
        $student = DB::table('students')
            ->join('users as u', 'u.id', '=', 'students.user_id')
            ->where('students.id', $studentId)
            ->first(['students.id', 'students.nisn', 'u.name']);

        $years = DB::table('grades as g')
            ->join('academic_years as ay', 'ay.id', '=', 'g.academic_year_id')
            ->where('g.student_id', $studentId)
            ->groupBy('ay.id', 'ay.year', 'ay.semester')
            ->orderBy('ay.year')
            ->orderBy('ay.semester')
            ->get(['ay.id', 'ay.year', 'ay.semester']);

        $records = [];
        $allAverages = [];
        foreach ($years as $ay) {
            $grades = DB::table('grades as g')
                ->join('subjects as s', 's.id', '=', 'g.subject_id')
                ->where('g.student_id', $studentId)
                ->where('g.academic_year_id', $ay->id)
                ->select(['s.id as subject_id', 's.name as subject_name', 'g.type', 'g.score'])
                ->get();

            $bySubject = [];
            foreach ($grades as $gr) {
                if (!isset($bySubject[$gr->subject_id])) {
                    $bySubject[$gr->subject_id] = [
                        'subject' => ['id' => $gr->subject_id, 'name' => $gr->subject_name],
                        'scores' => [],
                    ];
                }
                $bySubject[$gr->subject_id]['scores'][] = (float) $gr->score;
            }

            $subjects = [];
            foreach ($bySubject as $row) {
                $avg = count($row['scores']) ? round(array_sum($row['scores']) / count($row['scores']), 2) : 0.0;
                $subjects[] = [
                    'subject' => $row['subject'],
                    'average' => $avg,
                ];
                $allAverages[] = $avg;
            }

            $records[] = [
                'academic_year' => ['id' => $ay->id, 'year' => $ay->year, 'semester' => $ay->semester],
                'subjects' => $subjects,
            ];
        }

        $overall = count($allAverages) ? round(array_sum($allAverages) / count($allAverages), 2) : 0.0;

        return [
            'student' => (array) $student,
            'records' => $records,
            'overall_average' => $overall,
        ];
    }
}
