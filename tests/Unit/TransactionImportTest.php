<?php

use App\Models\Transaction;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;

use function Pest\Faker\fake;

uses(RefreshDatabase::class);

it('inserts data', function () {
    $user = User::factory()->create();

    (new \App\Imports\CdcTransactionsImport($user))
        ->import(base_path('tests/Fixtures/transactions.csv'));

    expect(\App\Models\Transaction::count())->toEqual(14);
});

it('removes old data before insert', function () {
    $user = User::factory()->create();

    Transaction::create([
        'user_id'         => $user->id,
        'platform'        => \App\Platform::CDC,
        'description'     => 'Card Cashback',
        'currency'        => 'CRO',
        'amount'          => fake()->randomFloat(2, -100, 100),
        'native_currency' => 'EUR',
        'native_amount'   => fake()->randomFloat(2, -100, 100),
        'kind'            => 'referral_card_cashback',
        'created_at'      => Carbon::parse('2021-12-20 15:00:24'),
    ]);

    (new \App\Imports\CdcTransactionsImport($user))
        ->import(base_path('tests/Fixtures/transactions.csv'));

    expect(\App\Models\Transaction::count())->toEqual(14);
});
