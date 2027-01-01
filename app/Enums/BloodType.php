<?php

namespace App\Enums;

enum BloodType: string
{
    case ONegative = 'O-';
    case OPositive = 'O+';
    case ANegative = 'A-';
    case APositive = 'A+';
    case BNegative = 'B-';
    case BPositive = 'B+';
    case AbNegative = 'AB-';
    case AbPositive = 'AB+';
}
