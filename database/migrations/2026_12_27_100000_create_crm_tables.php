<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('settings', function (Blueprint $table) {
            $table->string('name', 40)->primary();
            $table->text('value')->nullable();
        });

        // Dernier numero attribue, par serie et par annee (ex. INV-2027).
        Schema::create('counters', function (Blueprint $table) {
            $table->string('name', 40)->primary();
            $table->unsignedInteger('value')->default(0);
        });

        Schema::create('clients', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('contact')->nullable();
            $table->string('phone', 40)->nullable();
            $table->string('email')->nullable();
            $table->string('trn', 20)->nullable();
            $table->string('area')->nullable();
            $table->string('address', 500)->nullable();
            $table->string('locale', 5)->default('en');
            $table->text('note')->nullable();
            $table->timestamps();
        });

        Schema::table('leads', function (Blueprint $table) {
            $table->foreignId('client_id')->nullable()->after('id')->constrained()->nullOnDelete();
        });

        $amounts = function (Blueprint $table) {
            $table->json('items');
            $table->decimal('discount', 12, 2)->default(0);
            $table->decimal('vat_rate', 5, 2)->default(0);
            $table->decimal('subtotal', 12, 2)->default(0);
            $table->decimal('vat', 12, 2)->default(0);
            $table->decimal('total', 12, 2)->default(0);
            $table->text('note')->nullable();
            $table->timestamps();
        };

        Schema::create('quotes', function (Blueprint $table) use ($amounts) {
            $table->id();
            $table->string('number', 30)->unique();
            $table->foreignId('client_id')->constrained()->restrictOnDelete();
            $table->foreignId('lead_id')->nullable()->constrained()->nullOnDelete();
            $table->string('title');
            $table->string('status', 20)->default('draft')->index();
            $table->date('issued_on');
            $table->date('valid_until');
            $amounts($table);
        });

        Schema::create('invoices', function (Blueprint $table) use ($amounts) {
            $table->id();
            $table->string('number', 30)->nullable()->unique();
            $table->foreignId('client_id')->constrained()->restrictOnDelete();
            $table->foreignId('quote_id')->nullable()->constrained()->restrictOnDelete();
            $table->string('title');
            $table->string('status', 20)->default('draft')->index();
            $table->date('issued_on')->nullable();
            $table->date('due_on')->nullable()->index();
            $table->decimal('paid', 12, 2)->default(0);
            $table->json('snapshot')->nullable();
            $amounts($table);
        });

        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('invoice_id')->constrained()->restrictOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->date('paid_on')->index();
            $table->decimal('amount', 12, 2);
            $table->string('method', 20);
            $table->string('reference')->nullable();
            $table->timestamps();
        });

        Schema::create('appointments', function (Blueprint $table) {
            $table->id();
            $table->uuid('uid')->unique();
            $table->foreignId('client_id')->nullable()->constrained()->restrictOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('title');
            $table->string('type', 20)->default('visit');
            $table->string('status', 20)->default('planned')->index();
            $table->dateTime('starts_at')->index();
            $table->dateTime('ends_at');
            $table->string('address', 500)->nullable();
            $table->text('note')->nullable();
            $table->dateTime('synced_at')->nullable();
            $table->string('sync_error', 300)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        foreach (['appointments', 'payments', 'invoices', 'quotes'] as $table) {
            Schema::dropIfExists($table);
        }
        Schema::table('leads', fn (Blueprint $table) => $table->dropConstrainedForeignId('client_id'));
        foreach (['clients', 'counters', 'settings'] as $table) {
            Schema::dropIfExists($table);
        }
    }
};
