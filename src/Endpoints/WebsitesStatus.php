<?php

declare(strict_types=1);

namespace AFU\FasterizeSdk\Endpoints;

use AFU\FasterizeSdk\Mediators\JsonResponseMediator;
use AFU\FasterizeSdk\Sdk;

final readonly class WebsitesStatus
{
    public function __construct(private Sdk $sdk)
    {
    }

    public function get(?string $domain = null): array
    {
        return JsonResponseMediator::getContent(
            $this->sdk->getHttpClient()->get($this->sdk->uri("/v2/configs/{:config_id}/status", [
                "domain" => $domain,
            ])),
        );
    }

    /**
     * @param list<"edge_seo"|"edge_speed"|"edge_watch"> $products
     */
    public function update(
        string $domain,
        array $products,
        bool $status,
        ?string $supportTicket = null,
        ?string $description = null,
    ): array {
        $body = array_filter(
            [
                "products" => $products,
                "status" => $status,
                "supportTicket" => $supportTicket,
                "description" => $description,
            ],
            static fn(mixed $value): bool => $value !== null,
        );

        return JsonResponseMediator::getContent(
            $this->sdk->getHttpClient()->post(
                $this->sdk->uri("/v2/configs/{:config_id}/status", ["domain" => $domain]),
                body: json_encode($body, JSON_THROW_ON_ERROR),
            ),
        );
    }
}
