<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\User\StudentStoreRequest;
use App\Http\Requests\User\StudentUpdateRequest;
use App\Models\ParentModel;
use App\Models\Student;
use App\Services\UserManagement\UserManagementServiceInterface;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class StudentController extends Controller
{
    public function __construct(private UserManagementServiceInterface $service) {}

    public function index(Request $request)
    {
        if ($request->ajax()) {
            $query = Student::query()
                ->leftJoin('users as u', 'u.id', '=', 'students.user_id')
                ->leftJoin('parents as p', 'p.id', '=', 'students.parent_id')
                ->leftJoin('users as pu', 'pu.id', '=', 'p.user_id')
                ->select('students.*', 'u.name as name', 'u.username as username', 'pu.name as parent_name');
            return DataTables::of($query)
                ->editColumn('name', fn($row) => $row->name)
                ->editColumn('username', fn($row) => $row->username)
                ->editColumn('parent_name', fn($row) => $row->parent_name)
                ->filterColumn('name', function ($q, $keyword) {
                    $q->whereRaw('LOWER(u.name) LIKE ?', ['%' . strtolower($keyword) . '%']);
                })
                ->filterColumn('username', function ($q, $keyword) {
                    $q->whereRaw('LOWER(u.username) LIKE ?', ['%' . strtolower($keyword) . '%']);
                })
                ->filterColumn('parent_name', function ($q, $keyword) {
                    $q->whereRaw('LOWER(pu.name) LIKE ?', ['%' . strtolower($keyword) . '%']);
                })
                ->addColumn('actions', function ($row) {
                    return view('admin.users.partials.actions', [
                        'editUrl' => route('admin.students.edit', $row->id),
                        'deleteUrl' => route('admin.students.destroy', $row->id),
                    ])->render();
                })
                ->rawColumns(['actions'])
                ->toJson();
        }

        return view('admin.users.students.index');
    }

    public function create()
    {
        $parents = ParentModel::with('user')->get();
        return view('admin.users.students.create', compact('parents'));
    }

    public function store(StudentStoreRequest $request)
    {
        $validated = $request->validated();
        $userData = [
            'name' => $validated['name'],
            'username' => $validated['username'],
            'password' => $validated['password'],
        ];
        $studentData = $request->safe()->only(['nisn', 'gender', 'address', 'birth_date', 'status', 'parent_id']);
        $this->service->createStudent($userData, $studentData);

        return redirect()->route('admin.students.index')->with('success', 'Siswa berhasil ditambahkan.');
    }

    public function edit(Student $student)
    {
        $student->load(['user', 'parent']);
        $parents = ParentModel::with('user')->get();
        return view('admin.users.students.edit', compact('student', 'parents'));
    }

    public function update(StudentUpdateRequest $request, Student $student)
    {
        $validated = $request->validated();
        $userData = [
            'name' => $validated['name'],
            'username' => $validated['username'],
        ];
        if (!empty($validated['password'])) {
            $userData['password'] = $validated['password'];
        }
        $studentData = $request->safe()->only(['nisn', 'gender', 'address', 'birth_date', 'status', 'parent_id']);
        $this->service->updateStudent($student, $userData, $studentData);

        return redirect()->route('admin.students.index')->with('success', 'Data siswa berhasil diperbarui.');
    }

    public function destroy(Student $student)
    {
        $this->service->deleteStudent($student);
        return back()->with('success', 'Siswa berhasil dihapus.');
    }
}
