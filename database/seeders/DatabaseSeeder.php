<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\DeliveryRoutePlannerRecord;
use App\Models\DeliveryRoutePlannerParty;
use App\Models\DeliveryRoutePlannerCash;
use App\Models\DeliveryRoutePlannerCrew;
use App\Models\DeliveryRoutePlannerSupply;
use App\Models\DeliveryRoutePlannerDiary;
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
                'name' => 'Beacondesk Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+8200000128',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@delivery-route-planner.test'],
            [
                'name' => 'Hana Kim Beacondesk',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+82000001281',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@delivery-route-planner.test'],
            [
                'name' => 'Kenji Park Beacondesk',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+82000001282',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Beacondesk',
            'legal_name' => 'Beacondesk Delivery Route Planner',
            'tagline' => 'Delivery Route Planner in Busan',
            'brand_color' => '#334155',
            'logo_path' => 'brand/logo.svg',
            'country' => 'South Korea',
            'city' => 'Busan',
            'currency' => 'KRW',
            'address' => '228 Haeundae Beach Road, Busan, South Korea',
            'timezone' => 'Asia/Seoul',
            'locale' => 'ko_KR',
            'company_phone' => '+8200000128',
            'company_email' => 'hello@delivery-route-planner.test',
            'whatsapp' => '8200000128',
            'service_area' => 'Busan, South Korea',
            'tax_name' => 'VAT',
            'tax_rate' => '10',
            'invoice_prefix' => 'BEAC-0128',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                DeliveryRoutePlannerRecord::query()->updateOrCreate(
            ['stop_name' => 'Delivery Route Planner record 1 · Hana Kim Beacondesk · Beacondesk'],
            [
                'stop_name' => 'Delivery Route Planner record 1 · Hana Kim Beacondesk · Beacondesk',
                'route_code' => 'Busan Route 1',
                'window_start' => '2026-12-21 08:15:00',
                'ticket_no' => 'Busan Ticket 1',
                'allergy_flag' => true,
                'money_amount' => 2472.00
            ]
        );
        DeliveryRoutePlannerRecord::query()->updateOrCreate(
            ['stop_name' => 'Delivery Route Planner record 2 · Kenji Park Beacondesk · Beacondesk'],
            [
                'stop_name' => 'Delivery Route Planner record 2 · Kenji Park Beacondesk · Beacondesk',
                'route_code' => 'Busan Route 2',
                'window_start' => '2026-12-22 09:15:00',
                'ticket_no' => 'Busan Ticket 2',
                'allergy_flag' => false,
                'money_amount' => 2496.00
            ]
        );
        DeliveryRoutePlannerRecord::query()->updateOrCreate(
            ['stop_name' => 'Delivery Route Planner record 3 · Mei Kim Beacondesk · Beacondesk'],
            [
                'stop_name' => 'Delivery Route Planner record 3 · Mei Kim Beacondesk · Beacondesk',
                'route_code' => 'Busan Route 3',
                'window_start' => '2026-12-23 10:15:00',
                'ticket_no' => 'Busan Ticket 3',
                'allergy_flag' => true,
                'money_amount' => 2520.00
            ]
        );
        DeliveryRoutePlannerRecord::query()->updateOrCreate(
            ['stop_name' => 'Delivery Route Planner record 4 · Sora Park Beacondesk · Beacondesk'],
            [
                'stop_name' => 'Delivery Route Planner record 4 · Sora Park Beacondesk · Beacondesk',
                'route_code' => 'Busan Route 4',
                'window_start' => '2026-12-24 11:15:00',
                'ticket_no' => 'Busan Ticket 4',
                'allergy_flag' => false,
                'money_amount' => 2544.00
            ]
        );
        DeliveryRoutePlannerParty::query()->updateOrCreate(
            ['guest_name' => 'Delivery Route Planner party 1 · Minh Kim Beacondesk · Beacondesk'],
            [
                'guest_name' => 'Delivery Route Planner party 1 · Minh Kim Beacondesk · Beacondesk',
                'favourite_dish' => 'Busan Favourite dish 1',
                'cover_count' => 40,
                'account_name' => 'Minh Kim Beacondesk',
                'since_on' => '2026-12-21',
                'window_start' => '2026-12-21 08:15:00'
            ]
        );
        DeliveryRoutePlannerParty::query()->updateOrCreate(
            ['guest_name' => 'Delivery Route Planner party 2 · Aya Park Beacondesk · Beacondesk'],
            [
                'guest_name' => 'Delivery Route Planner party 2 · Aya Park Beacondesk · Beacondesk',
                'favourite_dish' => 'Busan Favourite dish 2',
                'cover_count' => 45,
                'account_name' => 'Aya Park Beacondesk',
                'since_on' => '2026-12-22',
                'window_start' => '2026-12-22 09:15:00'
            ]
        );
        DeliveryRoutePlannerParty::query()->updateOrCreate(
            ['guest_name' => 'Delivery Route Planner party 3 · Wei Kim Beacondesk · Beacondesk'],
            [
                'guest_name' => 'Delivery Route Planner party 3 · Wei Kim Beacondesk · Beacondesk',
                'favourite_dish' => 'Busan Favourite dish 3',
                'cover_count' => 50,
                'account_name' => 'Wei Kim Beacondesk',
                'since_on' => '2026-12-23',
                'window_start' => '2026-12-23 10:15:00'
            ]
        );
        DeliveryRoutePlannerParty::query()->updateOrCreate(
            ['guest_name' => 'Delivery Route Planner party 4 · Haruto Park Beacondesk · Beacondesk'],
            [
                'guest_name' => 'Delivery Route Planner party 4 · Haruto Park Beacondesk · Beacondesk',
                'favourite_dish' => 'Busan Favourite dish 4',
                'cover_count' => 55,
                'account_name' => 'Haruto Park Beacondesk',
                'since_on' => '2026-12-24',
                'window_start' => '2026-12-24 11:15:00'
            ]
        );
        DeliveryRoutePlannerCash::query()->updateOrCreate(
            ['money_title' => 'Delivery Route Planner cash 1 · Linh Kim Beacondesk · Beacondesk'],
            [
                'money_title' => 'Delivery Route Planner cash 1 · Linh Kim Beacondesk · Beacondesk',
                'net_amount' => 2494.00,
                'method_name' => 'cash',
                'money_state' => 'draft',
                'chase_on' => '2026-12-21',
                'receipt_sent' => true
            ]
        );
        DeliveryRoutePlannerCash::query()->updateOrCreate(
            ['money_title' => 'Delivery Route Planner cash 2 · Jiwoo Park Beacondesk · Beacondesk'],
            [
                'money_title' => 'Delivery Route Planner cash 2 · Jiwoo Park Beacondesk · Beacondesk',
                'net_amount' => 2518.00,
                'method_name' => 'card',
                'money_state' => 'sent',
                'chase_on' => '2026-12-22',
                'receipt_sent' => false
            ]
        );
        DeliveryRoutePlannerCash::query()->updateOrCreate(
            ['money_title' => 'Delivery Route Planner cash 3 · An Kim Beacondesk · Beacondesk'],
            [
                'money_title' => 'Delivery Route Planner cash 3 · An Kim Beacondesk · Beacondesk',
                'net_amount' => 2542.00,
                'method_name' => 'transfer',
                'money_state' => 'partial',
                'chase_on' => '2026-12-23',
                'receipt_sent' => true
            ]
        );
        DeliveryRoutePlannerCash::query()->updateOrCreate(
            ['money_title' => 'Delivery Route Planner cash 4 · Riku Park Beacondesk · Beacondesk'],
            [
                'money_title' => 'Delivery Route Planner cash 4 · Riku Park Beacondesk · Beacondesk',
                'net_amount' => 2566.00,
                'method_name' => 'credit',
                'money_state' => 'paid',
                'chase_on' => '2026-12-24',
                'receipt_sent' => false
            ]
        );
        DeliveryRoutePlannerCrew::query()->updateOrCreate(
            ['crew_name' => 'Delivery Route Planner crew 1 · Hana Kim Beacondesk · Beacondesk'],
            [
                'crew_name' => 'Delivery Route Planner crew 1 · Hana Kim Beacondesk · Beacondesk',
                'hired_on' => '2026-12-21',
                'hours_week' => 40,
                'active_crew' => true,
                'skill_name' => 'Hana Kim Beacondesk',
                'emergency_name' => 'Hana Kim Beacondesk'
            ]
        );
        DeliveryRoutePlannerCrew::query()->updateOrCreate(
            ['crew_name' => 'Delivery Route Planner crew 2 · Kenji Park Beacondesk · Beacondesk'],
            [
                'crew_name' => 'Delivery Route Planner crew 2 · Kenji Park Beacondesk · Beacondesk',
                'hired_on' => '2026-12-22',
                'hours_week' => 45,
                'active_crew' => false,
                'skill_name' => 'Kenji Park Beacondesk',
                'emergency_name' => 'Kenji Park Beacondesk'
            ]
        );
        DeliveryRoutePlannerCrew::query()->updateOrCreate(
            ['crew_name' => 'Delivery Route Planner crew 3 · Mei Kim Beacondesk · Beacondesk'],
            [
                'crew_name' => 'Delivery Route Planner crew 3 · Mei Kim Beacondesk · Beacondesk',
                'hired_on' => '2026-12-23',
                'hours_week' => 50,
                'active_crew' => true,
                'skill_name' => 'Mei Kim Beacondesk',
                'emergency_name' => 'Mei Kim Beacondesk'
            ]
        );
        DeliveryRoutePlannerCrew::query()->updateOrCreate(
            ['crew_name' => 'Delivery Route Planner crew 4 · Sora Park Beacondesk · Beacondesk'],
            [
                'crew_name' => 'Delivery Route Planner crew 4 · Sora Park Beacondesk · Beacondesk',
                'hired_on' => '2026-12-24',
                'hours_week' => 55,
                'active_crew' => false,
                'skill_name' => 'Sora Park Beacondesk',
                'emergency_name' => 'Sora Park Beacondesk'
            ]
        );
        DeliveryRoutePlannerSupply::query()->updateOrCreate(
            ['supplier_name' => 'Delivery Route Planner supply 1 · Minh Kim Beacondesk · Beacondesk'],
            [
                'supplier_name' => 'Delivery Route Planner supply 1 · Minh Kim Beacondesk · Beacondesk',
                'lead_days' => 40,
                'contact_name' => 'Minh Kim Beacondesk',
                'min_order' => 40,
                'contract_until' => '2026-12-21',
                'supply_note' => 'Delivery Route Planner supply 1 · Minh Kim Beacondesk · Beacondesk is a restaurant row for Beacondesk in Busan, South Korea. The amount on this row is 2516.00 KRW. It belongs on the Suppliers · Delivery Route Planner book and is not reused by another application.'
            ]
        );
        DeliveryRoutePlannerSupply::query()->updateOrCreate(
            ['supplier_name' => 'Delivery Route Planner supply 2 · Aya Park Beacondesk · Beacondesk'],
            [
                'supplier_name' => 'Delivery Route Planner supply 2 · Aya Park Beacondesk · Beacondesk',
                'lead_days' => 45,
                'contact_name' => 'Aya Park Beacondesk',
                'min_order' => 45,
                'contract_until' => '2026-12-22',
                'supply_note' => 'Delivery Route Planner supply 2 · Aya Park Beacondesk · Beacondesk is a restaurant row for Beacondesk in Busan, South Korea. The amount on this row is 2540.00 KRW. It belongs on the Suppliers · Delivery Route Planner book and is not reused by another application.'
            ]
        );
        DeliveryRoutePlannerSupply::query()->updateOrCreate(
            ['supplier_name' => 'Delivery Route Planner supply 3 · Wei Kim Beacondesk · Beacondesk'],
            [
                'supplier_name' => 'Delivery Route Planner supply 3 · Wei Kim Beacondesk · Beacondesk',
                'lead_days' => 50,
                'contact_name' => 'Wei Kim Beacondesk',
                'min_order' => 50,
                'contract_until' => '2026-12-23',
                'supply_note' => 'Delivery Route Planner supply 3 · Wei Kim Beacondesk · Beacondesk is a restaurant row for Beacondesk in Busan, South Korea. The amount on this row is 2564.00 KRW. It belongs on the Suppliers · Delivery Route Planner book and is not reused by another application.'
            ]
        );
        DeliveryRoutePlannerSupply::query()->updateOrCreate(
            ['supplier_name' => 'Delivery Route Planner supply 4 · Haruto Park Beacondesk · Beacondesk'],
            [
                'supplier_name' => 'Delivery Route Planner supply 4 · Haruto Park Beacondesk · Beacondesk',
                'lead_days' => 55,
                'contact_name' => 'Haruto Park Beacondesk',
                'min_order' => 55,
                'contract_until' => '2026-12-24',
                'supply_note' => 'Delivery Route Planner supply 4 · Haruto Park Beacondesk · Beacondesk is a restaurant row for Beacondesk in Busan, South Korea. The amount on this row is 2588.00 KRW. It belongs on the Suppliers · Delivery Route Planner book and is not reused by another application.'
            ]
        );
        DeliveryRoutePlannerDiary::query()->updateOrCreate(
            ['entry_title' => 'Delivery Route Planner diary 1 · Linh Kim Beacondesk · Beacondesk'],
            [
                'entry_title' => 'Delivery Route Planner diary 1 · Linh Kim Beacondesk · Beacondesk',
                'closed_flag' => true,
                'severity' => 'info',
                'witness_name' => 'Linh Kim Beacondesk',
                'minutes_spent' => 40,
                'next_step' => 'Busan Next step 1'
            ]
        );
        DeliveryRoutePlannerDiary::query()->updateOrCreate(
            ['entry_title' => 'Delivery Route Planner diary 2 · Jiwoo Park Beacondesk · Beacondesk'],
            [
                'entry_title' => 'Delivery Route Planner diary 2 · Jiwoo Park Beacondesk · Beacondesk',
                'closed_flag' => false,
                'severity' => 'watch',
                'witness_name' => 'Jiwoo Park Beacondesk',
                'minutes_spent' => 45,
                'next_step' => 'Busan Next step 2'
            ]
        );
        DeliveryRoutePlannerDiary::query()->updateOrCreate(
            ['entry_title' => 'Delivery Route Planner diary 3 · An Kim Beacondesk · Beacondesk'],
            [
                'entry_title' => 'Delivery Route Planner diary 3 · An Kim Beacondesk · Beacondesk',
                'closed_flag' => true,
                'severity' => 'act',
                'witness_name' => 'An Kim Beacondesk',
                'minutes_spent' => 50,
                'next_step' => 'Busan Next step 3'
            ]
        );
        DeliveryRoutePlannerDiary::query()->updateOrCreate(
            ['entry_title' => 'Delivery Route Planner diary 4 · Riku Park Beacondesk · Beacondesk'],
            [
                'entry_title' => 'Delivery Route Planner diary 4 · Riku Park Beacondesk · Beacondesk',
                'closed_flag' => false,
                'severity' => 'stop',
                'witness_name' => 'Riku Park Beacondesk',
                'minutes_spent' => 55,
                'next_step' => 'Busan Next step 4'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'delivery-route-planner-open'],
            [
                'title' => 'How Beacondesk opens Delivery Route Planner',
                'excerpt' => 'Beacondesk in Busan: For restaurant in Busan, Beacondesk uses Delivery Route Planner instead of a notebook, a spreadsheet, and a separate till.',
                'body' => 'Beacondesk in Busan runs Delivery Route Planner from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'delivery-route-planner-monday'],
            [
                'title' => 'Delivery Route Planner Monday checklist',
                'category' => 'restaurant',
                'body' => 'Open Delivery Route Planner, then Money · Beacondesk, then Diary · Beacondesk. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
