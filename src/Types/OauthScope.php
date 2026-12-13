<?php

namespace Schedulin\Types;

enum OauthScope: string
{
    case PostsRead = "posts:read";
    case PostsWrite = "posts:write";
    case TagsRead = "tags:read";
    case TagsWrite = "tags:write";
    case SocialAccountsRead = "social-accounts:read";
    case SocialAccountsWrite = "social-accounts:write";
    case ChannelsRead = "channels:read";
    case MediaRead = "media:read";
    case MediaWrite = "media:write";
    case AnalyticsRead = "analytics:read";
    case CommentsRead = "comments:read";
    case CommentsWrite = "comments:write";
    case OrgRead = "org:read";
    case AiRead = "ai:read";
    case AiWrite = "ai:write";
    case WebhooksRead = "webhooks:read";
    case WebhooksWrite = "webhooks:write";
}
