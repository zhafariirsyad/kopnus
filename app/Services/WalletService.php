<?php

namespace App\Services;

use App\Models\TransactionLog;
use App\Repositories\Interface\WalletRepositoryInterface;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\HttpException;

class WalletService
{
    public function __construct(
        private readonly WalletRepositoryInterface $walletRepository,
    ) {}

    public function getBalance(string $memberId): array
    {
        $member = $this->walletRepository->findMember($memberId);
        if ($member->isActive() === false) {
            throw new HttpException(
                Response::HTTP_FORBIDDEN,
                "Member is not active.",
            );
        }

        $wallet = $this->walletRepository->findWallet($memberId);

        return [
            "member" => [
                "id" => $member->id,
                "code" => $member->member_code,
                "name" => $member->name,
            ],
            "balance" => $wallet->balance,
        ];
    }

    public function deposit(string $memberId, string $amount): TransactionLog
    {
        return $this->doTransaction($memberId, $amount, "deposit");
    }

    public function withdraw(string $memberId, string $amount): TransactionLog
    {
        return $this->doTransaction($memberId, $amount, "withdraw");
    }

    private function doTransaction(
        string $memberId,
        string $amount,
        string $transactionType,
    ): TransactionLog {
        return DB::transaction(function () use (
            $memberId,
            $amount,
            $transactionType,
        ) {
            // Lock member data to prevent concurrent updates
            $member = $this->walletRepository->findMemberForLockUpdate(
                $memberId,
            );
            if ($member->isActive() === false) {
                throw new HttpException(
                    Response::HTTP_FORBIDDEN,
                    "Member is not active.",
                );
            }

            // Lock the wallet balance to prevent concurrent updates
            $wallet = $this->walletRepository->findWalletForLockUpdate(
                $memberId,
            );

            $balanceBeforeUpdate = (string) $wallet->balance;

            if ($transactionType == "deposit") {
                $balanceAfterUpdate = bcadd($balanceBeforeUpdate, $amount, 2);
            } else {
                if (bccomp($balanceBeforeUpdate, $amount, 2) < 0) {
                    throw ValidationException::withMessages([
                        "amount" => ["Insufficient balance."],
                    ]);
                }

                $balanceAfterUpdate = bcsub($balanceBeforeUpdate, $amount, 2);
            }

            $this->walletRepository->updateMemberBalance(
                $wallet,
                $balanceAfterUpdate,
            );

            return $this->walletRepository->createTransactionLog($wallet, [
                "type" => $transactionType,
                "amount" => $amount,
                "balance_before" => $balanceBeforeUpdate,
                "balance_after" => $balanceAfterUpdate,
            ]);
        }, 2);
    }
}
