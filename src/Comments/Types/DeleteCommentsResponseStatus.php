<?php

namespace Schedulin\Comments\Types;

enum DeleteCommentsResponseStatus: string
{
    case Active = "ACTIVE";
    case Edited = "EDITED";
    case Removed = "REMOVED";
}
