<?php

declare(strict_types=1);

namespace Codepagol\SmsBridge\Gateways;

use Illuminate\Support\Facades\Log;

final class LogGateway extends AbstractGateway
{
    protected function validate(): void
    {
        parent::validate();

    }

    protected function processSend(): \Codepagol\SmsBridge\Response\SmsResponse
    {
        $payload = [
            'to' => $this->getRecipientsAsString(),
            'message' => $this->messageBody,
        ];

        Log::info('SmsBridge Log Driver:', $payload);

        return new \Codepagol\SmsBridge\Response\SmsResponse(
            true,
            'SMS logged successfully',
            ['data' => $payload]
        );
    }
}
