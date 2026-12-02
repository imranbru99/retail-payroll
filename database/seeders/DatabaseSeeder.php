<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\RetailPayrollRecord;
use App\Models\RetailPayrollParty;
use App\Models\RetailPayrollCash;
use App\Models\RetailPayrollCrew;
use App\Models\RetailPayrollSupply;
use App\Models\RetailPayrollDiary;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['admin', 'manager', 'staff'] as $role) {
            Role::findOrCreate($role);
        }

        $owner = User::query()->updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Quarrylane Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+8400000043',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@retail-payroll.test'],
            [
                'name' => 'Hana Park Quarrylane',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+84000000431',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@retail-payroll.test'],
            [
                'name' => 'Kenji Kim Quarrylane',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+84000000432',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Quarrylane',
            'legal_name' => 'Quarrylane Retail Payroll',
            'tagline' => 'Retail Payroll in Hanoi',
            'brand_color' => '#b45309',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Vietnam',
            'city' => 'Hanoi',
            'currency' => 'VND',
            'address' => '143 Pho Hue, Hanoi, Vietnam',
            'timezone' => 'Asia/Ho_Chi_Minh',
            'locale' => 'vi_VN',
            'company_phone' => '+8400000043',
            'company_email' => 'hello@retail-payroll.test',
            'whatsapp' => '8400000043',
            'service_area' => 'Hanoi, Vietnam',
            'tax_name' => 'VAT',
            'tax_rate' => '10',
            'invoice_prefix' => 'QUAR-0043',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                RetailPayrollRecord::query()->updateOrCreate(
            ['pay_period' => 'Retail Payroll record 1 · Hana Park · Quarrylane'],
            [
                'pay_period' => 'Retail Payroll record 1 · Hana Park · Quarrylane',
                'worker_name' => 'Hana Park',
                'hours_worked' => 857.00,
                'deduction_amt' => 857.00,
                'sold_on' => '2026-12-17',
                'priority_band' => 'low'
            ]
        );
        RetailPayrollRecord::query()->updateOrCreate(
            ['pay_period' => 'Retail Payroll record 2 · Kenji Kim · Quarrylane'],
            [
                'pay_period' => 'Retail Payroll record 2 · Kenji Kim · Quarrylane',
                'worker_name' => 'Kenji Kim',
                'hours_worked' => 881.00,
                'deduction_amt' => 881.00,
                'sold_on' => '2026-12-18',
                'priority_band' => 'normal'
            ]
        );
        RetailPayrollRecord::query()->updateOrCreate(
            ['pay_period' => 'Retail Payroll record 3 · Mei Park · Quarrylane'],
            [
                'pay_period' => 'Retail Payroll record 3 · Mei Park · Quarrylane',
                'worker_name' => 'Mei Park',
                'hours_worked' => 905.00,
                'deduction_amt' => 905.00,
                'sold_on' => '2026-12-19',
                'priority_band' => 'high'
            ]
        );
        RetailPayrollRecord::query()->updateOrCreate(
            ['pay_period' => 'Retail Payroll record 4 · Sora Kim · Quarrylane'],
            [
                'pay_period' => 'Retail Payroll record 4 · Sora Kim · Quarrylane',
                'worker_name' => 'Sora Kim',
                'hours_worked' => 929.00,
                'deduction_amt' => 929.00,
                'sold_on' => '2026-12-20',
                'priority_band' => 'urgent'
            ]
        );
        RetailPayrollParty::query()->updateOrCreate(
            ['shopper_name' => 'Retail Payroll party 1 · Minh Park · Quarrylane'],
            [
                'shopper_name' => 'Retail Payroll party 1 · Minh Park · Quarrylane',
                'loyalty_code' => 'Hanoi Loyalty code 1',
                'visit_count' => 45,
                'preferred_aisle' => 'Hanoi Preferred aisle 1',
                'priority_band' => 'low',
                'handler_name' => 'Minh Park'
            ]
        );
        RetailPayrollParty::query()->updateOrCreate(
            ['shopper_name' => 'Retail Payroll party 2 · Aya Kim · Quarrylane'],
            [
                'shopper_name' => 'Retail Payroll party 2 · Aya Kim · Quarrylane',
                'loyalty_code' => 'Hanoi Loyalty code 2',
                'visit_count' => 50,
                'preferred_aisle' => 'Hanoi Preferred aisle 2',
                'priority_band' => 'normal',
                'handler_name' => 'Aya Kim'
            ]
        );
        RetailPayrollParty::query()->updateOrCreate(
            ['shopper_name' => 'Retail Payroll party 3 · Wei Park · Quarrylane'],
            [
                'shopper_name' => 'Retail Payroll party 3 · Wei Park · Quarrylane',
                'loyalty_code' => 'Hanoi Loyalty code 3',
                'visit_count' => 55,
                'preferred_aisle' => 'Hanoi Preferred aisle 3',
                'priority_band' => 'high',
                'handler_name' => 'Wei Park'
            ]
        );
        RetailPayrollParty::query()->updateOrCreate(
            ['shopper_name' => 'Retail Payroll party 4 · Haruto Kim · Quarrylane'],
            [
                'shopper_name' => 'Retail Payroll party 4 · Haruto Kim · Quarrylane',
                'loyalty_code' => 'Hanoi Loyalty code 4',
                'visit_count' => 60,
                'preferred_aisle' => 'Hanoi Preferred aisle 4',
                'priority_band' => 'urgent',
                'handler_name' => 'Haruto Kim'
            ]
        );
        RetailPayrollCash::query()->updateOrCreate(
            ['money_title' => 'Retail Payroll cash 1 · Linh Park · Quarrylane'],
            [
                'money_title' => 'Retail Payroll cash 1 · Linh Park · Quarrylane',
                'payer_name' => 'Linh Park',
                'reference_code' => 'Hanoi Reference 1',
                'receipt_sent' => true,
                'currency_code' => 'Hanoi Currency 1',
                'late_fee' => 879.00
            ]
        );
        RetailPayrollCash::query()->updateOrCreate(
            ['money_title' => 'Retail Payroll cash 2 · Jiwoo Kim · Quarrylane'],
            [
                'money_title' => 'Retail Payroll cash 2 · Jiwoo Kim · Quarrylane',
                'payer_name' => 'Jiwoo Kim',
                'reference_code' => 'Hanoi Reference 2',
                'receipt_sent' => false,
                'currency_code' => 'Hanoi Currency 2',
                'late_fee' => 903.00
            ]
        );
        RetailPayrollCash::query()->updateOrCreate(
            ['money_title' => 'Retail Payroll cash 3 · An Park · Quarrylane'],
            [
                'money_title' => 'Retail Payroll cash 3 · An Park · Quarrylane',
                'payer_name' => 'An Park',
                'reference_code' => 'Hanoi Reference 3',
                'receipt_sent' => true,
                'currency_code' => 'Hanoi Currency 3',
                'late_fee' => 927.00
            ]
        );
        RetailPayrollCash::query()->updateOrCreate(
            ['money_title' => 'Retail Payroll cash 4 · Riku Kim · Quarrylane'],
            [
                'money_title' => 'Retail Payroll cash 4 · Riku Kim · Quarrylane',
                'payer_name' => 'Riku Kim',
                'reference_code' => 'Hanoi Reference 4',
                'receipt_sent' => false,
                'currency_code' => 'Hanoi Currency 4',
                'late_fee' => 951.00
            ]
        );
        RetailPayrollCrew::query()->updateOrCreate(
            ['crew_name' => 'Retail Payroll crew 1 · Hana Park Quarrylane · Quarrylane'],
            [
                'crew_name' => 'Retail Payroll crew 1 · Hana Park Quarrylane · Quarrylane',
                'shift_name' => 'open',
                'hourly_rate' => 890.00,
                'hours_week' => 45,
                'active_crew' => true,
                'emergency_name' => 'Hana Park Quarrylane'
            ]
        );
        RetailPayrollCrew::query()->updateOrCreate(
            ['crew_name' => 'Retail Payroll crew 2 · Kenji Kim Quarrylane · Quarrylane'],
            [
                'crew_name' => 'Retail Payroll crew 2 · Kenji Kim Quarrylane · Quarrylane',
                'shift_name' => 'mid',
                'hourly_rate' => 914.00,
                'hours_week' => 50,
                'active_crew' => false,
                'emergency_name' => 'Kenji Kim Quarrylane'
            ]
        );
        RetailPayrollCrew::query()->updateOrCreate(
            ['crew_name' => 'Retail Payroll crew 3 · Mei Park Quarrylane · Quarrylane'],
            [
                'crew_name' => 'Retail Payroll crew 3 · Mei Park Quarrylane · Quarrylane',
                'shift_name' => 'close',
                'hourly_rate' => 938.00,
                'hours_week' => 55,
                'active_crew' => true,
                'emergency_name' => 'Mei Park Quarrylane'
            ]
        );
        RetailPayrollCrew::query()->updateOrCreate(
            ['crew_name' => 'Retail Payroll crew 4 · Sora Kim Quarrylane · Quarrylane'],
            [
                'crew_name' => 'Retail Payroll crew 4 · Sora Kim Quarrylane · Quarrylane',
                'shift_name' => 'night',
                'hourly_rate' => 962.00,
                'hours_week' => 60,
                'active_crew' => false,
                'emergency_name' => 'Sora Kim Quarrylane'
            ]
        );
        RetailPayrollSupply::query()->updateOrCreate(
            ['supplier_name' => 'Retail Payroll supply 1 · Minh Park Quarrylane · Quarrylane'],
            [
                'supplier_name' => 'Retail Payroll supply 1 · Minh Park Quarrylane · Quarrylane',
                'sku_code' => 'Hanoi Supplier SKU 1',
                'last_cost' => 901.00,
                'lead_days' => 45,
                'contact_name' => 'Minh Park Quarrylane',
                'min_order' => 45
            ]
        );
        RetailPayrollSupply::query()->updateOrCreate(
            ['supplier_name' => 'Retail Payroll supply 2 · Aya Kim Quarrylane · Quarrylane'],
            [
                'supplier_name' => 'Retail Payroll supply 2 · Aya Kim Quarrylane · Quarrylane',
                'sku_code' => 'Hanoi Supplier SKU 2',
                'last_cost' => 925.00,
                'lead_days' => 50,
                'contact_name' => 'Aya Kim Quarrylane',
                'min_order' => 50
            ]
        );
        RetailPayrollSupply::query()->updateOrCreate(
            ['supplier_name' => 'Retail Payroll supply 3 · Wei Park Quarrylane · Quarrylane'],
            [
                'supplier_name' => 'Retail Payroll supply 3 · Wei Park Quarrylane · Quarrylane',
                'sku_code' => 'Hanoi Supplier SKU 3',
                'last_cost' => 949.00,
                'lead_days' => 55,
                'contact_name' => 'Wei Park Quarrylane',
                'min_order' => 55
            ]
        );
        RetailPayrollSupply::query()->updateOrCreate(
            ['supplier_name' => 'Retail Payroll supply 4 · Haruto Kim Quarrylane · Quarrylane'],
            [
                'supplier_name' => 'Retail Payroll supply 4 · Haruto Kim Quarrylane · Quarrylane',
                'sku_code' => 'Hanoi Supplier SKU 4',
                'last_cost' => 973.00,
                'lead_days' => 60,
                'contact_name' => 'Haruto Kim Quarrylane',
                'min_order' => 60
            ]
        );
        RetailPayrollDiary::query()->updateOrCreate(
            ['entry_title' => 'Retail Payroll diary 1 · Linh Park Quarrylane · Quarrylane'],
            [
                'entry_title' => 'Retail Payroll diary 1 · Linh Park Quarrylane · Quarrylane',
                'happened_at' => '2026-12-17 08:15:00',
                'location_name' => 'Linh Park Quarrylane',
                'attachment_ref' => 'Hanoi File reference 1',
                'minutes_spent' => 45,
                'diary_note' => 'Retail Payroll diary 1 · Linh Park Quarrylane · Quarrylane is a retail row for Quarrylane in Hanoi, Vietnam. The amount on this row is 912.00 VND. It belongs on the Diary · Quarrylane book and is not reused by another application.'
            ]
        );
        RetailPayrollDiary::query()->updateOrCreate(
            ['entry_title' => 'Retail Payroll diary 2 · Jiwoo Kim Quarrylane · Quarrylane'],
            [
                'entry_title' => 'Retail Payroll diary 2 · Jiwoo Kim Quarrylane · Quarrylane',
                'happened_at' => '2026-12-18 09:15:00',
                'location_name' => 'Jiwoo Kim Quarrylane',
                'attachment_ref' => 'Hanoi File reference 2',
                'minutes_spent' => 50,
                'diary_note' => 'Retail Payroll diary 2 · Jiwoo Kim Quarrylane · Quarrylane is a retail row for Quarrylane in Hanoi, Vietnam. The amount on this row is 936.00 VND. It belongs on the Diary · Quarrylane book and is not reused by another application.'
            ]
        );
        RetailPayrollDiary::query()->updateOrCreate(
            ['entry_title' => 'Retail Payroll diary 3 · An Park Quarrylane · Quarrylane'],
            [
                'entry_title' => 'Retail Payroll diary 3 · An Park Quarrylane · Quarrylane',
                'happened_at' => '2026-12-19 10:15:00',
                'location_name' => 'An Park Quarrylane',
                'attachment_ref' => 'Hanoi File reference 3',
                'minutes_spent' => 55,
                'diary_note' => 'Retail Payroll diary 3 · An Park Quarrylane · Quarrylane is a retail row for Quarrylane in Hanoi, Vietnam. The amount on this row is 960.00 VND. It belongs on the Diary · Quarrylane book and is not reused by another application.'
            ]
        );
        RetailPayrollDiary::query()->updateOrCreate(
            ['entry_title' => 'Retail Payroll diary 4 · Riku Kim Quarrylane · Quarrylane'],
            [
                'entry_title' => 'Retail Payroll diary 4 · Riku Kim Quarrylane · Quarrylane',
                'happened_at' => '2026-12-20 11:15:00',
                'location_name' => 'Riku Kim Quarrylane',
                'attachment_ref' => 'Hanoi File reference 4',
                'minutes_spent' => 60,
                'diary_note' => 'Retail Payroll diary 4 · Riku Kim Quarrylane · Quarrylane is a retail row for Quarrylane in Hanoi, Vietnam. The amount on this row is 984.00 VND. It belongs on the Diary · Quarrylane book and is not reused by another application.'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'retail-payroll-open'],
            [
                'title' => 'How Quarrylane opens Retail Payroll',
                'excerpt' => 'Quarrylane keeps Retail Payroll on one screen so a retail team in Hanoi can see jobs, stock, and cash together.',
                'body' => 'Quarrylane in Hanoi runs Retail Payroll from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'retail-payroll-monday'],
            [
                'title' => 'Retail Payroll Monday checklist',
                'category' => 'retail',
                'body' => 'Open Retail Payroll, then Money · Quarrylane, then Diary · Quarrylane. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
