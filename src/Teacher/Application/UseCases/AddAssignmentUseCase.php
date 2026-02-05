<?php

namespace Src\Teacher\Application\UseCases;

use Src\Teacher\Domain\Repositories\ContentRepositoryInterface;

class AddAssignmentUseCase
{
    public function __construct(
        private ContentRepositoryInterface $repository
    ) {}

    public function execute(array $data)
    {
        return $this->repository->create($data);
    }
}