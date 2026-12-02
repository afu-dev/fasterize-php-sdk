<?php

declare(strict_types=1);

namespace AFU\FasterizeSdk\Endpoints;

use AFU\FasterizeSdk\Mediators\JsonResponseMediator;
use AFU\FasterizeSdk\Sdk;

final readonly class Websites
{
    public function __construct(private Sdk $sdk)
    {
    }

    public function get(int $websiteId): array
    {
        return JsonResponseMediator::getContent(
            $this->sdk->getHttpClient()->get("/v2/websites/" . $websiteId),
        );
    }
}
