# Fasterize PHP SDK

A PHP SDK client for the [Fasterize](https://www.fasterize.com) API.

> **Work in progress:** the SDK is not feature-complete. Not all routes/methods are implemented yet, but what exists is already usable.

## Install

Requires PHP 8.3+.

```
composer require afu-dev/fasterize-sdk
```

## Usage

```php
use AFU\FasterizeSdk\Sdk;

$sdk = new Sdk("customer_id", "api_key");

// Disable all targets
foreach ($sdk->targets()->getAll() as $target) {
    $target["enabled"] = false;
    $sdk->targets()->put($target["id"], $target);
}

// Purge the whole cache
$sdk->cachePurge()->purgeAll();

// Read the traffic limiter settings
$settings = $sdk->trafficLimiter()->get();
```
