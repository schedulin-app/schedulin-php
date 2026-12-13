<?php

namespace Schedulin\Comments\Types;

enum HideCommentsResponseTriageStatus: string
{
    case Open = "OPEN";
    case Done = "DONE";
    case Archived = "ARCHIVED";
}
