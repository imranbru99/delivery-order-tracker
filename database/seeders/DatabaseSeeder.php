<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\DeliveryOrderTrackerRecord;
use App\Models\DeliveryOrderTrackerParty;
use App\Models\DeliveryOrderTrackerCash;
use App\Models\DeliveryOrderTrackerCrew;
use App\Models\DeliveryOrderTrackerSupply;
use App\Models\DeliveryOrderTrackerDiary;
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
                'name' => 'Lanternworks Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+6600000088',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@delivery-order-tracker.test'],
            [
                'name' => 'Hana Kim Lanternworks',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+66000000881',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@delivery-order-tracker.test'],
            [
                'name' => 'Kenji Park Lanternworks',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+66000000882',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Lanternworks',
            'legal_name' => 'Lanternworks Delivery Order Tracker',
            'tagline' => 'Delivery Order Tracker in Bangkok',
            'brand_color' => '#0f766e',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Thailand',
            'city' => 'Bangkok',
            'currency' => 'THB',
            'address' => '188 Sukhumvit, Bangkok, Thailand',
            'timezone' => 'Asia/Bangkok',
            'locale' => 'th_TH',
            'company_phone' => '+6600000088',
            'company_email' => 'hello@delivery-order-tracker.test',
            'whatsapp' => '6600000088',
            'service_area' => 'Bangkok, Thailand',
            'tax_name' => 'VAT',
            'tax_rate' => '7',
            'invoice_prefix' => 'LANT-0088',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                DeliveryOrderTrackerRecord::query()->updateOrCreate(
            ['stop_name' => 'Delivery Order Tracker record 1 · Hana Kim Lanternworks · Lanternworks'],
            [
                'stop_name' => 'Delivery Order Tracker record 1 · Hana Kim Lanternworks · Lanternworks',
                'route_code' => 'Bangkok Route 1',
                'window_start' => '2026-12-08 08:15:00',
                'pod_captured' => true,
                'allergy_flag' => true,
                'priority_band' => 'low'
            ]
        );
        DeliveryOrderTrackerRecord::query()->updateOrCreate(
            ['stop_name' => 'Delivery Order Tracker record 2 · Kenji Park Lanternworks · Lanternworks'],
            [
                'stop_name' => 'Delivery Order Tracker record 2 · Kenji Park Lanternworks · Lanternworks',
                'route_code' => 'Bangkok Route 2',
                'window_start' => '2026-12-09 09:15:00',
                'pod_captured' => false,
                'allergy_flag' => false,
                'priority_band' => 'normal'
            ]
        );
        DeliveryOrderTrackerRecord::query()->updateOrCreate(
            ['stop_name' => 'Delivery Order Tracker record 3 · Mei Kim Lanternworks · Lanternworks'],
            [
                'stop_name' => 'Delivery Order Tracker record 3 · Mei Kim Lanternworks · Lanternworks',
                'route_code' => 'Bangkok Route 3',
                'window_start' => '2026-12-10 10:15:00',
                'pod_captured' => true,
                'allergy_flag' => true,
                'priority_band' => 'high'
            ]
        );
        DeliveryOrderTrackerRecord::query()->updateOrCreate(
            ['stop_name' => 'Delivery Order Tracker record 4 · Sora Park Lanternworks · Lanternworks'],
            [
                'stop_name' => 'Delivery Order Tracker record 4 · Sora Park Lanternworks · Lanternworks',
                'route_code' => 'Bangkok Route 4',
                'window_start' => '2026-12-11 11:15:00',
                'pod_captured' => false,
                'allergy_flag' => false,
                'priority_band' => 'urgent'
            ]
        );
        DeliveryOrderTrackerParty::query()->updateOrCreate(
            ['guest_name' => 'Delivery Order Tracker party 1 · Minh Kim Lanternworks · Lanternworks'],
            [
                'guest_name' => 'Delivery Order Tracker party 1 · Minh Kim Lanternworks · Lanternworks',
                'favourite_dish' => 'Bangkok Favourite dish 1',
                'cover_count' => 90,
                'house_account' => true,
                'account_note' => 'Delivery Order Tracker party 1 · Minh Kim Lanternworks · Lanternworks is a restaurant row for Lanternworks in Bangkok, Thailand. The amount on this row is 1723.00 THB. It belongs on the Accounts · Delivery Order Tracker book and is not reused by another application.',
                'source_name' => 'Minh Kim Lanternworks'
            ]
        );
        DeliveryOrderTrackerParty::query()->updateOrCreate(
            ['guest_name' => 'Delivery Order Tracker party 2 · Aya Park Lanternworks · Lanternworks'],
            [
                'guest_name' => 'Delivery Order Tracker party 2 · Aya Park Lanternworks · Lanternworks',
                'favourite_dish' => 'Bangkok Favourite dish 2',
                'cover_count' => 5,
                'house_account' => false,
                'account_note' => 'Delivery Order Tracker party 2 · Aya Park Lanternworks · Lanternworks is a restaurant row for Lanternworks in Bangkok, Thailand. The amount on this row is 1747.00 THB. It belongs on the Accounts · Delivery Order Tracker book and is not reused by another application.',
                'source_name' => 'Aya Park Lanternworks'
            ]
        );
        DeliveryOrderTrackerParty::query()->updateOrCreate(
            ['guest_name' => 'Delivery Order Tracker party 3 · Wei Kim Lanternworks · Lanternworks'],
            [
                'guest_name' => 'Delivery Order Tracker party 3 · Wei Kim Lanternworks · Lanternworks',
                'favourite_dish' => 'Bangkok Favourite dish 3',
                'cover_count' => 10,
                'house_account' => true,
                'account_note' => 'Delivery Order Tracker party 3 · Wei Kim Lanternworks · Lanternworks is a restaurant row for Lanternworks in Bangkok, Thailand. The amount on this row is 1771.00 THB. It belongs on the Accounts · Delivery Order Tracker book and is not reused by another application.',
                'source_name' => 'Wei Kim Lanternworks'
            ]
        );
        DeliveryOrderTrackerParty::query()->updateOrCreate(
            ['guest_name' => 'Delivery Order Tracker party 4 · Haruto Park Lanternworks · Lanternworks'],
            [
                'guest_name' => 'Delivery Order Tracker party 4 · Haruto Park Lanternworks · Lanternworks',
                'favourite_dish' => 'Bangkok Favourite dish 4',
                'cover_count' => 15,
                'house_account' => false,
                'account_note' => 'Delivery Order Tracker party 4 · Haruto Park Lanternworks · Lanternworks is a restaurant row for Lanternworks in Bangkok, Thailand. The amount on this row is 1795.00 THB. It belongs on the Accounts · Delivery Order Tracker book and is not reused by another application.',
                'source_name' => 'Haruto Park Lanternworks'
            ]
        );
        DeliveryOrderTrackerCash::query()->updateOrCreate(
            ['money_title' => 'Delivery Order Tracker cash 1 · Linh Kim Lanternworks · Lanternworks'],
            [
                'money_title' => 'Delivery Order Tracker cash 1 · Linh Kim Lanternworks · Lanternworks',
                'due_on' => '2026-12-08',
                'net_amount' => 1734.00,
                'tax_amount' => 1734.00,
                'reference_code' => 'Bangkok Reference 1',
                'receipt_sent' => true
            ]
        );
        DeliveryOrderTrackerCash::query()->updateOrCreate(
            ['money_title' => 'Delivery Order Tracker cash 2 · Jiwoo Park Lanternworks · Lanternworks'],
            [
                'money_title' => 'Delivery Order Tracker cash 2 · Jiwoo Park Lanternworks · Lanternworks',
                'due_on' => '2026-12-09',
                'net_amount' => 1758.00,
                'tax_amount' => 1758.00,
                'reference_code' => 'Bangkok Reference 2',
                'receipt_sent' => false
            ]
        );
        DeliveryOrderTrackerCash::query()->updateOrCreate(
            ['money_title' => 'Delivery Order Tracker cash 3 · An Kim Lanternworks · Lanternworks'],
            [
                'money_title' => 'Delivery Order Tracker cash 3 · An Kim Lanternworks · Lanternworks',
                'due_on' => '2026-12-10',
                'net_amount' => 1782.00,
                'tax_amount' => 1782.00,
                'reference_code' => 'Bangkok Reference 3',
                'receipt_sent' => true
            ]
        );
        DeliveryOrderTrackerCash::query()->updateOrCreate(
            ['money_title' => 'Delivery Order Tracker cash 4 · Riku Park Lanternworks · Lanternworks'],
            [
                'money_title' => 'Delivery Order Tracker cash 4 · Riku Park Lanternworks · Lanternworks',
                'due_on' => '2026-12-11',
                'net_amount' => 1806.00,
                'tax_amount' => 1806.00,
                'reference_code' => 'Bangkok Reference 4',
                'receipt_sent' => false
            ]
        );
        DeliveryOrderTrackerCrew::query()->updateOrCreate(
            ['crew_name' => 'Delivery Order Tracker crew 1 · Hana Kim Lanternworks · Lanternworks'],
            [
                'crew_name' => 'Delivery Order Tracker crew 1 · Hana Kim Lanternworks · Lanternworks',
                'hourly_rate' => 1745.00,
                'phone_no' => 'Bangkok Phone 1',
                'overtime_ok' => true,
                'badge_code' => 'Bangkok Badge 1',
                'emergency_name' => 'Hana Kim Lanternworks'
            ]
        );
        DeliveryOrderTrackerCrew::query()->updateOrCreate(
            ['crew_name' => 'Delivery Order Tracker crew 2 · Kenji Park Lanternworks · Lanternworks'],
            [
                'crew_name' => 'Delivery Order Tracker crew 2 · Kenji Park Lanternworks · Lanternworks',
                'hourly_rate' => 1769.00,
                'phone_no' => 'Bangkok Phone 2',
                'overtime_ok' => false,
                'badge_code' => 'Bangkok Badge 2',
                'emergency_name' => 'Kenji Park Lanternworks'
            ]
        );
        DeliveryOrderTrackerCrew::query()->updateOrCreate(
            ['crew_name' => 'Delivery Order Tracker crew 3 · Mei Kim Lanternworks · Lanternworks'],
            [
                'crew_name' => 'Delivery Order Tracker crew 3 · Mei Kim Lanternworks · Lanternworks',
                'hourly_rate' => 1793.00,
                'phone_no' => 'Bangkok Phone 3',
                'overtime_ok' => true,
                'badge_code' => 'Bangkok Badge 3',
                'emergency_name' => 'Mei Kim Lanternworks'
            ]
        );
        DeliveryOrderTrackerCrew::query()->updateOrCreate(
            ['crew_name' => 'Delivery Order Tracker crew 4 · Sora Park Lanternworks · Lanternworks'],
            [
                'crew_name' => 'Delivery Order Tracker crew 4 · Sora Park Lanternworks · Lanternworks',
                'hourly_rate' => 1817.00,
                'phone_no' => 'Bangkok Phone 4',
                'overtime_ok' => false,
                'badge_code' => 'Bangkok Badge 4',
                'emergency_name' => 'Sora Park Lanternworks'
            ]
        );
        DeliveryOrderTrackerSupply::query()->updateOrCreate(
            ['supplier_name' => 'Delivery Order Tracker supply 1 · Minh Kim Lanternworks · Lanternworks'],
            [
                'supplier_name' => 'Delivery Order Tracker supply 1 · Minh Kim Lanternworks · Lanternworks',
                'pack_qty' => 90,
                'next_delivery' => '2026-12-08',
                'preferred' => true,
                'contact_name' => 'Minh Kim Lanternworks',
                'quality_ok' => true
            ]
        );
        DeliveryOrderTrackerSupply::query()->updateOrCreate(
            ['supplier_name' => 'Delivery Order Tracker supply 2 · Aya Park Lanternworks · Lanternworks'],
            [
                'supplier_name' => 'Delivery Order Tracker supply 2 · Aya Park Lanternworks · Lanternworks',
                'pack_qty' => 5,
                'next_delivery' => '2026-12-09',
                'preferred' => false,
                'contact_name' => 'Aya Park Lanternworks',
                'quality_ok' => false
            ]
        );
        DeliveryOrderTrackerSupply::query()->updateOrCreate(
            ['supplier_name' => 'Delivery Order Tracker supply 3 · Wei Kim Lanternworks · Lanternworks'],
            [
                'supplier_name' => 'Delivery Order Tracker supply 3 · Wei Kim Lanternworks · Lanternworks',
                'pack_qty' => 10,
                'next_delivery' => '2026-12-10',
                'preferred' => true,
                'contact_name' => 'Wei Kim Lanternworks',
                'quality_ok' => true
            ]
        );
        DeliveryOrderTrackerSupply::query()->updateOrCreate(
            ['supplier_name' => 'Delivery Order Tracker supply 4 · Haruto Park Lanternworks · Lanternworks'],
            [
                'supplier_name' => 'Delivery Order Tracker supply 4 · Haruto Park Lanternworks · Lanternworks',
                'pack_qty' => 15,
                'next_delivery' => '2026-12-11',
                'preferred' => false,
                'contact_name' => 'Haruto Park Lanternworks',
                'quality_ok' => false
            ]
        );
        DeliveryOrderTrackerDiary::query()->updateOrCreate(
            ['entry_title' => 'Delivery Order Tracker diary 1 · Linh Kim Lanternworks · Lanternworks'],
            [
                'entry_title' => 'Delivery Order Tracker diary 1 · Linh Kim Lanternworks · Lanternworks',
                'owner_name' => 'Linh Kim Lanternworks',
                'entry_body' => 'Delivery Order Tracker diary 1 · Linh Kim Lanternworks · Lanternworks is a restaurant row for Lanternworks in Bangkok, Thailand. The amount on this row is 1767.00 THB. It belongs on the Diary · Lanternworks book and is not reused by another application.',
                'minutes_spent' => 90,
                'public_flag' => true,
                'next_step' => 'Bangkok Next step 1'
            ]
        );
        DeliveryOrderTrackerDiary::query()->updateOrCreate(
            ['entry_title' => 'Delivery Order Tracker diary 2 · Jiwoo Park Lanternworks · Lanternworks'],
            [
                'entry_title' => 'Delivery Order Tracker diary 2 · Jiwoo Park Lanternworks · Lanternworks',
                'owner_name' => 'Jiwoo Park Lanternworks',
                'entry_body' => 'Delivery Order Tracker diary 2 · Jiwoo Park Lanternworks · Lanternworks is a restaurant row for Lanternworks in Bangkok, Thailand. The amount on this row is 1791.00 THB. It belongs on the Diary · Lanternworks book and is not reused by another application.',
                'minutes_spent' => 5,
                'public_flag' => false,
                'next_step' => 'Bangkok Next step 2'
            ]
        );
        DeliveryOrderTrackerDiary::query()->updateOrCreate(
            ['entry_title' => 'Delivery Order Tracker diary 3 · An Kim Lanternworks · Lanternworks'],
            [
                'entry_title' => 'Delivery Order Tracker diary 3 · An Kim Lanternworks · Lanternworks',
                'owner_name' => 'An Kim Lanternworks',
                'entry_body' => 'Delivery Order Tracker diary 3 · An Kim Lanternworks · Lanternworks is a restaurant row for Lanternworks in Bangkok, Thailand. The amount on this row is 1815.00 THB. It belongs on the Diary · Lanternworks book and is not reused by another application.',
                'minutes_spent' => 10,
                'public_flag' => true,
                'next_step' => 'Bangkok Next step 3'
            ]
        );
        DeliveryOrderTrackerDiary::query()->updateOrCreate(
            ['entry_title' => 'Delivery Order Tracker diary 4 · Riku Park Lanternworks · Lanternworks'],
            [
                'entry_title' => 'Delivery Order Tracker diary 4 · Riku Park Lanternworks · Lanternworks',
                'owner_name' => 'Riku Park Lanternworks',
                'entry_body' => 'Delivery Order Tracker diary 4 · Riku Park Lanternworks · Lanternworks is a restaurant row for Lanternworks in Bangkok, Thailand. The amount on this row is 1839.00 THB. It belongs on the Diary · Lanternworks book and is not reused by another application.',
                'minutes_spent' => 15,
                'public_flag' => false,
                'next_step' => 'Bangkok Next step 4'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'delivery-order-tracker-open'],
            [
                'title' => 'How Lanternworks opens Delivery Order Tracker',
                'excerpt' => 'For restaurant in Bangkok, Lanternworks uses Delivery Order Tracker instead of a notebook, a spreadsheet, and a separate till.',
                'body' => 'Lanternworks in Bangkok runs Delivery Order Tracker from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'delivery-order-tracker-monday'],
            [
                'title' => 'Delivery Order Tracker Monday checklist',
                'category' => 'restaurant',
                'body' => 'Open Delivery Order Tracker, then Money · Lanternworks, then Diary · Lanternworks. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
