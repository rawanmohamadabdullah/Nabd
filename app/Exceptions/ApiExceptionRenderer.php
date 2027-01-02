<?php

namespace App\Exceptions;

use App\Http\Responses\ApiResponse;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;
use Throwable;

class ApiExceptionRenderer
{
    /**
     * Returns null to let Laravel render the exception (dashboard pages).
     */
    public function __invoke(Throwable $exception, Request $request): ?JsonResponse
    {
        if (! $request->is('api/*') && ! $request->expectsJson()) {
            return null;
        }

        return match (true) {
            $exception instanceof HttpResponseException => null,
            $exception instanceof ValidationException => ApiResponse::error(
                'البيانات المدخلة غير صحيحة.',
                422,
                ['errors' => $exception->errors()],
            ),
            $exception instanceof BusinessRuleException => ApiResponse::error(
                $exception->getMessage(),
                422,
                $exception->data,
            ),
            $exception instanceof InvalidCredentialsException => ApiResponse::error($exception->getMessage(), 401),
            $exception instanceof AuthenticationException => ApiResponse::error('يجب تسجيل الدخول أولاً.', 401),
            $exception instanceof HttpExceptionInterface => ApiResponse::error(
                $this->messageFor($exception->getStatusCode()),
                $exception->getStatusCode(),
                headers: $exception->getHeaders(),
            ),
            default => ApiResponse::error($this->messageFor(500), 500),
        };
    }

    private function messageFor(int $status): string
    {
        return match ($status) {
            401 => 'يجب تسجيل الدخول أولاً.',
            403 => 'لا تملك صلاحية تنفيذ هذه العملية.',
            404 => 'العنصر المطلوب غير موجود.',
            405 => 'طريقة الطلب غير مسموحة.',
            429 => 'محاولات كثيرة، يرجى المحاولة لاحقاً.',
            500 => 'حدث خطأ في الخادم.',
            default => 'تعذر تنفيذ الطلب.',
        };
    }
}
