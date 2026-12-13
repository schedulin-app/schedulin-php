<?php

namespace Schedulin\Comments\Types;

enum HideCommentsResponseStatus: string
{
    case Active = "ACTIVE";
    case Edited = "EDITED";
    case Removed = "REMOVED";
}
