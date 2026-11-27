<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

#
#[Table("members")]
#[Fillable(["member_code", "name", "email", "status"])]
class Member extends Model
{
    use HasUuids;

    public function wallet(): HasOne
    {
        return $this->hasOne(Wallet::class);
    }

    public function isActive(): bool
    {
        return $this->status === "active";
    }
}
