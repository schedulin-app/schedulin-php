<?php

namespace Schedulin\Comments\Types;

enum DeleteCommentsResponseTriageStatus: string
{
    case Open = "OPEN";
    case Done = "DONE";
    case Archived = "ARCHIVED";
}
