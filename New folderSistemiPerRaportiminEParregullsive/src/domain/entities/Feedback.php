<?php

class Feedback
{
    public int $citizenId;
    public int $reportId;
    public int $rating;
    public string $comment;

    public function __construct(
        int $citizenId,
        int $reportId,
        int $rating,
        string $comment
    ) {
        if ($rating < 1 || $rating > 5) {
            throw new InvalidArgumentException(
                "Vlerësimi duhet të jetë nga 1 deri në 5."
            );
        }

        $this->citizenId = $citizenId;
        $this->reportId = $reportId;
        $this->rating = $rating;
        $this->comment = $comment;
    }
}
