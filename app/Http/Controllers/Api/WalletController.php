<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\TransactionRequest;
use App\Models\TransactionLog;
use App\Services\WalletService;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;

class WalletController extends Controller
{
    public function __construct(
        private readonly WalletService $walletService,
    ) {}

    public function getBalance(string $memberId): JsonResponse
    {
        try {
            $data = $this->walletService->getBalance($memberId);

            return response()->json(
                [
                    'success' => true,
                    'code' => Response::HTTP_OK,
                    'message' => 'Balance retrieved successfully.',
                    'data' => $data,
                ],
                Response::HTTP_OK,
            );
        } catch (ModelNotFoundException $e) {
            return response()->json(
                [
                    'success' => false,
                    'code' => Response::HTTP_NOT_FOUND,
                    'message' => 'Member or wallet not found.',
                    'errors' => [],
                ],
                Response::HTTP_NOT_FOUND,
            );
        } catch (HttpExceptionInterface $e) {
            return response()->json(
                [
                    'success' => false,
                    'code' => $e->getStatusCode(),
                    'message' => $e->getMessage(),
                    'errors' => [],
                ],
                $e->getStatusCode(),
            );
        }
    }

    public function deposit(
        TransactionRequest $request,
        string $memberId,
    ): JsonResponse {
        try {
            $transaction = $this->walletService->deposit(
                $memberId,
                (string) $request->validated('amount'),
            );

            return response()->json(
                [
                    'success' => true,
                    'code' => Response::HTTP_OK,
                    'message' => 'Deposit processed successfully.',
                    'data' => $this->transactionData($transaction),
                ],
                Response::HTTP_OK,
            );
        } catch (ValidationException $e) {
            return response()->json(
                [
                    'success' => false,
                    'code' => Response::HTTP_UNPROCESSABLE_ENTITY,
                    'message' => 'Validation failed.',
                    'errors' => $e->errors(),
                ],
                Response::HTTP_UNPROCESSABLE_ENTITY,
            );
        } catch (ModelNotFoundException $e) {
            return response()->json(
                [
                    'success' => false,
                    'code' => Response::HTTP_NOT_FOUND,
                    'message' => 'Member or wallet not found.',
                    'errors' => [],
                ],
                Response::HTTP_NOT_FOUND,
            );
        } catch (HttpExceptionInterface $e) {
            return response()->json(
                [
                    'success' => false,
                    'code' => $e->getStatusCode(),
                    'message' => $e->getMessage(),
                    'errors' => [],
                ],
                $e->getStatusCode(),
            );
        }
    }

    public function withdraw(
        TransactionRequest $request,
        string $memberId,
    ): JsonResponse {
        try {
            $transaction = $this->walletService->withdraw(
                $memberId,
                (string) $request->validated('amount'),
            );

            return response()->json(
                [
                    'success' => true,
                    'code' => Response::HTTP_OK,
                    'message' => 'Withdrawal processed successfully.',
                    'data' => $this->transactionData($transaction),
                ],
                Response::HTTP_OK,
            );
        } catch (ValidationException $e) {
            return response()->json(
                [
                    'success' => false,
                    'code' => Response::HTTP_UNPROCESSABLE_ENTITY,
                    'message' => 'Validation failed.',
                    'errors' => $e->errors(),
                ],
                Response::HTTP_UNPROCESSABLE_ENTITY,
            );
        } catch (ModelNotFoundException $e) {
            return response()->json(
                [
                    'success' => false,
                    'code' => Response::HTTP_NOT_FOUND,
                    'message' => 'Member or wallet not found.',
                    'errors' => [],
                ],
                Response::HTTP_NOT_FOUND,
            );
        } catch (HttpExceptionInterface $e) {
            return response()->json(
                [
                    'success' => false,
                    'code' => $e->getStatusCode(),
                    'message' => $e->getMessage(),
                    'errors' => [],
                ],
                $e->getStatusCode(),
            );
        }
    }

    private function transactionData(TransactionLog $transaction): array
    {
        return [
            'transaction_id' => $transaction->id,
            'type' => $transaction->type,
            'amount' => $transaction->amount,
            'balance_before' => $transaction->balance_before,
            'balance_after' => $transaction->balance_after,
            'created_at' => $transaction->created_at?->toIso8601String(),
        ];
    }
}
