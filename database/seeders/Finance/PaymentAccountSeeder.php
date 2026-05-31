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
                'name' => 'CBE Birr',
                'account_number' => '1000123456789',
                'bank_name' => 'Commercial Bank of Ethiopia',
                'account_type' => 'cbe_birr',
                'qr_code' => null,
                'instructions' => 'Pay using CBE Birr app or USSD *847#',
                'is_active' => true,
                'sort_order' => 1,
            ],
            [
                'name' => 'Telebirr',
                'account_number' => '251911234567',
                'bank_name' => 'Ethio Telecom',
                'account_type' => 'telebirr',
                'qr_code' => null,
                'instructions' => 'Pay using Telebirr app or USSD *994#',
                'is_active' => true,
                'sort_order' => 2,
            ],
            [
                'name' => 'Amole',
                'account_number' => '251911234567',
                'bank_name' => 'Bank of Abyssinia',
                'account_type' => 'amole',
                'qr_code' => null,
                'instructions' => 'Pay using Amole app',
                'is_active' => true,
                'sort_order' => 3,
            ],
            [
                'name' => 'CBE Bank Account',
                'account_number' => '1000123456789',
                'bank_name' => 'Commercial Bank of Ethiopia',
                'account_type' => 'bank',
                'qr_code' => null,
                'instructions' => 'Deposit at any CBE branch or use CBE mobile banking',
                'is_active' => true,
                'sort_order' => 4,
            ],
            [
                'name' => 'Awash Bank',
                'account_number' => '0123456789',
                'bank_name' => 'Awash Bank',
                'account_type' => 'bank',
                'qr_code' => null,
                'instructions' => 'Deposit at any Awash Bank branch',
                'is_active' => true,
                'sort_order' => 5,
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
