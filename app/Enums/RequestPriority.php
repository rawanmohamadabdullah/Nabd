<?php

namespace App\Enums;

enum RequestPriority: string
{
    case Normal = 'normal';
    case Urgent = 'urgent';
}
