<?php

namespace Src\Teacher\Application\UseCases;

use Src\Teacher\Domain\Repositories\ChapterRepositoryInterface;

class AddChapterUseCase 
{
    public function __construct(
        private ChapterRepositoryInterface $repository
    ) {}

    public function execute(array $data)
    {
        return $this->repository->create($data);
    }
}