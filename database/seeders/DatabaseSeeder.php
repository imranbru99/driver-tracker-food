<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\DriverTrackerFoodRecord;
use App\Models\DriverTrackerFoodParty;
use App\Models\DriverTrackerFoodCash;
use App\Models\DriverTrackerFoodCrew;
use App\Models\DriverTrackerFoodSupply;
use App\Models\DriverTrackerFoodDiary;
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
                'name' => 'Crowndesk Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+8600000129',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@driver-tracker-food.test'],
            [
                'name' => 'Hana Wong Crowndesk',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+86000001291',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@driver-tracker-food.test'],
            [
                'name' => 'Kenji Chen Crowndesk',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+86000001292',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Crowndesk',
            'legal_name' => 'Crowndesk Driver Tracker Food',
            'tagline' => 'Driver Tracker Food in Shanghai',
            'brand_color' => '#6d28d9',
            'logo_path' => 'brand/logo.svg',
            'country' => 'China',
            'city' => 'Shanghai',
            'currency' => 'CNY',
            'address' => '229 Nanjing Road, Shanghai, China',
            'timezone' => 'Asia/Shanghai',
            'locale' => 'zh_CN',
            'company_phone' => '+8600000129',
            'company_email' => 'hello@driver-tracker-food.test',
            'whatsapp' => '8600000129',
            'service_area' => 'Shanghai, China',
            'tax_name' => 'VAT',
            'tax_rate' => '13',
            'invoice_prefix' => 'CROW-0129',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                DriverTrackerFoodRecord::query()->updateOrCreate(
            ['ticket_no' => 'Driver Tracker Food record 1 · Hana Wong Crowndesk · Crowndesk'],
            [
                'ticket_no' => 'Driver Tracker Food record 1 · Hana Wong Crowndesk · Crowndesk',
                'table_code' => 'Shanghai Table 1',
                'cover_count' => 41,
                'handler_name' => 'Hana Wong Crowndesk',
                'condition_note' => 'Driver Tracker Food record 1 · Hana Wong Crowndesk · Crowndesk is a restaurant row for Crowndesk in Shanghai, China. The amount on this row is 2491.00 CNY. It belongs on the Driver Tracker Food book and is not reused by another application.',
                'sequence_no' => 41
            ]
        );
        DriverTrackerFoodRecord::query()->updateOrCreate(
            ['ticket_no' => 'Driver Tracker Food record 2 · Kenji Chen Crowndesk · Crowndesk'],
            [
                'ticket_no' => 'Driver Tracker Food record 2 · Kenji Chen Crowndesk · Crowndesk',
                'table_code' => 'Shanghai Table 2',
                'cover_count' => 46,
                'handler_name' => 'Kenji Chen Crowndesk',
                'condition_note' => 'Driver Tracker Food record 2 · Kenji Chen Crowndesk · Crowndesk is a restaurant row for Crowndesk in Shanghai, China. The amount on this row is 2515.00 CNY. It belongs on the Driver Tracker Food book and is not reused by another application.',
                'sequence_no' => 46
            ]
        );
        DriverTrackerFoodRecord::query()->updateOrCreate(
            ['ticket_no' => 'Driver Tracker Food record 3 · Mei Wong Crowndesk · Crowndesk'],
            [
                'ticket_no' => 'Driver Tracker Food record 3 · Mei Wong Crowndesk · Crowndesk',
                'table_code' => 'Shanghai Table 3',
                'cover_count' => 51,
                'handler_name' => 'Mei Wong Crowndesk',
                'condition_note' => 'Driver Tracker Food record 3 · Mei Wong Crowndesk · Crowndesk is a restaurant row for Crowndesk in Shanghai, China. The amount on this row is 2539.00 CNY. It belongs on the Driver Tracker Food book and is not reused by another application.',
                'sequence_no' => 51
            ]
        );
        DriverTrackerFoodRecord::query()->updateOrCreate(
            ['ticket_no' => 'Driver Tracker Food record 4 · Sora Chen Crowndesk · Crowndesk'],
            [
                'ticket_no' => 'Driver Tracker Food record 4 · Sora Chen Crowndesk · Crowndesk',
                'table_code' => 'Shanghai Table 4',
                'cover_count' => 56,
                'handler_name' => 'Sora Chen Crowndesk',
                'condition_note' => 'Driver Tracker Food record 4 · Sora Chen Crowndesk · Crowndesk is a restaurant row for Crowndesk in Shanghai, China. The amount on this row is 2563.00 CNY. It belongs on the Driver Tracker Food book and is not reused by another application.',
                'sequence_no' => 56
            ]
        );
        DriverTrackerFoodParty::query()->updateOrCreate(
            ['guest_name' => 'Driver Tracker Food party 1 · Minh Wong Crowndesk · Crowndesk'],
            [
                'guest_name' => 'Driver Tracker Food party 1 · Minh Wong Crowndesk · Crowndesk',
                'favourite_dish' => 'Shanghai Favourite dish 1',
                'cover_count' => 41,
                'account_name' => 'Minh Wong Crowndesk',
                'credit_ok' => true,
                'location_name' => 'Minh Wong Crowndesk'
            ]
        );
        DriverTrackerFoodParty::query()->updateOrCreate(
            ['guest_name' => 'Driver Tracker Food party 2 · Aya Chen Crowndesk · Crowndesk'],
            [
                'guest_name' => 'Driver Tracker Food party 2 · Aya Chen Crowndesk · Crowndesk',
                'favourite_dish' => 'Shanghai Favourite dish 2',
                'cover_count' => 46,
                'account_name' => 'Aya Chen Crowndesk',
                'credit_ok' => false,
                'location_name' => 'Aya Chen Crowndesk'
            ]
        );
        DriverTrackerFoodParty::query()->updateOrCreate(
            ['guest_name' => 'Driver Tracker Food party 3 · Wei Wong Crowndesk · Crowndesk'],
            [
                'guest_name' => 'Driver Tracker Food party 3 · Wei Wong Crowndesk · Crowndesk',
                'favourite_dish' => 'Shanghai Favourite dish 3',
                'cover_count' => 51,
                'account_name' => 'Wei Wong Crowndesk',
                'credit_ok' => true,
                'location_name' => 'Wei Wong Crowndesk'
            ]
        );
        DriverTrackerFoodParty::query()->updateOrCreate(
            ['guest_name' => 'Driver Tracker Food party 4 · Haruto Chen Crowndesk · Crowndesk'],
            [
                'guest_name' => 'Driver Tracker Food party 4 · Haruto Chen Crowndesk · Crowndesk',
                'favourite_dish' => 'Shanghai Favourite dish 4',
                'cover_count' => 56,
                'account_name' => 'Haruto Chen Crowndesk',
                'credit_ok' => false,
                'location_name' => 'Haruto Chen Crowndesk'
            ]
        );
        DriverTrackerFoodCash::query()->updateOrCreate(
            ['money_title' => 'Driver Tracker Food cash 1 · Linh Wong Crowndesk · Crowndesk'],
            [
                'money_title' => 'Driver Tracker Food cash 1 · Linh Wong Crowndesk · Crowndesk',
                'net_amount' => 2513.00,
                'method_name' => 'cash',
                'reference_code' => 'Shanghai Reference 1',
                'chase_on' => '2026-12-22',
                'late_fee' => 2513.00
            ]
        );
        DriverTrackerFoodCash::query()->updateOrCreate(
            ['money_title' => 'Driver Tracker Food cash 2 · Jiwoo Chen Crowndesk · Crowndesk'],
            [
                'money_title' => 'Driver Tracker Food cash 2 · Jiwoo Chen Crowndesk · Crowndesk',
                'net_amount' => 2537.00,
                'method_name' => 'card',
                'reference_code' => 'Shanghai Reference 2',
                'chase_on' => '2026-12-23',
                'late_fee' => 2537.00
            ]
        );
        DriverTrackerFoodCash::query()->updateOrCreate(
            ['money_title' => 'Driver Tracker Food cash 3 · An Wong Crowndesk · Crowndesk'],
            [
                'money_title' => 'Driver Tracker Food cash 3 · An Wong Crowndesk · Crowndesk',
                'net_amount' => 2561.00,
                'method_name' => 'transfer',
                'reference_code' => 'Shanghai Reference 3',
                'chase_on' => '2026-12-24',
                'late_fee' => 2561.00
            ]
        );
        DriverTrackerFoodCash::query()->updateOrCreate(
            ['money_title' => 'Driver Tracker Food cash 4 · Riku Chen Crowndesk · Crowndesk'],
            [
                'money_title' => 'Driver Tracker Food cash 4 · Riku Chen Crowndesk · Crowndesk',
                'net_amount' => 2585.00,
                'method_name' => 'credit',
                'reference_code' => 'Shanghai Reference 4',
                'chase_on' => '2026-12-25',
                'late_fee' => 2585.00
            ]
        );
        DriverTrackerFoodCrew::query()->updateOrCreate(
            ['crew_name' => 'Driver Tracker Food crew 1 · Hana Wong Crowndesk · Crowndesk'],
            [
                'crew_name' => 'Driver Tracker Food crew 1 · Hana Wong Crowndesk · Crowndesk',
                'hired_on' => '2026-12-22',
                'hours_week' => 41,
                'station_name' => 'Hana Wong Crowndesk',
                'skill_name' => 'Hana Wong Crowndesk',
                'review_on' => '2026-12-22'
            ]
        );
        DriverTrackerFoodCrew::query()->updateOrCreate(
            ['crew_name' => 'Driver Tracker Food crew 2 · Kenji Chen Crowndesk · Crowndesk'],
            [
                'crew_name' => 'Driver Tracker Food crew 2 · Kenji Chen Crowndesk · Crowndesk',
                'hired_on' => '2026-12-23',
                'hours_week' => 46,
                'station_name' => 'Kenji Chen Crowndesk',
                'skill_name' => 'Kenji Chen Crowndesk',
                'review_on' => '2026-12-23'
            ]
        );
        DriverTrackerFoodCrew::query()->updateOrCreate(
            ['crew_name' => 'Driver Tracker Food crew 3 · Mei Wong Crowndesk · Crowndesk'],
            [
                'crew_name' => 'Driver Tracker Food crew 3 · Mei Wong Crowndesk · Crowndesk',
                'hired_on' => '2026-12-24',
                'hours_week' => 51,
                'station_name' => 'Mei Wong Crowndesk',
                'skill_name' => 'Mei Wong Crowndesk',
                'review_on' => '2026-12-24'
            ]
        );
        DriverTrackerFoodCrew::query()->updateOrCreate(
            ['crew_name' => 'Driver Tracker Food crew 4 · Sora Chen Crowndesk · Crowndesk'],
            [
                'crew_name' => 'Driver Tracker Food crew 4 · Sora Chen Crowndesk · Crowndesk',
                'hired_on' => '2026-12-25',
                'hours_week' => 56,
                'station_name' => 'Sora Chen Crowndesk',
                'skill_name' => 'Sora Chen Crowndesk',
                'review_on' => '2026-12-25'
            ]
        );
        DriverTrackerFoodSupply::query()->updateOrCreate(
            ['supplier_name' => 'Driver Tracker Food supply 1 · Minh Wong Crowndesk · Crowndesk'],
            [
                'supplier_name' => 'Driver Tracker Food supply 1 · Minh Wong Crowndesk · Crowndesk',
                'lead_days' => 41,
                'contact_name' => 'Minh Wong Crowndesk',
                'contract_until' => '2026-12-22',
                'warehouse_name' => 'Minh Wong Crowndesk',
                'supply_note' => 'Driver Tracker Food supply 1 · Minh Wong Crowndesk · Crowndesk is a restaurant row for Crowndesk in Shanghai, China. The amount on this row is 2535.00 CNY. It belongs on the Suppliers · Driver Tracker Food book and is not reused by another application.'
            ]
        );
        DriverTrackerFoodSupply::query()->updateOrCreate(
            ['supplier_name' => 'Driver Tracker Food supply 2 · Aya Chen Crowndesk · Crowndesk'],
            [
                'supplier_name' => 'Driver Tracker Food supply 2 · Aya Chen Crowndesk · Crowndesk',
                'lead_days' => 46,
                'contact_name' => 'Aya Chen Crowndesk',
                'contract_until' => '2026-12-23',
                'warehouse_name' => 'Aya Chen Crowndesk',
                'supply_note' => 'Driver Tracker Food supply 2 · Aya Chen Crowndesk · Crowndesk is a restaurant row for Crowndesk in Shanghai, China. The amount on this row is 2559.00 CNY. It belongs on the Suppliers · Driver Tracker Food book and is not reused by another application.'
            ]
        );
        DriverTrackerFoodSupply::query()->updateOrCreate(
            ['supplier_name' => 'Driver Tracker Food supply 3 · Wei Wong Crowndesk · Crowndesk'],
            [
                'supplier_name' => 'Driver Tracker Food supply 3 · Wei Wong Crowndesk · Crowndesk',
                'lead_days' => 51,
                'contact_name' => 'Wei Wong Crowndesk',
                'contract_until' => '2026-12-24',
                'warehouse_name' => 'Wei Wong Crowndesk',
                'supply_note' => 'Driver Tracker Food supply 3 · Wei Wong Crowndesk · Crowndesk is a restaurant row for Crowndesk in Shanghai, China. The amount on this row is 2583.00 CNY. It belongs on the Suppliers · Driver Tracker Food book and is not reused by another application.'
            ]
        );
        DriverTrackerFoodSupply::query()->updateOrCreate(
            ['supplier_name' => 'Driver Tracker Food supply 4 · Haruto Chen Crowndesk · Crowndesk'],
            [
                'supplier_name' => 'Driver Tracker Food supply 4 · Haruto Chen Crowndesk · Crowndesk',
                'lead_days' => 56,
                'contact_name' => 'Haruto Chen Crowndesk',
                'contract_until' => '2026-12-25',
                'warehouse_name' => 'Haruto Chen Crowndesk',
                'supply_note' => 'Driver Tracker Food supply 4 · Haruto Chen Crowndesk · Crowndesk is a restaurant row for Crowndesk in Shanghai, China. The amount on this row is 2607.00 CNY. It belongs on the Suppliers · Driver Tracker Food book and is not reused by another application.'
            ]
        );
        DriverTrackerFoodDiary::query()->updateOrCreate(
            ['entry_title' => 'Driver Tracker Food diary 1 · Linh Wong Crowndesk · Crowndesk'],
            [
                'entry_title' => 'Driver Tracker Food diary 1 · Linh Wong Crowndesk · Crowndesk',
                'closed_flag' => true,
                'severity' => 'info',
                'attachment_ref' => 'Shanghai File reference 1',
                'next_step' => 'Shanghai Next step 1',
                'diary_note' => 'Driver Tracker Food diary 1 · Linh Wong Crowndesk · Crowndesk is a restaurant row for Crowndesk in Shanghai, China. The amount on this row is 2546.00 CNY. It belongs on the Diary · Crowndesk book and is not reused by another application.'
            ]
        );
        DriverTrackerFoodDiary::query()->updateOrCreate(
            ['entry_title' => 'Driver Tracker Food diary 2 · Jiwoo Chen Crowndesk · Crowndesk'],
            [
                'entry_title' => 'Driver Tracker Food diary 2 · Jiwoo Chen Crowndesk · Crowndesk',
                'closed_flag' => false,
                'severity' => 'watch',
                'attachment_ref' => 'Shanghai File reference 2',
                'next_step' => 'Shanghai Next step 2',
                'diary_note' => 'Driver Tracker Food diary 2 · Jiwoo Chen Crowndesk · Crowndesk is a restaurant row for Crowndesk in Shanghai, China. The amount on this row is 2570.00 CNY. It belongs on the Diary · Crowndesk book and is not reused by another application.'
            ]
        );
        DriverTrackerFoodDiary::query()->updateOrCreate(
            ['entry_title' => 'Driver Tracker Food diary 3 · An Wong Crowndesk · Crowndesk'],
            [
                'entry_title' => 'Driver Tracker Food diary 3 · An Wong Crowndesk · Crowndesk',
                'closed_flag' => true,
                'severity' => 'act',
                'attachment_ref' => 'Shanghai File reference 3',
                'next_step' => 'Shanghai Next step 3',
                'diary_note' => 'Driver Tracker Food diary 3 · An Wong Crowndesk · Crowndesk is a restaurant row for Crowndesk in Shanghai, China. The amount on this row is 2594.00 CNY. It belongs on the Diary · Crowndesk book and is not reused by another application.'
            ]
        );
        DriverTrackerFoodDiary::query()->updateOrCreate(
            ['entry_title' => 'Driver Tracker Food diary 4 · Riku Chen Crowndesk · Crowndesk'],
            [
                'entry_title' => 'Driver Tracker Food diary 4 · Riku Chen Crowndesk · Crowndesk',
                'closed_flag' => false,
                'severity' => 'stop',
                'attachment_ref' => 'Shanghai File reference 4',
                'next_step' => 'Shanghai Next step 4',
                'diary_note' => 'Driver Tracker Food diary 4 · Riku Chen Crowndesk · Crowndesk is a restaurant row for Crowndesk in Shanghai, China. The amount on this row is 2618.00 CNY. It belongs on the Diary · Crowndesk book and is not reused by another application.'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'driver-tracker-food-open'],
            [
                'title' => 'How Crowndesk opens Driver Tracker Food',
                'excerpt' => 'Driver Tracker Food is the operating desk Crowndesk uses in Shanghai for restaurant work: customers, stock, money, and the people on the kitchen.',
                'body' => 'Crowndesk in Shanghai runs Driver Tracker Food from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'driver-tracker-food-monday'],
            [
                'title' => 'Driver Tracker Food Monday checklist',
                'category' => 'restaurant',
                'body' => 'Open Driver Tracker Food, then Money · Crowndesk, then Diary · Crowndesk. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
