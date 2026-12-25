<?php
declare(strict_types=1);

enum Priority: string
{
    case LOW = 'Low';
    case NORMAL = 'Normal';
    case HIGH = 'High';
    case CRITICAL = 'Critical';
}
