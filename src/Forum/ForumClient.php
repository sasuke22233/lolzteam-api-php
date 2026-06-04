<?php

declare(strict_types=1);

namespace Lolzteam\Forum;

use Lolzteam\Core\AbstractApiClient;
use Lolzteam\Core\ClientOptions;
use Lolzteam\Forum\Api\AssetsApi;
use Lolzteam\Forum\Api\AuthenticationApi;
use Lolzteam\Forum\Api\BatchRequestsApi;
use Lolzteam\Forum\Api\CategoriesApi;
use Lolzteam\Forum\Api\ChatboxApi;
use Lolzteam\Forum\Api\ContentTaggingApi;
use Lolzteam\Forum\Api\ConversationsApi;
use Lolzteam\Forum\Api\FormsApi;
use Lolzteam\Forum\Api\ForumsApi;
use Lolzteam\Forum\Api\LinkForumsApi;
use Lolzteam\Forum\Api\NotificationsApi;
use Lolzteam\Forum\Api\PagesApi;
use Lolzteam\Forum\Api\PostCommentsApi;
use Lolzteam\Forum\Api\PostsApi;
use Lolzteam\Forum\Api\ProfilePostCommentsApi;
use Lolzteam\Forum\Api\ProfilePostsApi;
use Lolzteam\Forum\Api\SearchingApi;
use Lolzteam\Forum\Api\ThreadsApi;
use Lolzteam\Forum\Api\UsersApi;

final class ForumClient extends AbstractApiClient
{
    public function __construct(?ClientOptions $options = null)
    {
        parent::__construct($options ?? new ClientOptions(), Configuration::class);
    }

    public function assets(): AssetsApi
    {
        return $this->api(AssetsApi::class);
    }

    public function authentication(): AuthenticationApi
    {
        return $this->api(AuthenticationApi::class);
    }

    public function batchRequests(): BatchRequestsApi
    {
        return $this->api(BatchRequestsApi::class);
    }

    public function categories(): CategoriesApi
    {
        return $this->api(CategoriesApi::class);
    }

    public function chatbox(): ChatboxApi
    {
        return $this->api(ChatboxApi::class);
    }

    public function contentTagging(): ContentTaggingApi
    {
        return $this->api(ContentTaggingApi::class);
    }

    public function conversations(): ConversationsApi
    {
        return $this->api(ConversationsApi::class);
    }

    public function forms(): FormsApi
    {
        return $this->api(FormsApi::class);
    }

    public function forums(): ForumsApi
    {
        return $this->api(ForumsApi::class);
    }

    public function linkForums(): LinkForumsApi
    {
        return $this->api(LinkForumsApi::class);
    }

    public function notifications(): NotificationsApi
    {
        return $this->api(NotificationsApi::class);
    }

    public function pages(): PagesApi
    {
        return $this->api(PagesApi::class);
    }

    public function postComments(): PostCommentsApi
    {
        return $this->api(PostCommentsApi::class);
    }

    public function posts(): PostsApi
    {
        return $this->api(PostsApi::class);
    }

    public function profilePostComments(): ProfilePostCommentsApi
    {
        return $this->api(ProfilePostCommentsApi::class);
    }

    public function profilePosts(): ProfilePostsApi
    {
        return $this->api(ProfilePostsApi::class);
    }

    public function searching(): SearchingApi
    {
        return $this->api(SearchingApi::class);
    }

    public function threads(): ThreadsApi
    {
        return $this->api(ThreadsApi::class);
    }

    public function users(): UsersApi
    {
        return $this->api(UsersApi::class);
    }
}
