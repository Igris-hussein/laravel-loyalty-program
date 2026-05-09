<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTransactionRequest;
use App\Http\Resources\TransactionResource;
use App\Http\Responses\ApiResponse;
use App\Models\Transaction;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    public function store(StoreTransactionRequest $request): JsonResponse
    {
        $transaction = Transaction::query()->create([
            'user_id' => $request->user()->id,
            'amount' => $request->validated('amount'),
            'description' => $request->validated('description'),
        ]);

        return ApiResponse::success([
            'transaction' => new TransactionResource($transaction),
        ], 'Transaction recorded successfully', 201);
    }

    public function index(Request $request): JsonResponse
    {
        $paginator = $request->user()
            ->transactions()
            ->latest()
            ->paginate(15);

        return ApiResponse::success([
            'items' => TransactionResource::collection($paginator->items())->resolve(),
            'pagination' => [
                'current_page' => $paginator->currentPage(),
                'last_page' => $paginator->lastPage(),
                'per_page' => $paginator->perPage(),
                'total' => $paginator->total(),
            ],
        ]);
    }

    public function show(Request $request, Transaction $transaction): JsonResponse
    {
        if ($transaction->user_id !== $request->user()->id) {
            return ApiResponse::error('Resource not found.', 404);
        }

        return ApiResponse::success([
            'transaction' => new TransactionResource($transaction),
        ]);
    }
}
