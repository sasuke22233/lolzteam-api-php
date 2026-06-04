<?php

declare(strict_types=1);

namespace Lolzteam\Market;

use Lolzteam\Core\AbstractApiClient;
use Lolzteam\Core\ClientOptions;
use Lolzteam\Market\Api\AccountManagingApi;
use Lolzteam\Market\Api\AccountPublishingApi;
use Lolzteam\Market\Api\AccountPurchasingApi;
use Lolzteam\Market\Api\AccountsListApi;
use Lolzteam\Market\Api\AccountsManagingApi;
use Lolzteam\Market\Api\BatchRequestsApi;
use Lolzteam\Market\Api\CartApi;
use Lolzteam\Market\Api\CategoriesApi;
use Lolzteam\Market\Api\CategorySearchApi;
use Lolzteam\Market\Api\CustomDiscountsApi;
use Lolzteam\Market\Api\IMAPApi;
use Lolzteam\Market\Api\InvoicesApi;
use Lolzteam\Market\Api\PaymentsApi;
use Lolzteam\Market\Api\ProfileApi;
use Lolzteam\Market\Api\ProxyApi;

final class MarketClient extends AbstractApiClient
{
    public function __construct(?ClientOptions $options = null)
    {
        parent::__construct($options ?? new ClientOptions(), Configuration::class);
    }

    public function accountManaging(): AccountManagingApi
    {
        return $this->api(AccountManagingApi::class);
    }

    public function accountPublishing(): AccountPublishingApi
    {
        return $this->api(AccountPublishingApi::class);
    }

    public function accountPurchasing(): AccountPurchasingApi
    {
        return $this->api(AccountPurchasingApi::class);
    }

    public function accountsList(): AccountsListApi
    {
        return $this->api(AccountsListApi::class);
    }

    public function accountsManaging(): AccountsManagingApi
    {
        return $this->api(AccountsManagingApi::class);
    }

    public function batchRequests(): BatchRequestsApi
    {
        return $this->api(BatchRequestsApi::class);
    }

    public function cart(): CartApi
    {
        return $this->api(CartApi::class);
    }

    public function categories(): CategoriesApi
    {
        return $this->api(CategoriesApi::class);
    }

    public function categorySearch(): CategorySearchApi
    {
        return $this->api(CategorySearchApi::class);
    }

    public function customDiscounts(): CustomDiscountsApi
    {
        return $this->api(CustomDiscountsApi::class);
    }

    public function imap(): IMAPApi
    {
        return $this->api(IMAPApi::class);
    }

    public function invoices(): InvoicesApi
    {
        return $this->api(InvoicesApi::class);
    }

    public function payments(): PaymentsApi
    {
        return $this->api(PaymentsApi::class);
    }

    public function profile(): ProfileApi
    {
        return $this->api(ProfileApi::class);
    }

    public function proxy(): ProxyApi
    {
        return $this->api(ProxyApi::class);
    }
}
