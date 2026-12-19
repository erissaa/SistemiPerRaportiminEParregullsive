<?php

class NotificationController
{
    private NotificationService $service;

    public function __construct(NotificationService $service)
    {
        $this->service = $service;
    }

    public function index(int $citizenId): array
    {
        return $this->service->getNotifications($citizenId);
    }

    public function markRead(int $id, int $citizenId): bool
    {
        return $this->service->markAsRead($id, $citizenId);
    }
}
