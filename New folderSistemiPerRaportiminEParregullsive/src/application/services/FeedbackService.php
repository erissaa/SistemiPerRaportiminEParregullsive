<?php

class FeedbackService
{
    private FeedbackRepository $repository;

    public function __construct(FeedbackRepository $repository)
    {
        $this->repository = $repository;
    }

    public function submitFeedback(
        int $citizenId,
        int $reportId,
        int $rating,
        string $comment
    ): bool {
        if ($rating < 1 || $rating > 5) {
            throw new InvalidArgumentException(
                "Vlerësimi duhet të jetë nga 1 deri në 5."
            );
        }

        return $this->repository->create(
            $citizenId,
            $reportId,
            $rating,
            $comment
        );
    }

    public function getAverageRating(int $reportId): float
    {
        return $this->repository->getAverageRating($reportId);
    }
}
