<?php

namespace Domain\Entities;

class ReportStatus
{
    public const PENDING = "Pending";
    public const APPROVED = "Approved";
    public const REJECTED = "Rejected";
    public const ASSIGNED ="Assigned";
    public const IN_PROGRESS="In Progress";
    public const RESOLVED ="Resolved";
    public const CLOSED ="Closed";
}