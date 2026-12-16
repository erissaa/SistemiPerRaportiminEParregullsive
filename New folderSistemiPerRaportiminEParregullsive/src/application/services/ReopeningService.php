<?php

class ReopeningService
{
    private ReopeningRepository $repository;

    public function __construct(ReopeningRepository $repository)
    {
        $this->repository = $repository;
    }

    public function requestReopening(
        int $citizenId,
        int $reportId,
        string $reason
    ): bool {
        if (trim($reason) === "") {
            throw new InvalidArgumentException(
                "Duhet të shkruani arsyen e rihapjes."
            );
        }

        return $this->repository->create(
            $citizenId,
            $reportId,
            $reason
        );
    }

    public function reviewRequest(int $id, string $status): bool
    {
        return $this->repository->updateStatus($id, $status);
    }
}
