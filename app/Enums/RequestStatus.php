<?php

namespace App\Enums;

enum RequestStatus: string
{
    case Open = 'open';
    case Completed = 'completed';
    case Closed = 'closed';
}
