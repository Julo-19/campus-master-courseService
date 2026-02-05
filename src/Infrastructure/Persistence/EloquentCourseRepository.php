<?php

namespace Src\Infrastructure\Persistence;

use Src\Domain\Repositories\CourseRepositoryInterface;
use Src\Infrastructure\Models\CourseModel;

class EloquentCourseRepository implements CourseRepositoryInterface
{
    public function create(array $data)
    {
        return CourseModel::create($data);
    }

    public function assignTeacher(int $courseId, int $teacherId)
    {
        return CourseModel::where('id', $courseId)->update([
            'teacher_id' => $teacherId,
        ]);
    }

    public function getByTeacher(int $teacherId)
    {
        return CourseModel::where('teacher_id', $teacherId)->get();
    }

    public function find(int $id)
    {
        return CourseModel::findOrFail($id);
    }
}
