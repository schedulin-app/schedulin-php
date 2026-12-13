<?php

namespace Schedulin\Comments\Types;

enum ReplyCommentsResponseStatus: string
{
    case Active = "ACTIVE";
    case Edited = "EDITED";
    case Removed = "REMOVED";
}
