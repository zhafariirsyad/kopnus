<?php

namespace App\Repositories;

use App\Models\Member;
use App\Models\TransactionLog;
use App\Models\Wallet;
use App\Repositories\Interface\WalletRepositoryInterface;

class WalletRepository implements WalletRepositoryInterface
{
    public function findMember(string $memberId): Member
    {
        return Member::findOrFail($memberId);
    }

    public function findMemberForLockUpdate(string $memberId): Member
    {
        return Member::query()
            ->where("id", $memberId)
            ->lockForUpdate()
            ->firstOrFail();
    }

    public function findWallet(string $memberId): Wallet
    {
        return Wallet::query()->where("member_id", $memberId)->firstOrFail();
    }

    public function findWalletForLockUpdate(string $memberId): Wallet
    {
        return Wallet::query()
            ->where("member_id", $memberId)
            ->lockForUpdate()
            ->firstOrFail();
    }

    public function updateMemberBalance(Wallet $wallet, string $balance): void
    {
        $wallet->update([
            "balance" => $balance,
        ]);
    }

    public function createTransactionLog(
        Wallet $wallet,
        array $data,
    ): TransactionLog {
        return $wallet->transactions()->create($data);
    }
}
