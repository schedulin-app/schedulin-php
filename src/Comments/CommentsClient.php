<?php

namespace Schedulin\Comments;

use Psr\Http\Client\ClientInterface;
use Schedulin\Core\Client\RawClient;
use Schedulin\Comments\Requests\ListCommentsRequest;
use Schedulin\Comments\Types\ListCommentsResponse;
use Schedulin\Exceptions\SchedulinException;
use Schedulin\Exceptions\SchedulinApiException;
use Schedulin\Core\Json\JsonApiRequest;
use Schedulin\Environments;
use Schedulin\Core\Client\HttpMethod;
use JsonException;
use Psr\Http\Client\ClientExceptionInterface;
use Schedulin\Comments\Types\RetrieveCommentsResponse;
use Schedulin\Comments\Requests\DeleteCommentsRequest;
use Schedulin\Comments\Types\DeleteCommentsResponse;
use Schedulin\Comments\Requests\UpdateCommentsRequest;
use Schedulin\Comments\Types\UpdateCommentsResponse;
use Schedulin\Comments\Requests\ReplyCommentsRequest;
use Schedulin\Comments\Types\ReplyCommentsResponse;
use Schedulin\Comments\Requests\LikeCommentsRequest;
use Schedulin\Comments\Types\LikeCommentsResponse;
use Schedulin\Comments\Requests\HideCommentsRequest;
use Schedulin\Comments\Types\HideCommentsResponse;

class CommentsClient
{
    /**
     * @var array{
     *   baseUrl?: string,
     *   client?: ClientInterface,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     * } $options @phpstan-ignore-next-line Property is used in endpoint methods via HttpEndpointGenerator
     */
    private array $options;

    /**
     * @var RawClient $client
     */
    private RawClient $client;

    /**
     * @param RawClient $client
     * @param ?array{
     *   baseUrl?: string,
     *   client?: ClientInterface,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     * } $options
     */
    public function __construct(
        RawClient $client,
        ?array $options = null,
    ) {
        $this->client = $client;
        $this->options = $options ?? [];
    }

    /**
     * Comments on the workspace's Facebook, Instagram, Threads and YouTube accounts, the same ones the Community inbox shows. Newest first (by when Schedulin received them); page with `nextCursor` while `hasMore`. Use `needsReply=true` for comments still waiting on a reply, and `since` to fetch only what arrived after your last check. Deleted comments are left out. Each comment's `actions` says what its platform supports.
     *
     * Example:
     * ```php
     * $client->comments->list(
     *     new ListCommentsRequest([]),
     * );
     * ```
     *
     * @param ListCommentsRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?ListCommentsResponse
     * @throws SchedulinException
     * @throws SchedulinApiException
     */
    public function list(ListCommentsRequest $request = new ListCommentsRequest(), ?array $options = null): ?ListCommentsResponse
    {
        $options = array_merge($this->options, $options ?? []);
        $query = [];
        if ($request->socialAccountIds != null) {
            $query['socialAccountIds'] = $request->socialAccountIds;
        }
        if ($request->platforms != null) {
            $query['platforms'] = $request->platforms;
        }
        if ($request->postId != null) {
            $query['postId'] = $request->postId;
        }
        if ($request->needsReply != null) {
            $query['needsReply'] = $request->needsReply;
        }
        if ($request->unread != null) {
            $query['unread'] = $request->unread;
        }
        if ($request->triageStatus != null) {
            $query['triageStatus'] = $request->triageStatus;
        }
        if ($request->since != null) {
            $query['since'] = $request->since;
        }
        if ($request->cursor != null) {
            $query['cursor'] = $request->cursor;
        }
        if ($request->limit != null) {
            $query['limit'] = $request->limit;
        }
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "v0/comments",
                    method: HttpMethod::GET,
                    query: $query,
                ),
                $options,
            );
            $statusCode = $response->getStatusCode();
            if ($statusCode >= 200 && $statusCode < 400) {
                $json = $response->getBody()->getContents();
                if (empty($json)) {
                    return null;
                }
                return ListCommentsResponse::fromJson($json);
            }
        } catch (JsonException $e) {
            throw new SchedulinException(message: "Failed to deserialize response: {$e->getMessage()}", previous: $e);
        } catch (ClientExceptionInterface $e) {
            throw new SchedulinException(message: $e->getMessage(), previous: $e);
        }
        throw new SchedulinApiException(
            message: 'API request failed',
            statusCode: $statusCode,
            body: $response->getBody()->getContents(),
        );
    }

    /**
     * Example:
     * ```php
     * $client->comments->retrieve(
     *     'id',
     * );
     * ```
     *
     * @param string $id
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?RetrieveCommentsResponse
     * @throws SchedulinException
     * @throws SchedulinApiException
     */
    public function retrieve(string $id, ?array $options = null): ?RetrieveCommentsResponse
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "v0/comments/{$id}",
                    method: HttpMethod::GET,
                ),
                $options,
            );
            $statusCode = $response->getStatusCode();
            if ($statusCode >= 200 && $statusCode < 400) {
                $json = $response->getBody()->getContents();
                if (empty($json)) {
                    return null;
                }
                return RetrieveCommentsResponse::fromJson($json);
            }
        } catch (JsonException $e) {
            throw new SchedulinException(message: "Failed to deserialize response: {$e->getMessage()}", previous: $e);
        } catch (ClientExceptionInterface $e) {
            throw new SchedulinException(message: $e->getMessage(), previous: $e);
        }
        throw new SchedulinApiException(
            message: 'API request failed',
            statusCode: $statusCode,
            body: $response->getBody()->getContents(),
        );
    }

    /**
     * Deletes the comment on the platform. Supported on Facebook and Instagram; on Threads, hide it instead. Returns the comment with `status: REMOVED`.
     *
     * Example:
     * ```php
     * $client->comments->delete(
     *     'id',
     *     new DeleteCommentsRequest([]),
     * );
     * ```
     *
     * @param string $id
     * @param DeleteCommentsRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?DeleteCommentsResponse
     * @throws SchedulinException
     * @throws SchedulinApiException
     */
    public function delete(string $id, DeleteCommentsRequest $request = new DeleteCommentsRequest(), ?array $options = null): ?DeleteCommentsResponse
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "v0/comments/{$id}",
                    method: HttpMethod::DELETE,
                    body: $request,
                ),
                $options,
            );
            $statusCode = $response->getStatusCode();
            if ($statusCode >= 200 && $statusCode < 400) {
                $json = $response->getBody()->getContents();
                if (empty($json)) {
                    return null;
                }
                return DeleteCommentsResponse::fromJson($json);
            }
        } catch (JsonException $e) {
            throw new SchedulinException(message: "Failed to deserialize response: {$e->getMessage()}", previous: $e);
        } catch (ClientExceptionInterface $e) {
            throw new SchedulinException(message: $e->getMessage(), previous: $e);
        }
        throw new SchedulinApiException(
            message: 'API request failed',
            statusCode: $statusCode,
            body: $response->getBody()->getContents(),
        );
    }

    /**
     * Updates the comment in Schedulin's inbox only; nothing changes on the platform. Set `triageStatus: DONE` once a comment is handled so it drops out of your team's open queue.
     *
     * Example:
     * ```php
     * $client->comments->update(
     *     'id',
     *     new UpdateCommentsRequest([]),
     * );
     * ```
     *
     * @param string $id
     * @param UpdateCommentsRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?UpdateCommentsResponse
     * @throws SchedulinException
     * @throws SchedulinApiException
     */
    public function update(string $id, UpdateCommentsRequest $request = new UpdateCommentsRequest(), ?array $options = null): ?UpdateCommentsResponse
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "v0/comments/{$id}",
                    method: HttpMethod::PATCH,
                    body: $request,
                ),
                $options,
            );
            $statusCode = $response->getStatusCode();
            if ($statusCode >= 200 && $statusCode < 400) {
                $json = $response->getBody()->getContents();
                if (empty($json)) {
                    return null;
                }
                return UpdateCommentsResponse::fromJson($json);
            }
        } catch (JsonException $e) {
            throw new SchedulinException(message: "Failed to deserialize response: {$e->getMessage()}", previous: $e);
        } catch (ClientExceptionInterface $e) {
            throw new SchedulinException(message: $e->getMessage(), previous: $e);
        }
        throw new SchedulinApiException(
            message: 'API request failed',
            statusCode: $statusCode,
            body: $response->getBody()->getContents(),
        );
    }

    /**
     * Posts a public reply from the connected account and returns it. Supported on Facebook, Instagram, Threads and YouTube. On YouTube a reply to a reply goes to the top-level comment's thread.
     *
     * Example:
     * ```php
     * $client->comments->reply(
     *     'id',
     *     new ReplyCommentsRequest([
     *         'message' => 'message',
     *     ]),
     * );
     * ```
     *
     * @param string $id
     * @param ReplyCommentsRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?ReplyCommentsResponse
     * @throws SchedulinException
     * @throws SchedulinApiException
     */
    public function reply(string $id, ReplyCommentsRequest $request, ?array $options = null): ?ReplyCommentsResponse
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "v0/comments/{$id}/replies",
                    method: HttpMethod::POST,
                    body: $request,
                ),
                $options,
            );
            $statusCode = $response->getStatusCode();
            if ($statusCode >= 200 && $statusCode < 400) {
                $json = $response->getBody()->getContents();
                if (empty($json)) {
                    return null;
                }
                return ReplyCommentsResponse::fromJson($json);
            }
        } catch (JsonException $e) {
            throw new SchedulinException(message: "Failed to deserialize response: {$e->getMessage()}", previous: $e);
        } catch (ClientExceptionInterface $e) {
            throw new SchedulinException(message: $e->getMessage(), previous: $e);
        }
        throw new SchedulinApiException(
            message: 'API request failed',
            statusCode: $statusCode,
            body: $response->getBody()->getContents(),
        );
    }

    /**
     * Likes the comment as the connected account, or removes the like with `liked: false`. Facebook only: Instagram, Threads and YouTube don't let apps like comments.
     *
     * Example:
     * ```php
     * $client->comments->like(
     *     'id',
     *     new LikeCommentsRequest([]),
     * );
     * ```
     *
     * @param string $id
     * @param LikeCommentsRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?LikeCommentsResponse
     * @throws SchedulinException
     * @throws SchedulinApiException
     */
    public function like(string $id, LikeCommentsRequest $request = new LikeCommentsRequest(), ?array $options = null): ?LikeCommentsResponse
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "v0/comments/{$id}/like",
                    method: HttpMethod::POST,
                    body: $request,
                ),
                $options,
            );
            $statusCode = $response->getStatusCode();
            if ($statusCode >= 200 && $statusCode < 400) {
                $json = $response->getBody()->getContents();
                if (empty($json)) {
                    return null;
                }
                return LikeCommentsResponse::fromJson($json);
            }
        } catch (JsonException $e) {
            throw new SchedulinException(message: "Failed to deserialize response: {$e->getMessage()}", previous: $e);
        } catch (ClientExceptionInterface $e) {
            throw new SchedulinException(message: $e->getMessage(), previous: $e);
        }
        throw new SchedulinApiException(
            message: 'API request failed',
            statusCode: $statusCode,
            body: $response->getBody()->getContents(),
        );
    }

    /**
     * Hides the comment from everyone except its author, or unhides it with `hidden: false`. Supported on Facebook, Instagram and Threads.
     *
     * Example:
     * ```php
     * $client->comments->hide(
     *     'id',
     *     new HideCommentsRequest([]),
     * );
     * ```
     *
     * @param string $id
     * @param HideCommentsRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?HideCommentsResponse
     * @throws SchedulinException
     * @throws SchedulinApiException
     */
    public function hide(string $id, HideCommentsRequest $request = new HideCommentsRequest(), ?array $options = null): ?HideCommentsResponse
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "v0/comments/{$id}/hide",
                    method: HttpMethod::POST,
                    body: $request,
                ),
                $options,
            );
            $statusCode = $response->getStatusCode();
            if ($statusCode >= 200 && $statusCode < 400) {
                $json = $response->getBody()->getContents();
                if (empty($json)) {
                    return null;
                }
                return HideCommentsResponse::fromJson($json);
            }
        } catch (JsonException $e) {
            throw new SchedulinException(message: "Failed to deserialize response: {$e->getMessage()}", previous: $e);
        } catch (ClientExceptionInterface $e) {
            throw new SchedulinException(message: $e->getMessage(), previous: $e);
        }
        throw new SchedulinApiException(
            message: 'API request failed',
            statusCode: $statusCode,
            body: $response->getBody()->getContents(),
        );
    }
}
