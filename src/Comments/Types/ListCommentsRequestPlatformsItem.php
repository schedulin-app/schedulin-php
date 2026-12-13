<?php

namespace Schedulin\Comments\Types;

enum ListCommentsRequestPlatformsItem: string
{
    case Facebook = "facebook";
    case Instagram = "instagram";
    case Threads = "threads";
    case Youtube = "youtube";
}
