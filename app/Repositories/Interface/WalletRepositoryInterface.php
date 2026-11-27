<?php

namespace App\Repositories\Interface;

use App\Models\Member;
use App\Models\TransactionLog;
use App\Models\Wallet;

interface WalletRepositoryInterface
{
    public function findMember(string $memberId): Member;

    public function findMemberForLockUpdate(string $memberId): Member;

    public function findWallet(string $memberId): Wallet;

    public function findWalletForLockUpdate(string $memberId): Wallet;

    public function updateMemberBalance(Wallet $wallet, string $balance): void;

    public function createTransactionLog(
        Wallet $wallet,
        array $data,
    ): TransactionLog;
}
