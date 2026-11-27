<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create("transaction_logs", function (Blueprint $table) {
            $table->uuid("id")->primary();
            $table
                ->foreignUuid("wallet_id")
                ->constrained("wallets")
                ->restrictOnDelete();
            $table->enum("type", ["deposit", "withdraw"])->default("deposit");
            $table->decimal("amount", 18, 2);
            $table->decimal("balance_before", 18, 2);
            $table->decimal("balance_after", 18, 2);
            $table->timestamps();

            $table->index(["wallet_id", "created_at"]);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists("transaction_logs");
    }
};
