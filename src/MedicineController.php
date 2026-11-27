<?php

declare(strict_types=1);

namespace App;

use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Handles HTTP requests for the /api/medicines endpoints.
 */
class MedicineController
{
    public function __construct(private readonly MedicineRepository $repository)
    {
    }

    public function handle(Request $request): JsonResponse
    {
        $method = $request->getMethod();
        $path = rtrim($request->getPathInfo(), '/') ?: '/';

        if ($method !== Request::METHOD_GET) {
            return $this->jsonError('Method Not Allowed', Response::HTTP_METHOD_NOT_ALLOWED);
        }

        if ($path === '/api/medicines') {
            $category = $request->query->get('category');
            $medicines = $this->repository->findAll($category !== null ? (string) $category : null);

            return $this->json([
                'count' => count($medicines),
                'data' => $medicines,
            ]);
        }

        if (preg_match('#^/api/medicines/(\d+)$#', $path, $matches) === 1) {
            $id = (int) $matches[1];
            $medicine = $this->repository->findById($id);

            if ($medicine === null) {
                return $this->jsonError("Medicine with ID {$id} not found", Response::HTTP_NOT_FOUND);
            }

            return $this->json(['data' => $medicine]);
        }

        return $this->jsonError('Endpoint not found', Response::HTTP_NOT_FOUND);
    }

    /**
     * @param array<string, mixed> $payload
     */
    private function json(array $payload, int $status = Response::HTTP_OK): JsonResponse
    {
        $response = new JsonResponse($payload, $status);
        $response->setEncodingOptions(JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);

        return $response;
    }

    private function jsonError(string $message, int $status): JsonResponse
    {
        return $this->json(['error' => $message], $status);
    }
}
