<?php

namespace App\Exceptions;

use RuntimeException;
use Throwable;

class MlServiceException extends RuntimeException
{
    /**
     * @param  array<string, mixed>  $payload
     */
    public function __construct(
        string $message,
        public readonly int $statusCode = 503,
        public readonly string $errorCode = 'ML_SERVICE_UNAVAILABLE',
        public readonly array $payload = [],
        ?Throwable $previous = null,
    ) {
        parent::__construct($message, $statusCode, $previous);
    }

    public function isOutOfCoverage(): bool
    {
        return $this->errorCode === 'OUT_OF_JABODETABEK_COVERAGE';
    }

    /**
     * @return array<string, mixed>
     */
    public function toResponseArray(): array
    {
        if ($this->payload !== []) {
            return $this->payload;
        }

        return [
            'ok' => false,
            'error_code' => $this->errorCode,
            'message' => $this->getMessage(),
        ];
    }
}
