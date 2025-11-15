<?php

namespace App\Services\UserManagement;

use App\Models\ParentModel;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class UserManagementService implements UserManagementServiceInterface
{
    public function createAdmin(array $userData): User
    {
        $userData['role'] = User::ROLE_ADMIN;
        return User::create($userData);
    }

    public function updateAdmin(User $admin, array $userData): User
    {
        unset($userData['role']);
        $admin->update($userData);
        return $admin->fresh();
    }

    public function deleteAdmin(User $admin): void
    {
        $admin->delete();
    }

    public function createTeacher(array $userData, array $teacherData): Teacher
    {
        return DB::transaction(function () use ($userData, $teacherData) {
            $userData['role'] = User::ROLE_TEACHER;
            $user = User::create($userData);
            $teacherData['user_id'] = $user->id;
            return Teacher::create($teacherData);
        });
    }

    public function updateTeacher(Teacher $teacher, array $userData, array $teacherData): Teacher
    {
        return DB::transaction(function () use ($teacher, $userData, $teacherData) {
            if (!empty($userData)) {
                // Prevent role tampering
                unset($userData['role']);
                $teacher->user->update($userData);
            }
            $teacher->update($teacherData);
            return $teacher->fresh(['user']);
        });
    }

    public function deleteTeacher(Teacher $teacher): void
    {
        DB::transaction(function () use ($teacher) {
            $teacher->delete();
            $teacher->user()->delete();
        });
    }

    public function createParent(array $userData, array $parentData): ParentModel
    {
        return DB::transaction(function () use ($userData, $parentData) {
            $userData['role'] = User::ROLE_PARENT;
            $user = User::create($userData);
            $parentData['user_id'] = $user->id;
            return ParentModel::create($parentData);
        });
    }

    public function updateParent(ParentModel $parent, array $userData, array $parentData): ParentModel
    {
        return DB::transaction(function () use ($parent, $userData, $parentData) {
            if (!empty($userData)) {
                unset($userData['role']);
                $parent->user->update($userData);
            }
            $parent->update($parentData);
            return $parent->fresh(['user']);
        });
    }

    public function deleteParent(ParentModel $parent): void
    {
        DB::transaction(function () use ($parent) {
            $parent->delete();
            $parent->user()->delete();
        });
    }

    public function createStudent(array $userData, array $studentData): Student
    {
        return DB::transaction(function () use ($userData, $studentData) {
            $userData['role'] = User::ROLE_STUDENT;
            $user = User::create($userData);
            $studentData['user_id'] = $user->id;
            return Student::create($studentData);
        });
    }

    public function updateStudent(Student $student, array $userData, array $studentData): Student
    {
        return DB::transaction(function () use ($student, $userData, $studentData) {
            if (!empty($userData)) {
                unset($userData['role']);
                $student->user->update($userData);
            }
            $student->update($studentData);
            return $student->fresh(['user', 'parent']);
        });
    }

    public function deleteStudent(Student $student): void
    {
        DB::transaction(function () use ($student) {
            $student->delete();
            $student->user()->delete();
        });
    }
}
