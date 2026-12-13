<?php

namespace Schedulin\Comments\Types;

enum RetrieveCommentsResponseStatus: string
{
    case Active = "ACTIVE";
    case Edited = "EDITED";
    case Removed = "REMOVED";
}
