<?php

namespace Schedulin\Comments\Types;

enum UpdateCommentsResponseStatus: string
{
    case Active = "ACTIVE";
    case Edited = "EDITED";
    case Removed = "REMOVED";
}
