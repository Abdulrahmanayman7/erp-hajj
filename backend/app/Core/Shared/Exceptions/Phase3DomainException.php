<?php

namespace App\Core\Shared\Exceptions;

use App\Core\Shared\ApiResponse;
use Exception;
use Illuminate\Http\JsonResponse;

final class Phase3DomainException extends Exception
{
    /**
     * @param  array<string, array<int, string>>  $errors
     */
    public function __construct(
        string $message,
        public readonly string $errorCode,
        public readonly int $status,
        public readonly array $errors = [],
    ) {
        parent::__construct($message);
    }

    public static function idempotencyKeyRequired(): self
    {
        return new self('مفتاح عدم التكرار مطلوب.', 'IDEMPOTENCY_KEY_REQUIRED', 400);
    }

    public static function idempotencyKeyConflict(): self
    {
        return new self('تعارض مفتاح عدم التكرار.', 'IDEMPOTENCY_KEY_CONFLICT', 409);
    }

    public static function featureFlagUnknown(): self
    {
        return new self('علم التفعيل غير معروف.', 'NOT_FOUND', 404);
    }

    public function render(): JsonResponse
    {
        return ApiResponse::error(
            message: $this->getMessage(),
            code: $this->errorCode,
            errors: $this->errors,
            status: $this->status,
        );
    }
}
