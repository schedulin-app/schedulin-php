<?php

namespace Schedulin\Comments\Types;

enum UpdateCommentsResponseTriageStatus: string
{
    case Open = "OPEN";
    case Done = "DONE";
    case Archived = "ARCHIVED";
}
