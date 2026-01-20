<?php

namespace App\Http\Controllers;

use App\Services\TransferService;
use App\Http\Requests\TransferWalletRequest;
use App\Models\Wallet;
use Illuminate\Http\JsonResponse;
use Exception;

class TransferController extends Controller
{
    protected $transferService;

    public function __construct(TransferService $transferService)
    {
        $this->transferService = $transferService;
    }

    /**
     * Initiate transfer
     */
    public function transfer(TransferWalletRequest $request): JsonResponse
    {
        try {
            $transfer = $this->transferService->initiateTransfer(
                $request->sender_wallet_id,
                $request->receiver_wallet_id,
                $request->amount,
                $request->description
            );

            return response()->json([
                'success' => true,
                'data' => $transfer,
                'message' => 'Transfer successful'
            ], 201);

        } catch (Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 400);
        }
    }

    /**
     * Get transfer by reference
     */
    public function show(string $reference): JsonResponse
    {
        try {
            $transfer = $this->transferService->getTransferByReference($reference);

            return response()->json([
                'success' => true,
                'data' => $transfer,
                'message' => 'Transfer retrieved successfully'
            ]);

        } catch (Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 404);
        }
    }

    /**
     * Get all transfers for a wallet
     */
    public function walletTransfers(Wallet $wallet): JsonResponse
    {
        try {
            $transfers = $this->transferService->getWalletTransfers($wallet);

            return response()->json([
                'success' => true,
                'data' => $transfers,
                'message' => 'Wallet transfers retrieved successfully'
            ]);

        } catch (Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 400);
        }
    }
}
