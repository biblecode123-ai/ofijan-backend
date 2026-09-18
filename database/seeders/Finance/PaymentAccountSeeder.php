<?php

namespace Database\Seeders\Finance;

use App\Models\PaymentAccount;
use Illuminate\Database\Seeder;

class PaymentAccountSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $accounts = [
            [
                'name' => 'CBE',
                'account_number' => '1000180359064',
                'account_holder_name' => 'Kebede Guta',
                'bank_name' => 'Commercial Bank of Ethiopia',
                'account_type' => 'bank',
                'qr_code' => null,
                'instructions' => 'Deposit at any CBE branch or use CBE mobile banking',
                'is_active' => true,
                'sort_order' => 1,
            ],
            [
                'name' => 'Telebirr',
                'account_number' => '0905180028',
                'account_holder_name' => 'Millon Isme',
                'bank_name' => 'Ethio Telecom',
                'account_type' => 'telebirr',
                'qr_code' => null,
                'instructions' => 'Pay using Telebirr app or USSD *994#',
                'is_active' => true,
                'sort_order' => 2,
            ],
        ];

        foreach ($accounts as $account) {
            PaymentAccount::firstOrCreate(
                [
                    'account_number' => $account['account_number'],
                    'account_type' => $account['account_type'],
                ],
                $account
            );
        }

        $this->command->info('Payment accounts seeded successfully.');
    }
}
