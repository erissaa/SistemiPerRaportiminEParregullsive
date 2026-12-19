<?php

class ReopeningRequest
{
    public int $citizenId;
    public int $reportId;
    public string $reason;
    public string $status;

    public function __construct(
        int $citizenId,
        int $reportId,
        string $reason
    ) {
        $this->citizenId = $citizenId;
        $this->reportId = $reportId;
        $this->reason = $reason;
        $this->status = "PENDING";
    }
}
