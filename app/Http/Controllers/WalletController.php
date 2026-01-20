<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreateWalletRequest;
use App\Services\WalletService;
use App\Http\Requests\FundWalletRequest;
use App\Http\Requests\WithdrawWalletRequest;
use App\Models\User;
use App\Models\Wallet;
use Illuminate\Http\JsonResponse;
use Exception;

class WalletController extends Controller
{
    protected $walletService;

    public function __construct(WalletService $walletService)
    {
        $this->walletService = $walletService;
    }

    /**
     * Create wallet for authenticated user
     */
    public function create(CreateWalletRequest $request): JsonResponse
    {
        try {
            $wallet = $this->walletService->createWallet($request->user_id);

            return response()->json([
                'success' => true,
                'data' => $wallet,
                'message' => 'Wallet created successfully'
            ], 201);

        } catch (Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 400);
        }
    }

    /**
     * Get wallet summary
     */
    public function summary(Wallet $wallet): JsonResponse
    {
        try {
            $summary = $this->walletService->getWalletSummary($wallet);

            return response()->json([
                'success' => true,
                'data' => $summary,
                'message' => 'Wallet summary retrieved successfully'
            ]);
        } catch (Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 404);
        }
    }

    /**
     * Fund wallet
     */
    public function fund(FundWalletRequest $request): JsonResponse
    {
        try {
            $transaction = $this->walletService->fundWallet(
                $request->wallet_id,
                $request->amount,
                $request->description
            );

            return response()->json([
                'success' => true,
                'data' => $transaction,
                'message' => 'Wallet funded successfully'
            ], 201);

        } catch (Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 400);
        }
    }

    /**
     * Withdraw from wallet
     */
    public function withdraw(WithdrawWalletRequest $request): JsonResponse
    {
        try {
            $transaction = $this->walletService->withdrawWallet(
                $request->wallet_id,
                $request->amount,
                $request->description
            );

            return response()->json([
                'success' => true,
                'data' => $transaction,
                'message' => 'Wallet withdrawal successful'
            ], 201);

        } catch (Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 400);
        }
    }

    /**
     * Delete wallet
     */
    public function delete(Wallet $wallet): JsonResponse
    {
        try {
            $this->walletService->deleteWallet($wallet);

            return response()->json([
                'success' => true,
                'message' => 'Wallet deleted successfully'
            ]);
        } catch (Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 400);
        }
    }
}
