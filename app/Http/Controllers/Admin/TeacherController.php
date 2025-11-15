<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\User\TeacherStoreRequest;
use App\Http\Requests\User\TeacherUpdateRequest;
use App\Models\Teacher;
use App\Services\UserManagement\UserManagementServiceInterface;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class TeacherController extends Controller
{
    public function __construct(private UserManagementServiceInterface $service) {}

    public function index(Request $request)
    {
        if ($request->ajax()) {
            $query = Teacher::query()
                ->join('users', 'users.id', '=', 'teachers.user_id')
                ->select('teachers.*', 'users.name as name', 'users.username as username');
            return DataTables::of($query)
                ->editColumn('name', fn($row) => $row->name)
                ->editColumn('username', fn($row) => $row->username)
                ->filterColumn('name', function ($q, $keyword) {
                    $q->whereRaw('LOWER(users.name) LIKE ?', ['%' . strtolower($keyword) . '%']);
                })
                ->filterColumn('username', function ($q, $keyword) {
                    $q->whereRaw('LOWER(users.username) LIKE ?', ['%' . strtolower($keyword) . '%']);
                })
                ->addColumn('actions', function ($row) {
                    return view('admin.users.partials.actions', [
                        'editUrl' => route('admin.teachers.edit', $row->id),
                        'deleteUrl' => route('admin.teachers.destroy', $row->id),
                    ])->render();
                })
                ->rawColumns(['actions'])
                ->toJson();
        }

        return view('admin.users.teachers.index');
    }

    public function create()
    {
        return view('admin.users.teachers.create');
    }

    public function store(TeacherStoreRequest $request)
    {
        $validated = $request->validated();
        $userData = [
            'name' => $validated['name'],
            'username' => $validated['username'],
            'password' => $validated['password'],
        ];
        $teacherData = $request->safe()->only(['nip', 'gender', 'phone_number', 'address']);
        $this->service->createTeacher($userData, $teacherData);

        return redirect()->route('admin.teachers.index')->with('success', 'Guru berhasil ditambahkan.');
    }

    public function edit(Teacher $teacher)
    {
        $teacher->load('user');
        return view('admin.users.teachers.edit', compact('teacher'));
    }

    public function update(TeacherUpdateRequest $request, Teacher $teacher)
    {
        $validated = $request->validated();
        $userData = [
            'name' => $validated['name'],
            'username' => $validated['username'],
        ];
        if (!empty($validated['password'])) {
            $userData['password'] = $validated['password'];
        }
        $teacherData = $request->safe()->only(['nip', 'gender', 'phone_number', 'address']);
        $this->service->updateTeacher($teacher, $userData, $teacherData);

        return redirect()->route('admin.teachers.index')->with('success', 'Data guru berhasil diperbarui.');
    }

    public function destroy(Teacher $teacher)
    {
        $this->service->deleteTeacher($teacher);
        return back()->with('success', 'Guru berhasil dihapus.');
    }
}
