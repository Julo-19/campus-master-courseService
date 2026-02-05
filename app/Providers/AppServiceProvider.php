<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

use Src\Teacher\Domain\Repositories\CourseRepositoryInterface;
use Src\Teacher\Infrastructure\Persistence\EloquentCourseRepository;

use Src\Teacher\Domain\Repositories\ChapterRepositoryInterface;
use Src\Teacher\Infrastructure\Persistence\EloquentChapterRepository;

use Src\Teacher\Domain\Repositories\ContentRepositoryInterface;
use Src\Teacher\Infrastructure\Persistence\EloquentContentRepository;

use Src\Teacher\Domain\Repositories\AssignmentRepositoryInterface;
use Src\Teacher\Infrastructure\Persistence\EloquentAssignmentRepository;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(
            CourseRepositoryInterface::class,
            EloquentCourseRepository::class
        );

        $this->app->bind(
            ChapterRepositoryInterface::class,
            EloquentChapterRepository::class
        );

        $this->app->bind(
            ContentRepositoryInterface::class,
            EloquentContentRepository::class
        );

        $this->app->bind(
            AssignmentRepositoryInterface::class,
            EloquentAssignmentRepository::class
        );
    }

    public function boot(): void
    {
        //
    }
}