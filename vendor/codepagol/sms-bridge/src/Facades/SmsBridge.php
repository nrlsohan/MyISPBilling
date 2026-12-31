<?php

declare(strict_types=1);

namespace Codepagol\SmsBridge\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * @method static \Codepagol\SmsBridge\Contracts\SmsGatewayInterface to(string|array $to)
 * @method static \Codepagol\SmsBridge\Contracts\SmsGatewayInterface message(string $message)
 * @method static mixed send(string|array|null $to = null, string|null $message = null)
 * @method static mixed queue(string|array|null $to = null, string|null $message = null)
 * 
 * @see \Codepagol\SmsBridge\SmsBridgeManager
 */
class SmsBridge extends Facade
{
    /**
     * Get the registered name of the component.
     *
     * @return string
     */
    protected static function getFacadeAccessor()
    {
        return 'sms-bridge';
    }
}
