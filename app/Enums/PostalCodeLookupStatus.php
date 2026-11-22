<?php

namespace App\Enums;

enum PostalCodeLookupStatus: string
{
    case Idle = 'idle';
    case Loading = 'loading';
    case Found = 'found';
    case NotFound = 'not_found';
    case InvalidFormat = 'invalid_format';
    case ApiError = 'error';
}
