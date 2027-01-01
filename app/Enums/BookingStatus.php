<?php

namespace App\Enums;

enum BookingStatus: string
{
    case Scheduled = 'scheduled';
    case Completed = 'completed';
    case NoShow = 'no_show';
    case MedicallyUnfit = 'medically_unfit';
    case Cancelled = 'cancelled';
}
