<?php

namespace Schedulin\Comments\Types;

enum RetrieveCommentsResponseTriageStatus: string
{
    case Open = "OPEN";
    case Done = "DONE";
    case Archived = "ARCHIVED";
}
