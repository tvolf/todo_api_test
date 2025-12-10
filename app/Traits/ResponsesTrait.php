<?php

namespace App\Traits;

trait ResponsesTrait
{
    public function successResponse(): array
    {
        return ['status' => 'ok'];
    }

    public function errorResponse(string $errorMessage): array
    {
        return ['status' => 'error', 'message' => $errorMessage];
    }
}