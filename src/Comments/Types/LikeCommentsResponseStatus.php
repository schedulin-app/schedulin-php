<?php

namespace Schedulin\Comments\Types;

enum LikeCommentsResponseStatus: string
{
    case Active = "ACTIVE";
    case Edited = "EDITED";
    case Removed = "REMOVED";
}
