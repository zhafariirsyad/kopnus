<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Table("transaction_logs")]
#[Fillable(["wallet_id", "type", "amount", "balance_before", "balance_after"])]
class TransactionLog extends Model
{
    use HasUuids;

    protected function casts(): array
    {
        return [
            "amount" => "decimal:2",
            "balance_before" => "decimal:2",
            "balance_after" => "decimal:2",
        ];
    }

    public function wallet(): BelongsTo
    {
        return $this->belongsTo(Wallet::class);
    }
}
