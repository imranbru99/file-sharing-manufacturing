<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\FileSharingManufacturingRecord;
use App\Models\FileSharingManufacturingParty;
use App\Models\FileSharingManufacturingCash;
use App\Models\FileSharingManufacturingCrew;
use App\Models\FileSharingManufacturingSupply;
use App\Models\FileSharingManufacturingDiary;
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
                'name' => 'Umberhouse Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+4400000197',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@file-sharing-manufacturing.test'],
            [
                'name' => 'Elena Vogel Umberhouse',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+44000001971',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@file-sharing-manufacturing.test'],
            [
                'name' => 'Jonas Novak Umberhouse',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+44000001972',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Umberhouse',
            'legal_name' => 'Umberhouse File Sharing Manufacturing',
            'tagline' => 'File Sharing Manufacturing in London',
            'brand_color' => '#7c2d12',
            'logo_path' => 'brand/logo.svg',
            'country' => 'United Kingdom',
            'city' => 'London',
            'currency' => 'GBP',
            'address' => '297 High Street, London, United Kingdom',
            'timezone' => 'Europe/London',
            'locale' => 'en_GB',
            'company_phone' => '+4400000197',
            'company_email' => 'hello@file-sharing-manufacturing.test',
            'whatsapp' => '4400000197',
            'service_area' => 'London, United Kingdom',
            'tax_name' => 'VAT',
            'tax_rate' => '20',
            'invoice_prefix' => 'UMBE-0197',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                FileSharingManufacturingRecord::query()->updateOrCreate(
            ['work_order_no' => 'File Sharing Manufacturing record 1 · Elena Vogel Umberhouse · Umberhouse'],
            [
                'work_order_no' => 'File Sharing Manufacturing record 1 · Elena Vogel Umberhouse · Umberhouse',
                'batch_code' => 'London Batch 1',
                'qty_good' => 19,
                'reference_code' => 'London Reference 1',
                'tax_amount' => 3783.00,
                'source_name' => 'Elena Vogel Umberhouse'
            ]
        );
        FileSharingManufacturingRecord::query()->updateOrCreate(
            ['work_order_no' => 'File Sharing Manufacturing record 2 · Jonas Novak Umberhouse · Umberhouse'],
            [
                'work_order_no' => 'File Sharing Manufacturing record 2 · Jonas Novak Umberhouse · Umberhouse',
                'batch_code' => 'London Batch 2',
                'qty_good' => 24,
                'reference_code' => 'London Reference 2',
                'tax_amount' => 3807.00,
                'source_name' => 'Jonas Novak Umberhouse'
            ]
        );
        FileSharingManufacturingRecord::query()->updateOrCreate(
            ['work_order_no' => 'File Sharing Manufacturing record 3 · Ines Vogel Umberhouse · Umberhouse'],
            [
                'work_order_no' => 'File Sharing Manufacturing record 3 · Ines Vogel Umberhouse · Umberhouse',
                'batch_code' => 'London Batch 3',
                'qty_good' => 29,
                'reference_code' => 'London Reference 3',
                'tax_amount' => 3831.00,
                'source_name' => 'Ines Vogel Umberhouse'
            ]
        );
        FileSharingManufacturingRecord::query()->updateOrCreate(
            ['work_order_no' => 'File Sharing Manufacturing record 4 · Hugo Novak Umberhouse · Umberhouse'],
            [
                'work_order_no' => 'File Sharing Manufacturing record 4 · Hugo Novak Umberhouse · Umberhouse',
                'batch_code' => 'London Batch 4',
                'qty_good' => 34,
                'reference_code' => 'London Reference 4',
                'tax_amount' => 3855.00,
                'source_name' => 'Hugo Novak Umberhouse'
            ]
        );
        FileSharingManufacturingParty::query()->updateOrCreate(
            ['account_name' => 'File Sharing Manufacturing party 1 · Greta Vogel Umberhouse · Umberhouse'],
            [
                'account_name' => 'File Sharing Manufacturing party 1 · Greta Vogel Umberhouse · Umberhouse',
                'contact_name' => 'Greta Vogel Umberhouse',
                'city_name' => 'Greta Vogel Umberhouse',
                'owner_name' => 'Greta Vogel Umberhouse',
                'window_start' => '2026-12-09 08:15:00',
                'window_end' => '2026-12-09 08:15:00'
            ]
        );
        FileSharingManufacturingParty::query()->updateOrCreate(
            ['account_name' => 'File Sharing Manufacturing party 2 · Luca Novak Umberhouse · Umberhouse'],
            [
                'account_name' => 'File Sharing Manufacturing party 2 · Luca Novak Umberhouse · Umberhouse',
                'contact_name' => 'Luca Novak Umberhouse',
                'city_name' => 'Luca Novak Umberhouse',
                'owner_name' => 'Luca Novak Umberhouse',
                'window_start' => '2026-12-10 09:15:00',
                'window_end' => '2026-12-10 09:15:00'
            ]
        );
        FileSharingManufacturingParty::query()->updateOrCreate(
            ['account_name' => 'File Sharing Manufacturing party 3 · Freya Vogel Umberhouse · Umberhouse'],
            [
                'account_name' => 'File Sharing Manufacturing party 3 · Freya Vogel Umberhouse · Umberhouse',
                'contact_name' => 'Freya Vogel Umberhouse',
                'city_name' => 'Freya Vogel Umberhouse',
                'owner_name' => 'Freya Vogel Umberhouse',
                'window_start' => '2026-12-11 10:15:00',
                'window_end' => '2026-12-11 10:15:00'
            ]
        );
        FileSharingManufacturingParty::query()->updateOrCreate(
            ['account_name' => 'File Sharing Manufacturing party 4 · Mateo Novak Umberhouse · Umberhouse'],
            [
                'account_name' => 'File Sharing Manufacturing party 4 · Mateo Novak Umberhouse · Umberhouse',
                'contact_name' => 'Mateo Novak Umberhouse',
                'city_name' => 'Mateo Novak Umberhouse',
                'owner_name' => 'Mateo Novak Umberhouse',
                'window_start' => '2026-12-12 11:15:00',
                'window_end' => '2026-12-12 11:15:00'
            ]
        );
        FileSharingManufacturingCash::query()->updateOrCreate(
            ['payer_name' => 'File Sharing Manufacturing cash 1 · Clara Vogel Umberhouse · Umberhouse'],
            [
                'payer_name' => 'File Sharing Manufacturing cash 1 · Clara Vogel Umberhouse · Umberhouse',
                'issued_on' => '2026-12-09',
                'method_name' => 'cash',
                'money_state' => 'draft',
                'reference_code' => 'London Reference 1',
                'currency_code' => 'London Currency 1'
            ]
        );
        FileSharingManufacturingCash::query()->updateOrCreate(
            ['payer_name' => 'File Sharing Manufacturing cash 2 · Soren Novak Umberhouse · Umberhouse'],
            [
                'payer_name' => 'File Sharing Manufacturing cash 2 · Soren Novak Umberhouse · Umberhouse',
                'issued_on' => '2026-12-10',
                'method_name' => 'card',
                'money_state' => 'sent',
                'reference_code' => 'London Reference 2',
                'currency_code' => 'London Currency 2'
            ]
        );
        FileSharingManufacturingCash::query()->updateOrCreate(
            ['payer_name' => 'File Sharing Manufacturing cash 3 · Petra Vogel Umberhouse · Umberhouse'],
            [
                'payer_name' => 'File Sharing Manufacturing cash 3 · Petra Vogel Umberhouse · Umberhouse',
                'issued_on' => '2026-12-11',
                'method_name' => 'transfer',
                'money_state' => 'partial',
                'reference_code' => 'London Reference 3',
                'currency_code' => 'London Currency 3'
            ]
        );
        FileSharingManufacturingCash::query()->updateOrCreate(
            ['payer_name' => 'File Sharing Manufacturing cash 4 · Nolan Novak Umberhouse · Umberhouse'],
            [
                'payer_name' => 'File Sharing Manufacturing cash 4 · Nolan Novak Umberhouse · Umberhouse',
                'issued_on' => '2026-12-12',
                'method_name' => 'credit',
                'money_state' => 'paid',
                'reference_code' => 'London Reference 4',
                'currency_code' => 'London Currency 4'
            ]
        );
        FileSharingManufacturingCrew::query()->updateOrCreate(
            ['role_title' => 'File Sharing Manufacturing crew 1 · Elena Vogel Umberhouse · Umberhouse'],
            [
                'role_title' => 'File Sharing Manufacturing crew 1 · Elena Vogel Umberhouse · Umberhouse',
                'hourly_rate' => 3816.00,
                'phone_no' => 'London Phone 1',
                'hired_on' => '2026-12-09',
                'hours_week' => 19,
                'emergency_name' => 'Elena Vogel Umberhouse'
            ]
        );
        FileSharingManufacturingCrew::query()->updateOrCreate(
            ['role_title' => 'File Sharing Manufacturing crew 2 · Jonas Novak Umberhouse · Umberhouse'],
            [
                'role_title' => 'File Sharing Manufacturing crew 2 · Jonas Novak Umberhouse · Umberhouse',
                'hourly_rate' => 3840.00,
                'phone_no' => 'London Phone 2',
                'hired_on' => '2026-12-10',
                'hours_week' => 24,
                'emergency_name' => 'Jonas Novak Umberhouse'
            ]
        );
        FileSharingManufacturingCrew::query()->updateOrCreate(
            ['role_title' => 'File Sharing Manufacturing crew 3 · Ines Vogel Umberhouse · Umberhouse'],
            [
                'role_title' => 'File Sharing Manufacturing crew 3 · Ines Vogel Umberhouse · Umberhouse',
                'hourly_rate' => 3864.00,
                'phone_no' => 'London Phone 3',
                'hired_on' => '2026-12-11',
                'hours_week' => 29,
                'emergency_name' => 'Ines Vogel Umberhouse'
            ]
        );
        FileSharingManufacturingCrew::query()->updateOrCreate(
            ['role_title' => 'File Sharing Manufacturing crew 4 · Hugo Novak Umberhouse · Umberhouse'],
            [
                'role_title' => 'File Sharing Manufacturing crew 4 · Hugo Novak Umberhouse · Umberhouse',
                'hourly_rate' => 3888.00,
                'phone_no' => 'London Phone 4',
                'hired_on' => '2026-12-12',
                'hours_week' => 34,
                'emergency_name' => 'Hugo Novak Umberhouse'
            ]
        );
        FileSharingManufacturingSupply::query()->updateOrCreate(
            ['item_name' => 'File Sharing Manufacturing supply 1 · Greta Vogel Umberhouse · Umberhouse'],
            [
                'item_name' => 'File Sharing Manufacturing supply 1 · Greta Vogel Umberhouse · Umberhouse',
                'pack_qty' => 19,
                'last_cost' => 3827.00,
                'min_order' => 19,
                'quality_ok' => true,
                'currency_code' => 'London Currency 1'
            ]
        );
        FileSharingManufacturingSupply::query()->updateOrCreate(
            ['item_name' => 'File Sharing Manufacturing supply 2 · Luca Novak Umberhouse · Umberhouse'],
            [
                'item_name' => 'File Sharing Manufacturing supply 2 · Luca Novak Umberhouse · Umberhouse',
                'pack_qty' => 24,
                'last_cost' => 3851.00,
                'min_order' => 24,
                'quality_ok' => false,
                'currency_code' => 'London Currency 2'
            ]
        );
        FileSharingManufacturingSupply::query()->updateOrCreate(
            ['item_name' => 'File Sharing Manufacturing supply 3 · Freya Vogel Umberhouse · Umberhouse'],
            [
                'item_name' => 'File Sharing Manufacturing supply 3 · Freya Vogel Umberhouse · Umberhouse',
                'pack_qty' => 29,
                'last_cost' => 3875.00,
                'min_order' => 29,
                'quality_ok' => true,
                'currency_code' => 'London Currency 3'
            ]
        );
        FileSharingManufacturingSupply::query()->updateOrCreate(
            ['item_name' => 'File Sharing Manufacturing supply 4 · Mateo Novak Umberhouse · Umberhouse'],
            [
                'item_name' => 'File Sharing Manufacturing supply 4 · Mateo Novak Umberhouse · Umberhouse',
                'pack_qty' => 34,
                'last_cost' => 3899.00,
                'min_order' => 34,
                'quality_ok' => false,
                'currency_code' => 'London Currency 4'
            ]
        );
        FileSharingManufacturingDiary::query()->updateOrCreate(
            ['owner_name' => 'File Sharing Manufacturing diary 1 · Clara Vogel Umberhouse · Umberhouse'],
            [
                'owner_name' => 'File Sharing Manufacturing diary 1 · Clara Vogel Umberhouse · Umberhouse',
                'follow_up_on' => '2026-12-09',
                'attachment_ref' => 'London File reference 1',
                'cost_impact' => 3838.00,
                'public_flag' => true,
                'happened_on' => '2026-12-09'
            ]
        );
        FileSharingManufacturingDiary::query()->updateOrCreate(
            ['owner_name' => 'File Sharing Manufacturing diary 2 · Soren Novak Umberhouse · Umberhouse'],
            [
                'owner_name' => 'File Sharing Manufacturing diary 2 · Soren Novak Umberhouse · Umberhouse',
                'follow_up_on' => '2026-12-10',
                'attachment_ref' => 'London File reference 2',
                'cost_impact' => 3862.00,
                'public_flag' => false,
                'happened_on' => '2026-12-10'
            ]
        );
        FileSharingManufacturingDiary::query()->updateOrCreate(
            ['owner_name' => 'File Sharing Manufacturing diary 3 · Petra Vogel Umberhouse · Umberhouse'],
            [
                'owner_name' => 'File Sharing Manufacturing diary 3 · Petra Vogel Umberhouse · Umberhouse',
                'follow_up_on' => '2026-12-11',
                'attachment_ref' => 'London File reference 3',
                'cost_impact' => 3886.00,
                'public_flag' => true,
                'happened_on' => '2026-12-11'
            ]
        );
        FileSharingManufacturingDiary::query()->updateOrCreate(
            ['owner_name' => 'File Sharing Manufacturing diary 4 · Nolan Novak Umberhouse · Umberhouse'],
            [
                'owner_name' => 'File Sharing Manufacturing diary 4 · Nolan Novak Umberhouse · Umberhouse',
                'follow_up_on' => '2026-12-12',
                'attachment_ref' => 'London File reference 4',
                'cost_impact' => 3910.00,
                'public_flag' => false,
                'happened_on' => '2026-12-12'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'file-sharing-manufacturing-open'],
            [
                'title' => 'How Umberhouse opens File Sharing Manufacturing',
                'excerpt' => 'Open Umberhouse when the plant in London needs File Sharing Manufacturing handled beside payroll, vendors, and the week\'s cash.',
                'body' => 'Umberhouse in London runs File Sharing Manufacturing from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'file-sharing-manufacturing-monday'],
            [
                'title' => 'File Sharing Manufacturing Monday checklist',
                'category' => 'manufacturing',
                'body' => 'Open File Sharing Manufacturing, then Money · Umberhouse, then Diary · Umberhouse. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
