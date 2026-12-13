<?php

namespace Schedulin\Comments\Types;

enum ListCommentsResponseDataItemTriageStatus: string
{
    case Open = "OPEN";
    case Done = "DONE";
    case Archived = "ARCHIVED";
}
