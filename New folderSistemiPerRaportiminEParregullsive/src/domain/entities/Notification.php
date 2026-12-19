<?php

class Notification
{
    public int $id;
    public int $citizenId;
    public int $reportId;
    public string $message;
    public string $status;
    public string $createdAt;

    public function __construct(
        int $citizenId,
        int $reportId,
        string $message
    ) {
        $this->citizenId = $citizenId;
        $this->reportId = $reportId;
        $this->message = $message;
        $this->status = "UNREAD";
    }

    public function markAsRead(): void
    {
        $this->status = "READ";
    }
}
