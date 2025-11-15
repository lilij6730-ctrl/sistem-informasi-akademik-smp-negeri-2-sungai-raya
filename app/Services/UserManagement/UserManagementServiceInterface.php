<?php

namespace App\Services\UserManagement;

use App\Models\Teacher;
use App\Models\Student;
use App\Models\ParentModel;

interface UserManagementServiceInterface
{
    // Admin
    public function createAdmin(array $userData): \App\Models\User;
    public function updateAdmin(\App\Models\User $admin, array $userData): \App\Models\User;
    public function deleteAdmin(\App\Models\User $admin): void;

    // Teacher
    public function createTeacher(array $userData, array $teacherData): Teacher;
    public function updateTeacher(Teacher $teacher, array $userData, array $teacherData): Teacher;
    public function deleteTeacher(Teacher $teacher): void;

    // Parent
    public function createParent(array $userData, array $parentData): ParentModel;
    public function updateParent(ParentModel $parent, array $userData, array $parentData): ParentModel;
    public function deleteParent(ParentModel $parent): void;

    // Student
    public function createStudent(array $userData, array $studentData): Student;
    public function updateStudent(Student $student, array $userData, array $studentData): Student;
    public function deleteStudent(Student $student): void;
}
