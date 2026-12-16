<?php

class ReopeningController
{
    private ReopeningService $service;

    public function __construct(ReopeningService $service)
    {
        $this->service = $service;
    }

    public function request(
        int $citizenId,
        int $reportId,
        string $reason
    ): bool {
        return $this->service->requestReopening(
            $citizenId,
            $reportId,
            $reason
        );
    }

    public function review(int $id, string $status): bool
    {
        return $this->service->reviewRequest($id, $status);
    }
}
