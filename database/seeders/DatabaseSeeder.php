<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\RetailGrowthDashboardRecord;
use App\Models\RetailGrowthDashboardParty;
use App\Models\RetailGrowthDashboardCash;
use App\Models\RetailGrowthDashboardCrew;
use App\Models\RetailGrowthDashboardSupply;
use App\Models\RetailGrowthDashboardDiary;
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
                'name' => 'Metroworks Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+4800000069',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@retail-growth-dashboard.test'],
            [
                'name' => 'Elena Costa Metroworks',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+48000000691',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@retail-growth-dashboard.test'],
            [
                'name' => 'Jonas Moreau Metroworks',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+48000000692',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Metroworks',
            'legal_name' => 'Metroworks Retail Growth Dashboard',
            'tagline' => 'Retail Growth Dashboard in Warsaw',
            'brand_color' => '#6d28d9',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Poland',
            'city' => 'Warsaw',
            'currency' => 'PLN',
            'address' => '169 Nowy Swiat, Warsaw, Poland',
            'timezone' => 'Europe/Warsaw',
            'locale' => 'pl_PL',
            'company_phone' => '+4800000069',
            'company_email' => 'hello@retail-growth-dashboard.test',
            'whatsapp' => '4800000069',
            'service_area' => 'Warsaw, Poland',
            'tax_name' => 'VAT',
            'tax_rate' => '23',
            'invoice_prefix' => 'METR-0069',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                RetailGrowthDashboardRecord::query()->updateOrCreate(
            ['counter_name' => 'Retail Growth Dashboard record 1 · Elena Costa Metroworks · Metroworks'],
            [
                'counter_name' => 'Retail Growth Dashboard record 1 · Elena Costa Metroworks · Metroworks',
                'sku_code' => 'Warsaw SKU 1',
                'aisle_code' => 'Warsaw Aisle 1',
                'floor_note' => 'Retail Growth Dashboard record 1 · Elena Costa Metroworks · Metroworks is a retail row for Metroworks in Warsaw, Poland. The amount on this row is 1351.00 PLN. It belongs on the Retail Growth Dashboard book and is not reused by another application.',
                'condition_note' => 'Retail Growth Dashboard record 1 · Elena Costa Metroworks · Metroworks is a retail row for Metroworks in Warsaw, Poland. The amount on this row is 1351.00 PLN. It belongs on the Retail Growth Dashboard book and is not reused by another application.',
                'sequence_no' => 71
            ]
        );
        RetailGrowthDashboardRecord::query()->updateOrCreate(
            ['counter_name' => 'Retail Growth Dashboard record 2 · Jonas Moreau Metroworks · Metroworks'],
            [
                'counter_name' => 'Retail Growth Dashboard record 2 · Jonas Moreau Metroworks · Metroworks',
                'sku_code' => 'Warsaw SKU 2',
                'aisle_code' => 'Warsaw Aisle 2',
                'floor_note' => 'Retail Growth Dashboard record 2 · Jonas Moreau Metroworks · Metroworks is a retail row for Metroworks in Warsaw, Poland. The amount on this row is 1375.00 PLN. It belongs on the Retail Growth Dashboard book and is not reused by another application.',
                'condition_note' => 'Retail Growth Dashboard record 2 · Jonas Moreau Metroworks · Metroworks is a retail row for Metroworks in Warsaw, Poland. The amount on this row is 1375.00 PLN. It belongs on the Retail Growth Dashboard book and is not reused by another application.',
                'sequence_no' => 76
            ]
        );
        RetailGrowthDashboardRecord::query()->updateOrCreate(
            ['counter_name' => 'Retail Growth Dashboard record 3 · Ines Costa Metroworks · Metroworks'],
            [
                'counter_name' => 'Retail Growth Dashboard record 3 · Ines Costa Metroworks · Metroworks',
                'sku_code' => 'Warsaw SKU 3',
                'aisle_code' => 'Warsaw Aisle 3',
                'floor_note' => 'Retail Growth Dashboard record 3 · Ines Costa Metroworks · Metroworks is a retail row for Metroworks in Warsaw, Poland. The amount on this row is 1399.00 PLN. It belongs on the Retail Growth Dashboard book and is not reused by another application.',
                'condition_note' => 'Retail Growth Dashboard record 3 · Ines Costa Metroworks · Metroworks is a retail row for Metroworks in Warsaw, Poland. The amount on this row is 1399.00 PLN. It belongs on the Retail Growth Dashboard book and is not reused by another application.',
                'sequence_no' => 81
            ]
        );
        RetailGrowthDashboardRecord::query()->updateOrCreate(
            ['counter_name' => 'Retail Growth Dashboard record 4 · Hugo Moreau Metroworks · Metroworks'],
            [
                'counter_name' => 'Retail Growth Dashboard record 4 · Hugo Moreau Metroworks · Metroworks',
                'sku_code' => 'Warsaw SKU 4',
                'aisle_code' => 'Warsaw Aisle 4',
                'floor_note' => 'Retail Growth Dashboard record 4 · Hugo Moreau Metroworks · Metroworks is a retail row for Metroworks in Warsaw, Poland. The amount on this row is 1423.00 PLN. It belongs on the Retail Growth Dashboard book and is not reused by another application.',
                'condition_note' => 'Retail Growth Dashboard record 4 · Hugo Moreau Metroworks · Metroworks is a retail row for Metroworks in Warsaw, Poland. The amount on this row is 1423.00 PLN. It belongs on the Retail Growth Dashboard book and is not reused by another application.',
                'sequence_no' => 86
            ]
        );
        RetailGrowthDashboardParty::query()->updateOrCreate(
            ['shopper_name' => 'Retail Growth Dashboard party 1 · Greta Costa Metroworks · Metroworks'],
            [
                'shopper_name' => 'Retail Growth Dashboard party 1 · Greta Costa Metroworks · Metroworks',
                'loyalty_code' => 'Warsaw Loyalty code 1',
                'visit_count' => 71,
                'last_visit_on' => '2026-12-16',
                'priority_band' => 'low',
                'condition_note' => 'Retail Growth Dashboard party 1 · Greta Costa Metroworks · Metroworks is a retail row for Metroworks in Warsaw, Poland. The amount on this row is 1362.00 PLN. It belongs on the Accounts · Retail Growth Dashboard book and is not reused by another application.'
            ]
        );
        RetailGrowthDashboardParty::query()->updateOrCreate(
            ['shopper_name' => 'Retail Growth Dashboard party 2 · Luca Moreau Metroworks · Metroworks'],
            [
                'shopper_name' => 'Retail Growth Dashboard party 2 · Luca Moreau Metroworks · Metroworks',
                'loyalty_code' => 'Warsaw Loyalty code 2',
                'visit_count' => 76,
                'last_visit_on' => '2026-12-17',
                'priority_band' => 'normal',
                'condition_note' => 'Retail Growth Dashboard party 2 · Luca Moreau Metroworks · Metroworks is a retail row for Metroworks in Warsaw, Poland. The amount on this row is 1386.00 PLN. It belongs on the Accounts · Retail Growth Dashboard book and is not reused by another application.'
            ]
        );
        RetailGrowthDashboardParty::query()->updateOrCreate(
            ['shopper_name' => 'Retail Growth Dashboard party 3 · Freya Costa Metroworks · Metroworks'],
            [
                'shopper_name' => 'Retail Growth Dashboard party 3 · Freya Costa Metroworks · Metroworks',
                'loyalty_code' => 'Warsaw Loyalty code 3',
                'visit_count' => 81,
                'last_visit_on' => '2026-12-18',
                'priority_band' => 'high',
                'condition_note' => 'Retail Growth Dashboard party 3 · Freya Costa Metroworks · Metroworks is a retail row for Metroworks in Warsaw, Poland. The amount on this row is 1410.00 PLN. It belongs on the Accounts · Retail Growth Dashboard book and is not reused by another application.'
            ]
        );
        RetailGrowthDashboardParty::query()->updateOrCreate(
            ['shopper_name' => 'Retail Growth Dashboard party 4 · Mateo Moreau Metroworks · Metroworks'],
            [
                'shopper_name' => 'Retail Growth Dashboard party 4 · Mateo Moreau Metroworks · Metroworks',
                'loyalty_code' => 'Warsaw Loyalty code 4',
                'visit_count' => 86,
                'last_visit_on' => '2026-12-19',
                'priority_band' => 'urgent',
                'condition_note' => 'Retail Growth Dashboard party 4 · Mateo Moreau Metroworks · Metroworks is a retail row for Metroworks in Warsaw, Poland. The amount on this row is 1434.00 PLN. It belongs on the Accounts · Retail Growth Dashboard book and is not reused by another application.'
            ]
        );
        RetailGrowthDashboardCash::query()->updateOrCreate(
            ['money_title' => 'Retail Growth Dashboard cash 1 · Clara Costa Metroworks · Metroworks'],
            [
                'money_title' => 'Retail Growth Dashboard cash 1 · Clara Costa Metroworks · Metroworks',
                'issued_on' => '2026-12-16',
                'tax_amount' => 1373.00,
                'paid_amount' => 1373.00,
                'currency_code' => 'Warsaw Currency 1',
                'money_note' => 'Retail Growth Dashboard cash 1 · Clara Costa Metroworks · Metroworks is a retail row for Metroworks in Warsaw, Poland. The amount on this row is 1373.00 PLN. It belongs on the Money · Metroworks book and is not reused by another application.'
            ]
        );
        RetailGrowthDashboardCash::query()->updateOrCreate(
            ['money_title' => 'Retail Growth Dashboard cash 2 · Soren Moreau Metroworks · Metroworks'],
            [
                'money_title' => 'Retail Growth Dashboard cash 2 · Soren Moreau Metroworks · Metroworks',
                'issued_on' => '2026-12-17',
                'tax_amount' => 1397.00,
                'paid_amount' => 1397.00,
                'currency_code' => 'Warsaw Currency 2',
                'money_note' => 'Retail Growth Dashboard cash 2 · Soren Moreau Metroworks · Metroworks is a retail row for Metroworks in Warsaw, Poland. The amount on this row is 1397.00 PLN. It belongs on the Money · Metroworks book and is not reused by another application.'
            ]
        );
        RetailGrowthDashboardCash::query()->updateOrCreate(
            ['money_title' => 'Retail Growth Dashboard cash 3 · Petra Costa Metroworks · Metroworks'],
            [
                'money_title' => 'Retail Growth Dashboard cash 3 · Petra Costa Metroworks · Metroworks',
                'issued_on' => '2026-12-18',
                'tax_amount' => 1421.00,
                'paid_amount' => 1421.00,
                'currency_code' => 'Warsaw Currency 3',
                'money_note' => 'Retail Growth Dashboard cash 3 · Petra Costa Metroworks · Metroworks is a retail row for Metroworks in Warsaw, Poland. The amount on this row is 1421.00 PLN. It belongs on the Money · Metroworks book and is not reused by another application.'
            ]
        );
        RetailGrowthDashboardCash::query()->updateOrCreate(
            ['money_title' => 'Retail Growth Dashboard cash 4 · Nolan Moreau Metroworks · Metroworks'],
            [
                'money_title' => 'Retail Growth Dashboard cash 4 · Nolan Moreau Metroworks · Metroworks',
                'issued_on' => '2026-12-19',
                'tax_amount' => 1445.00,
                'paid_amount' => 1445.00,
                'currency_code' => 'Warsaw Currency 4',
                'money_note' => 'Retail Growth Dashboard cash 4 · Nolan Moreau Metroworks · Metroworks is a retail row for Metroworks in Warsaw, Poland. The amount on this row is 1445.00 PLN. It belongs on the Money · Metroworks book and is not reused by another application.'
            ]
        );
        RetailGrowthDashboardCrew::query()->updateOrCreate(
            ['crew_name' => 'Retail Growth Dashboard crew 1 · Elena Costa Metroworks · Metroworks'],
            [
                'crew_name' => 'Retail Growth Dashboard crew 1 · Elena Costa Metroworks · Metroworks',
                'shift_name' => 'open',
                'hours_week' => 71,
                'station_name' => 'Elena Costa Metroworks',
                'badge_code' => 'Warsaw Badge 1',
                'crew_note' => 'Retail Growth Dashboard crew 1 · Elena Costa Metroworks · Metroworks is a retail row for Metroworks in Warsaw, Poland. The amount on this row is 1384.00 PLN. It belongs on the Crew · Warsaw book and is not reused by another application.'
            ]
        );
        RetailGrowthDashboardCrew::query()->updateOrCreate(
            ['crew_name' => 'Retail Growth Dashboard crew 2 · Jonas Moreau Metroworks · Metroworks'],
            [
                'crew_name' => 'Retail Growth Dashboard crew 2 · Jonas Moreau Metroworks · Metroworks',
                'shift_name' => 'mid',
                'hours_week' => 76,
                'station_name' => 'Jonas Moreau Metroworks',
                'badge_code' => 'Warsaw Badge 2',
                'crew_note' => 'Retail Growth Dashboard crew 2 · Jonas Moreau Metroworks · Metroworks is a retail row for Metroworks in Warsaw, Poland. The amount on this row is 1408.00 PLN. It belongs on the Crew · Warsaw book and is not reused by another application.'
            ]
        );
        RetailGrowthDashboardCrew::query()->updateOrCreate(
            ['crew_name' => 'Retail Growth Dashboard crew 3 · Ines Costa Metroworks · Metroworks'],
            [
                'crew_name' => 'Retail Growth Dashboard crew 3 · Ines Costa Metroworks · Metroworks',
                'shift_name' => 'close',
                'hours_week' => 81,
                'station_name' => 'Ines Costa Metroworks',
                'badge_code' => 'Warsaw Badge 3',
                'crew_note' => 'Retail Growth Dashboard crew 3 · Ines Costa Metroworks · Metroworks is a retail row for Metroworks in Warsaw, Poland. The amount on this row is 1432.00 PLN. It belongs on the Crew · Warsaw book and is not reused by another application.'
            ]
        );
        RetailGrowthDashboardCrew::query()->updateOrCreate(
            ['crew_name' => 'Retail Growth Dashboard crew 4 · Hugo Moreau Metroworks · Metroworks'],
            [
                'crew_name' => 'Retail Growth Dashboard crew 4 · Hugo Moreau Metroworks · Metroworks',
                'shift_name' => 'night',
                'hours_week' => 86,
                'station_name' => 'Hugo Moreau Metroworks',
                'badge_code' => 'Warsaw Badge 4',
                'crew_note' => 'Retail Growth Dashboard crew 4 · Hugo Moreau Metroworks · Metroworks is a retail row for Metroworks in Warsaw, Poland. The amount on this row is 1456.00 PLN. It belongs on the Crew · Warsaw book and is not reused by another application.'
            ]
        );
        RetailGrowthDashboardSupply::query()->updateOrCreate(
            ['supplier_name' => 'Retail Growth Dashboard supply 1 · Greta Costa Metroworks · Metroworks'],
            [
                'supplier_name' => 'Retail Growth Dashboard supply 1 · Greta Costa Metroworks · Metroworks',
                'sku_code' => 'Warsaw Supplier SKU 1',
                'contact_name' => 'Greta Costa Metroworks',
                'supply_note' => 'Retail Growth Dashboard supply 1 · Greta Costa Metroworks · Metroworks is a retail row for Metroworks in Warsaw, Poland. The amount on this row is 1395.00 PLN. It belongs on the Suppliers · Retail Growth Dashboard book and is not reused by another application.',
                'tax_number' => 'Warsaw Tax number 1',
                'currency_code' => 'Warsaw Currency 1'
            ]
        );
        RetailGrowthDashboardSupply::query()->updateOrCreate(
            ['supplier_name' => 'Retail Growth Dashboard supply 2 · Luca Moreau Metroworks · Metroworks'],
            [
                'supplier_name' => 'Retail Growth Dashboard supply 2 · Luca Moreau Metroworks · Metroworks',
                'sku_code' => 'Warsaw Supplier SKU 2',
                'contact_name' => 'Luca Moreau Metroworks',
                'supply_note' => 'Retail Growth Dashboard supply 2 · Luca Moreau Metroworks · Metroworks is a retail row for Metroworks in Warsaw, Poland. The amount on this row is 1419.00 PLN. It belongs on the Suppliers · Retail Growth Dashboard book and is not reused by another application.',
                'tax_number' => 'Warsaw Tax number 2',
                'currency_code' => 'Warsaw Currency 2'
            ]
        );
        RetailGrowthDashboardSupply::query()->updateOrCreate(
            ['supplier_name' => 'Retail Growth Dashboard supply 3 · Freya Costa Metroworks · Metroworks'],
            [
                'supplier_name' => 'Retail Growth Dashboard supply 3 · Freya Costa Metroworks · Metroworks',
                'sku_code' => 'Warsaw Supplier SKU 3',
                'contact_name' => 'Freya Costa Metroworks',
                'supply_note' => 'Retail Growth Dashboard supply 3 · Freya Costa Metroworks · Metroworks is a retail row for Metroworks in Warsaw, Poland. The amount on this row is 1443.00 PLN. It belongs on the Suppliers · Retail Growth Dashboard book and is not reused by another application.',
                'tax_number' => 'Warsaw Tax number 3',
                'currency_code' => 'Warsaw Currency 3'
            ]
        );
        RetailGrowthDashboardSupply::query()->updateOrCreate(
            ['supplier_name' => 'Retail Growth Dashboard supply 4 · Mateo Moreau Metroworks · Metroworks'],
            [
                'supplier_name' => 'Retail Growth Dashboard supply 4 · Mateo Moreau Metroworks · Metroworks',
                'sku_code' => 'Warsaw Supplier SKU 4',
                'contact_name' => 'Mateo Moreau Metroworks',
                'supply_note' => 'Retail Growth Dashboard supply 4 · Mateo Moreau Metroworks · Metroworks is a retail row for Metroworks in Warsaw, Poland. The amount on this row is 1467.00 PLN. It belongs on the Suppliers · Retail Growth Dashboard book and is not reused by another application.',
                'tax_number' => 'Warsaw Tax number 4',
                'currency_code' => 'Warsaw Currency 4'
            ]
        );
        RetailGrowthDashboardDiary::query()->updateOrCreate(
            ['entry_title' => 'Retail Growth Dashboard diary 1 · Clara Costa Metroworks · Metroworks'],
            [
                'entry_title' => 'Retail Growth Dashboard diary 1 · Clara Costa Metroworks · Metroworks',
                'owner_name' => 'Clara Costa Metroworks',
                'location_name' => 'Clara Costa Metroworks',
                'entry_body' => 'Retail Growth Dashboard diary 1 · Clara Costa Metroworks · Metroworks is a retail row for Metroworks in Warsaw, Poland. The amount on this row is 1406.00 PLN. It belongs on the Diary · Metroworks book and is not reused by another application.',
                'attachment_ref' => 'Warsaw File reference 1',
                'cost_impact' => 1406.00
            ]
        );
        RetailGrowthDashboardDiary::query()->updateOrCreate(
            ['entry_title' => 'Retail Growth Dashboard diary 2 · Soren Moreau Metroworks · Metroworks'],
            [
                'entry_title' => 'Retail Growth Dashboard diary 2 · Soren Moreau Metroworks · Metroworks',
                'owner_name' => 'Soren Moreau Metroworks',
                'location_name' => 'Soren Moreau Metroworks',
                'entry_body' => 'Retail Growth Dashboard diary 2 · Soren Moreau Metroworks · Metroworks is a retail row for Metroworks in Warsaw, Poland. The amount on this row is 1430.00 PLN. It belongs on the Diary · Metroworks book and is not reused by another application.',
                'attachment_ref' => 'Warsaw File reference 2',
                'cost_impact' => 1430.00
            ]
        );
        RetailGrowthDashboardDiary::query()->updateOrCreate(
            ['entry_title' => 'Retail Growth Dashboard diary 3 · Petra Costa Metroworks · Metroworks'],
            [
                'entry_title' => 'Retail Growth Dashboard diary 3 · Petra Costa Metroworks · Metroworks',
                'owner_name' => 'Petra Costa Metroworks',
                'location_name' => 'Petra Costa Metroworks',
                'entry_body' => 'Retail Growth Dashboard diary 3 · Petra Costa Metroworks · Metroworks is a retail row for Metroworks in Warsaw, Poland. The amount on this row is 1454.00 PLN. It belongs on the Diary · Metroworks book and is not reused by another application.',
                'attachment_ref' => 'Warsaw File reference 3',
                'cost_impact' => 1454.00
            ]
        );
        RetailGrowthDashboardDiary::query()->updateOrCreate(
            ['entry_title' => 'Retail Growth Dashboard diary 4 · Nolan Moreau Metroworks · Metroworks'],
            [
                'entry_title' => 'Retail Growth Dashboard diary 4 · Nolan Moreau Metroworks · Metroworks',
                'owner_name' => 'Nolan Moreau Metroworks',
                'location_name' => 'Nolan Moreau Metroworks',
                'entry_body' => 'Retail Growth Dashboard diary 4 · Nolan Moreau Metroworks · Metroworks is a retail row for Metroworks in Warsaw, Poland. The amount on this row is 1478.00 PLN. It belongs on the Diary · Metroworks book and is not reused by another application.',
                'attachment_ref' => 'Warsaw File reference 4',
                'cost_impact' => 1478.00
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'retail-growth-dashboard-open'],
            [
                'title' => 'How Metroworks opens Retail Growth Dashboard',
                'excerpt' => 'Open Metroworks when the shop in Warsaw needs Retail Growth Dashboard handled beside payroll, vendors, and the week\'s cash.',
                'body' => 'Metroworks in Warsaw runs Retail Growth Dashboard from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'retail-growth-dashboard-monday'],
            [
                'title' => 'Retail Growth Dashboard Monday checklist',
                'category' => 'retail',
                'body' => 'Open Retail Growth Dashboard, then Money · Metroworks, then Diary · Metroworks. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
