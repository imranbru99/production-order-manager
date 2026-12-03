<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\ProductionOrderManagerRecord;
use App\Models\ProductionOrderManagerParty;
use App\Models\ProductionOrderManagerCash;
use App\Models\ProductionOrderManagerCrew;
use App\Models\ProductionOrderManagerSupply;
use App\Models\ProductionOrderManagerDiary;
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
                'name' => 'Northhouse Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+4400000151',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@production-order-manager.test'],
            [
                'name' => 'Elena Berg Northhouse',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+44000001511',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@production-order-manager.test'],
            [
                'name' => 'Jonas Rossi Northhouse',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+44000001512',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Northhouse',
            'legal_name' => 'Northhouse Production Order Manager',
            'tagline' => 'Production Order Manager in London',
            'brand_color' => '#b45309',
            'logo_path' => 'brand/logo.svg',
            'country' => 'United Kingdom',
            'city' => 'London',
            'currency' => 'GBP',
            'address' => '251 High Street, London, United Kingdom',
            'timezone' => 'Europe/London',
            'locale' => 'en_GB',
            'company_phone' => '+4400000151',
            'company_email' => 'hello@production-order-manager.test',
            'whatsapp' => '4400000151',
            'service_area' => 'London, United Kingdom',
            'tax_name' => 'VAT',
            'tax_rate' => '20',
            'invoice_prefix' => 'NORT-0151',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                ProductionOrderManagerRecord::query()->updateOrCreate(
            ['work_order_no' => 'Production Order Manager record 1 · Elena Berg Northhouse · Northhouse'],
            [
                'work_order_no' => 'Production Order Manager record 1 · Elena Berg Northhouse · Northhouse',
                'batch_code' => 'London Batch 1',
                'qty_good' => 63,
                'qty_scrap' => 63,
                'renewal_on' => '2026-12-17',
                'source_name' => 'Elena Berg Northhouse'
            ]
        );
        ProductionOrderManagerRecord::query()->updateOrCreate(
            ['work_order_no' => 'Production Order Manager record 2 · Jonas Rossi Northhouse · Northhouse'],
            [
                'work_order_no' => 'Production Order Manager record 2 · Jonas Rossi Northhouse · Northhouse',
                'batch_code' => 'London Batch 2',
                'qty_good' => 68,
                'qty_scrap' => 68,
                'renewal_on' => '2026-12-18',
                'source_name' => 'Jonas Rossi Northhouse'
            ]
        );
        ProductionOrderManagerRecord::query()->updateOrCreate(
            ['work_order_no' => 'Production Order Manager record 3 · Ines Berg Northhouse · Northhouse'],
            [
                'work_order_no' => 'Production Order Manager record 3 · Ines Berg Northhouse · Northhouse',
                'batch_code' => 'London Batch 3',
                'qty_good' => 73,
                'qty_scrap' => 73,
                'renewal_on' => '2026-12-19',
                'source_name' => 'Ines Berg Northhouse'
            ]
        );
        ProductionOrderManagerRecord::query()->updateOrCreate(
            ['work_order_no' => 'Production Order Manager record 4 · Hugo Rossi Northhouse · Northhouse'],
            [
                'work_order_no' => 'Production Order Manager record 4 · Hugo Rossi Northhouse · Northhouse',
                'batch_code' => 'London Batch 4',
                'qty_good' => 78,
                'qty_scrap' => 78,
                'renewal_on' => '2026-12-20',
                'source_name' => 'Hugo Rossi Northhouse'
            ]
        );
        ProductionOrderManagerParty::query()->updateOrCreate(
            ['account_name' => 'Production Order Manager party 1 · Greta Berg Northhouse · Northhouse'],
            [
                'account_name' => 'Production Order Manager party 1 · Greta Berg Northhouse · Northhouse',
                'contact_name' => 'Greta Berg Northhouse',
                'city_name' => 'Greta Berg Northhouse',
                'since_on' => '2026-12-17',
                'channel_name' => 'Greta Berg Northhouse',
                'money_amount' => 2920.00
            ]
        );
        ProductionOrderManagerParty::query()->updateOrCreate(
            ['account_name' => 'Production Order Manager party 2 · Luca Rossi Northhouse · Northhouse'],
            [
                'account_name' => 'Production Order Manager party 2 · Luca Rossi Northhouse · Northhouse',
                'contact_name' => 'Luca Rossi Northhouse',
                'city_name' => 'Luca Rossi Northhouse',
                'since_on' => '2026-12-18',
                'channel_name' => 'Luca Rossi Northhouse',
                'money_amount' => 2944.00
            ]
        );
        ProductionOrderManagerParty::query()->updateOrCreate(
            ['account_name' => 'Production Order Manager party 3 · Freya Berg Northhouse · Northhouse'],
            [
                'account_name' => 'Production Order Manager party 3 · Freya Berg Northhouse · Northhouse',
                'contact_name' => 'Freya Berg Northhouse',
                'city_name' => 'Freya Berg Northhouse',
                'since_on' => '2026-12-19',
                'channel_name' => 'Freya Berg Northhouse',
                'money_amount' => 2968.00
            ]
        );
        ProductionOrderManagerParty::query()->updateOrCreate(
            ['account_name' => 'Production Order Manager party 4 · Mateo Rossi Northhouse · Northhouse'],
            [
                'account_name' => 'Production Order Manager party 4 · Mateo Rossi Northhouse · Northhouse',
                'contact_name' => 'Mateo Rossi Northhouse',
                'city_name' => 'Mateo Rossi Northhouse',
                'since_on' => '2026-12-20',
                'channel_name' => 'Mateo Rossi Northhouse',
                'money_amount' => 2992.00
            ]
        );
        ProductionOrderManagerCash::query()->updateOrCreate(
            ['money_title' => 'Production Order Manager cash 1 · Clara Berg Northhouse · Northhouse'],
            [
                'money_title' => 'Production Order Manager cash 1 · Clara Berg Northhouse · Northhouse',
                'paid_amount' => 2931.00,
                'money_state' => 'draft',
                'reference_code' => 'London Reference 1',
                'receipt_sent' => true,
                'currency_code' => 'London Currency 1'
            ]
        );
        ProductionOrderManagerCash::query()->updateOrCreate(
            ['money_title' => 'Production Order Manager cash 2 · Soren Rossi Northhouse · Northhouse'],
            [
                'money_title' => 'Production Order Manager cash 2 · Soren Rossi Northhouse · Northhouse',
                'paid_amount' => 2955.00,
                'money_state' => 'sent',
                'reference_code' => 'London Reference 2',
                'receipt_sent' => false,
                'currency_code' => 'London Currency 2'
            ]
        );
        ProductionOrderManagerCash::query()->updateOrCreate(
            ['money_title' => 'Production Order Manager cash 3 · Petra Berg Northhouse · Northhouse'],
            [
                'money_title' => 'Production Order Manager cash 3 · Petra Berg Northhouse · Northhouse',
                'paid_amount' => 2979.00,
                'money_state' => 'partial',
                'reference_code' => 'London Reference 3',
                'receipt_sent' => true,
                'currency_code' => 'London Currency 3'
            ]
        );
        ProductionOrderManagerCash::query()->updateOrCreate(
            ['money_title' => 'Production Order Manager cash 4 · Nolan Rossi Northhouse · Northhouse'],
            [
                'money_title' => 'Production Order Manager cash 4 · Nolan Rossi Northhouse · Northhouse',
                'paid_amount' => 3003.00,
                'money_state' => 'paid',
                'reference_code' => 'London Reference 4',
                'receipt_sent' => false,
                'currency_code' => 'London Currency 4'
            ]
        );
        ProductionOrderManagerCrew::query()->updateOrCreate(
            ['crew_name' => 'Production Order Manager crew 1 · Elena Berg Northhouse · Northhouse'],
            [
                'crew_name' => 'Production Order Manager crew 1 · Elena Berg Northhouse · Northhouse',
                'active_crew' => true,
                'overtime_ok' => true,
                'badge_code' => 'London Badge 1',
                'crew_note' => 'Production Order Manager crew 1 · Elena Berg Northhouse · Northhouse is a manufacturing row for Northhouse in London, United Kingdom. The amount on this row is 2942.00 GBP. It belongs on the Crew · London book and is not reused by another application.',
                'language_name' => 'Elena Berg Northhouse'
            ]
        );
        ProductionOrderManagerCrew::query()->updateOrCreate(
            ['crew_name' => 'Production Order Manager crew 2 · Jonas Rossi Northhouse · Northhouse'],
            [
                'crew_name' => 'Production Order Manager crew 2 · Jonas Rossi Northhouse · Northhouse',
                'active_crew' => false,
                'overtime_ok' => false,
                'badge_code' => 'London Badge 2',
                'crew_note' => 'Production Order Manager crew 2 · Jonas Rossi Northhouse · Northhouse is a manufacturing row for Northhouse in London, United Kingdom. The amount on this row is 2966.00 GBP. It belongs on the Crew · London book and is not reused by another application.',
                'language_name' => 'Jonas Rossi Northhouse'
            ]
        );
        ProductionOrderManagerCrew::query()->updateOrCreate(
            ['crew_name' => 'Production Order Manager crew 3 · Ines Berg Northhouse · Northhouse'],
            [
                'crew_name' => 'Production Order Manager crew 3 · Ines Berg Northhouse · Northhouse',
                'active_crew' => true,
                'overtime_ok' => true,
                'badge_code' => 'London Badge 3',
                'crew_note' => 'Production Order Manager crew 3 · Ines Berg Northhouse · Northhouse is a manufacturing row for Northhouse in London, United Kingdom. The amount on this row is 2990.00 GBP. It belongs on the Crew · London book and is not reused by another application.',
                'language_name' => 'Ines Berg Northhouse'
            ]
        );
        ProductionOrderManagerCrew::query()->updateOrCreate(
            ['crew_name' => 'Production Order Manager crew 4 · Hugo Rossi Northhouse · Northhouse'],
            [
                'crew_name' => 'Production Order Manager crew 4 · Hugo Rossi Northhouse · Northhouse',
                'active_crew' => false,
                'overtime_ok' => false,
                'badge_code' => 'London Badge 4',
                'crew_note' => 'Production Order Manager crew 4 · Hugo Rossi Northhouse · Northhouse is a manufacturing row for Northhouse in London, United Kingdom. The amount on this row is 3014.00 GBP. It belongs on the Crew · London book and is not reused by another application.',
                'language_name' => 'Hugo Rossi Northhouse'
            ]
        );
        ProductionOrderManagerSupply::query()->updateOrCreate(
            ['item_name' => 'Production Order Manager supply 1 · Greta Berg Northhouse · Northhouse'],
            [
                'item_name' => 'Production Order Manager supply 1 · Greta Berg Northhouse · Northhouse',
                'sku_code' => 'London Supplier SKU 1',
                'pack_qty' => 63,
                'lead_days' => 63,
                'preferred' => true,
                'currency_code' => 'London Currency 1'
            ]
        );
        ProductionOrderManagerSupply::query()->updateOrCreate(
            ['item_name' => 'Production Order Manager supply 2 · Luca Rossi Northhouse · Northhouse'],
            [
                'item_name' => 'Production Order Manager supply 2 · Luca Rossi Northhouse · Northhouse',
                'sku_code' => 'London Supplier SKU 2',
                'pack_qty' => 68,
                'lead_days' => 68,
                'preferred' => false,
                'currency_code' => 'London Currency 2'
            ]
        );
        ProductionOrderManagerSupply::query()->updateOrCreate(
            ['item_name' => 'Production Order Manager supply 3 · Freya Berg Northhouse · Northhouse'],
            [
                'item_name' => 'Production Order Manager supply 3 · Freya Berg Northhouse · Northhouse',
                'sku_code' => 'London Supplier SKU 3',
                'pack_qty' => 73,
                'lead_days' => 73,
                'preferred' => true,
                'currency_code' => 'London Currency 3'
            ]
        );
        ProductionOrderManagerSupply::query()->updateOrCreate(
            ['item_name' => 'Production Order Manager supply 4 · Mateo Rossi Northhouse · Northhouse'],
            [
                'item_name' => 'Production Order Manager supply 4 · Mateo Rossi Northhouse · Northhouse',
                'sku_code' => 'London Supplier SKU 4',
                'pack_qty' => 78,
                'lead_days' => 78,
                'preferred' => false,
                'currency_code' => 'London Currency 4'
            ]
        );
        ProductionOrderManagerDiary::query()->updateOrCreate(
            ['owner_name' => 'Production Order Manager diary 1 · Clara Berg Northhouse · Northhouse'],
            [
                'owner_name' => 'Production Order Manager diary 1 · Clara Berg Northhouse · Northhouse',
                'attachment_ref' => 'London File reference 1',
                'minutes_spent' => 63,
                'next_step' => 'London Next step 1',
                'happened_on' => '2026-12-17',
                'happened_at' => '2026-12-17 08:15:00'
            ]
        );
        ProductionOrderManagerDiary::query()->updateOrCreate(
            ['owner_name' => 'Production Order Manager diary 2 · Soren Rossi Northhouse · Northhouse'],
            [
                'owner_name' => 'Production Order Manager diary 2 · Soren Rossi Northhouse · Northhouse',
                'attachment_ref' => 'London File reference 2',
                'minutes_spent' => 68,
                'next_step' => 'London Next step 2',
                'happened_on' => '2026-12-18',
                'happened_at' => '2026-12-18 09:15:00'
            ]
        );
        ProductionOrderManagerDiary::query()->updateOrCreate(
            ['owner_name' => 'Production Order Manager diary 3 · Petra Berg Northhouse · Northhouse'],
            [
                'owner_name' => 'Production Order Manager diary 3 · Petra Berg Northhouse · Northhouse',
                'attachment_ref' => 'London File reference 3',
                'minutes_spent' => 73,
                'next_step' => 'London Next step 3',
                'happened_on' => '2026-12-19',
                'happened_at' => '2026-12-19 10:15:00'
            ]
        );
        ProductionOrderManagerDiary::query()->updateOrCreate(
            ['owner_name' => 'Production Order Manager diary 4 · Nolan Rossi Northhouse · Northhouse'],
            [
                'owner_name' => 'Production Order Manager diary 4 · Nolan Rossi Northhouse · Northhouse',
                'attachment_ref' => 'London File reference 4',
                'minutes_spent' => 78,
                'next_step' => 'London Next step 4',
                'happened_on' => '2026-12-20',
                'happened_at' => '2026-12-20 11:15:00'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'production-order-manager-open'],
            [
                'title' => 'How Northhouse opens Production Order Manager',
                'excerpt' => 'Northhouse\'s Production Order Manager is the manufacturing record: a customer, a job, a price, and the person who did the work.',
                'body' => 'Northhouse in London runs Production Order Manager from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'production-order-manager-monday'],
            [
                'title' => 'Production Order Manager Monday checklist',
                'category' => 'manufacturing',
                'body' => 'Open Production Order Manager, then Money · Northhouse, then Diary · Northhouse. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
