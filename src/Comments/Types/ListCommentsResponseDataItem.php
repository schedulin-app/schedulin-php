<?php

namespace Schedulin\Comments\Types;

use Schedulin\Core\Json\JsonSerializableType;
use Schedulin\Core\Json\JsonProperty;
use DateTime;
use Schedulin\Core\Types\Date;

class ListCommentsResponseDataItem extends JsonSerializableType
{
    /**
     * @var string $id
     */
    #[JsonProperty('id')]
    public string $id;

    /**
     * @var string $platform
     */
    #[JsonProperty('platform')]
    public string $platform;

    /**
     * @var string $socialAccountId
     */
    #[JsonProperty('socialAccountId')]
    public string $socialAccountId;

    /**
     * @var ?string $postId Schedulin post the comment is on, when it was posted with us
     */
    #[JsonProperty('postId')]
    public ?string $postId;

    /**
     * @var string $externalPostId The platform's id for the post
     */
    #[JsonProperty('externalPostId')]
    public string $externalPostId;

    /**
     * @var ?string $externalCommentId
     */
    #[JsonProperty('externalCommentId')]
    public ?string $externalCommentId;

    /**
     * @var ?string $parentExternalCommentId The platform id of the comment this one replies to. Null, or the post's id, for a top-level comment.
     */
    #[JsonProperty('parentExternalCommentId')]
    public ?string $parentExternalCommentId;

    /**
     * @var ?string $message
     */
    #[JsonProperty('message')]
    public ?string $message;

    /**
     * @var ?string $authorName
     */
    #[JsonProperty('authorName')]
    public ?string $authorName;

    /**
     * @var ?string $authorExternalUserId
     */
    #[JsonProperty('authorExternalUserId')]
    public ?string $authorExternalUserId;

    /**
     * @var bool $isFromAccount True when the connected account itself wrote the comment
     */
    #[JsonProperty('isFromAccount')]
    public bool $isFromAccount;

    /**
     * @var bool $needsReply True for someone else's comment the account hasn't replied to yet
     */
    #[JsonProperty('needsReply')]
    public bool $needsReply;

    /**
     * @var bool $isHidden
     */
    #[JsonProperty('isHidden')]
    public bool $isHidden;

    /**
     * @var bool $isLiked True when the connected account has liked the comment
     */
    #[JsonProperty('isLiked')]
    public bool $isLiked;

    /**
     * @var bool $isRead
     */
    #[JsonProperty('isRead')]
    public bool $isRead;

    /**
     * @var value-of<ListCommentsResponseDataItemStatus> $status REMOVED once the comment is deleted
     */
    #[JsonProperty('status')]
    public string $status;

    /**
     * @var value-of<ListCommentsResponseDataItemTriageStatus> $triageStatus
     */
    #[JsonProperty('triageStatus')]
    public string $triageStatus;

    /**
     * @var ?DateTime $postedAt When the comment was posted on the platform
     */
    #[JsonProperty('postedAt'), Date(Date::TYPE_DATETIME)]
    public ?DateTime $postedAt;

    /**
     * @var DateTime $receivedAt When Schedulin received the comment
     */
    #[JsonProperty('receivedAt'), Date(Date::TYPE_DATETIME)]
    public DateTime $receivedAt;

    /**
     * @var ListCommentsResponseDataItemActions $actions Which actions this comment's platform supports
     */
    #[JsonProperty('actions')]
    public ListCommentsResponseDataItemActions $actions;

    /**
     * @param array{
     *   id: string,
     *   platform: string,
     *   socialAccountId: string,
     *   externalPostId: string,
     *   isFromAccount: bool,
     *   needsReply: bool,
     *   isHidden: bool,
     *   isLiked: bool,
     *   isRead: bool,
     *   status: value-of<ListCommentsResponseDataItemStatus>,
     *   triageStatus: value-of<ListCommentsResponseDataItemTriageStatus>,
     *   receivedAt: DateTime,
     *   actions: ListCommentsResponseDataItemActions,
     *   postId?: ?string,
     *   externalCommentId?: ?string,
     *   parentExternalCommentId?: ?string,
     *   message?: ?string,
     *   authorName?: ?string,
     *   authorExternalUserId?: ?string,
     *   postedAt?: ?DateTime,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->id = $values['id'];
        $this->platform = $values['platform'];
        $this->socialAccountId = $values['socialAccountId'];
        $this->postId = $values['postId'] ?? null;
        $this->externalPostId = $values['externalPostId'];
        $this->externalCommentId = $values['externalCommentId'] ?? null;
        $this->parentExternalCommentId = $values['parentExternalCommentId'] ?? null;
        $this->message = $values['message'] ?? null;
        $this->authorName = $values['authorName'] ?? null;
        $this->authorExternalUserId = $values['authorExternalUserId'] ?? null;
        $this->isFromAccount = $values['isFromAccount'];
        $this->needsReply = $values['needsReply'];
        $this->isHidden = $values['isHidden'];
        $this->isLiked = $values['isLiked'];
        $this->isRead = $values['isRead'];
        $this->status = $values['status'];
        $this->triageStatus = $values['triageStatus'];
        $this->postedAt = $values['postedAt'] ?? null;
        $this->receivedAt = $values['receivedAt'];
        $this->actions = $values['actions'];
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
