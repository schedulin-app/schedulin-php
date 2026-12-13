<?php

namespace Schedulin\Comments\Types;

enum ListCommentsRequestTriageStatus: string
{
    case Open = "OPEN";
    case Done = "DONE";
    case Archived = "ARCHIVED";
}
