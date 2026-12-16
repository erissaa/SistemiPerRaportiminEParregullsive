<?php

class FeedbackController
{
    private FeedbackService $service;

    public function __construct(FeedbackService $service)
    {
        $this->service = $service;
    }

    public function submit(
        int $citizenId,
        int $reportId,
        int $rating,
        string $comment
    ): bool {
        return $this->service->submitFeedback(
            $citizenId,
            $reportId,
            $rating,
            $comment
        );
    }
}
