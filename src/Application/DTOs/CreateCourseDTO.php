<?php

namespace Src\Application\DTOs;

class CreateCourseDTO
{
    public function __construct(
        public string $title,
        public ?string $description,
        public ?int $teacherId,
        public string $status,
    ) {}
}
