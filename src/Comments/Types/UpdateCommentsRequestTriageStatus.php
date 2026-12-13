<?php

namespace Schedulin\Comments\Types;

enum UpdateCommentsRequestTriageStatus: string
{
    case Open = "OPEN";
    case Done = "DONE";
    case Archived = "ARCHIVED";
}
