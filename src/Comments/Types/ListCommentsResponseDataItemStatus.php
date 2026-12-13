<?php

namespace Schedulin\Comments\Types;

enum ListCommentsResponseDataItemStatus: string
{
    case Active = "ACTIVE";
    case Edited = "EDITED";
    case Removed = "REMOVED";
}
