<?php

namespace Src\Domain\Entities;

final class Course
{
    public function __construct(
        public int $id,
        public string $title,
        public ?string $description,
        public ?int $teacherId,
        public string $status,
    ) {}
}
