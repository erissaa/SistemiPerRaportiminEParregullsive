<?php

class NotificationService
{
    private NotificationRepository $repository;

    public function __construct(NotificationRepository $repository)
    {
        $this->repository = $repository;
    }

    public function sendNotification(
        int $citizenId,
        int $reportId,
        string $message
    ): bool {
        if (trim($message) === "") {
            throw new InvalidArgumentException(
                "Mesazhi nuk mund të jetë i zbrazët."
            );
        }

        return $this->repository->create(
            $citizenId,
            $reportId,
            $message
        );
    }

    public function getNotifications(int $citizenId): array
    {
        return $this->repository->getByCitizen($citizenId);
    }

    public function markAsRead(int $id, int $citizenId): bool
    {
        return $this->repository->markAsRead($id, $citizenId);
    }
}
