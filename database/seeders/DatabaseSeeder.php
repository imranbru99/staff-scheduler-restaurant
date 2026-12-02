<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\StaffSchedulerRestaurantRecord;
use App\Models\StaffSchedulerRestaurantParty;
use App\Models\StaffSchedulerRestaurantCash;
use App\Models\StaffSchedulerRestaurantCrew;
use App\Models\StaffSchedulerRestaurantSupply;
use App\Models\StaffSchedulerRestaurantDiary;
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
                'name' => 'Marrowworks Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+8400000089',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@staff-scheduler-restaurant.test'],
            [
                'name' => 'Hana Wong Marrowworks',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+84000000891',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@staff-scheduler-restaurant.test'],
            [
                'name' => 'Kenji Chen Marrowworks',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+84000000892',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Marrowworks',
            'legal_name' => 'Marrowworks Staff Scheduler Restaurant',
            'tagline' => 'Staff Scheduler Restaurant in Hanoi',
            'brand_color' => '#7c2d12',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Vietnam',
            'city' => 'Hanoi',
            'currency' => 'VND',
            'address' => '189 Pho Hue, Hanoi, Vietnam',
            'timezone' => 'Asia/Ho_Chi_Minh',
            'locale' => 'vi_VN',
            'company_phone' => '+8400000089',
            'company_email' => 'hello@staff-scheduler-restaurant.test',
            'whatsapp' => '8400000089',
            'service_area' => 'Hanoi, Vietnam',
            'tax_name' => 'VAT',
            'tax_rate' => '10',
            'invoice_prefix' => 'MARR-0089',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                StaffSchedulerRestaurantRecord::query()->updateOrCreate(
            ['ticket_no' => 'Staff Scheduler Restaurant record 1 · Hana Wong Marrowworks · Marrowworks'],
            [
                'ticket_no' => 'Staff Scheduler Restaurant record 1 · Hana Wong Marrowworks · Marrowworks',
                'table_code' => 'Hanoi Table 1',
                'cover_count' => 91,
                'opened_on' => '2026-12-09',
                'due_on' => '2026-12-09',
                'condition_note' => 'Staff Scheduler Restaurant record 1 · Hana Wong Marrowworks · Marrowworks is a restaurant row for Marrowworks in Hanoi, Vietnam. The amount on this row is 1731.00 VND. It belongs on the Staff Scheduler Restaurant book and is not reused by another application.'
            ]
        );
        StaffSchedulerRestaurantRecord::query()->updateOrCreate(
            ['ticket_no' => 'Staff Scheduler Restaurant record 2 · Kenji Chen Marrowworks · Marrowworks'],
            [
                'ticket_no' => 'Staff Scheduler Restaurant record 2 · Kenji Chen Marrowworks · Marrowworks',
                'table_code' => 'Hanoi Table 2',
                'cover_count' => 6,
                'opened_on' => '2026-12-10',
                'due_on' => '2026-12-10',
                'condition_note' => 'Staff Scheduler Restaurant record 2 · Kenji Chen Marrowworks · Marrowworks is a restaurant row for Marrowworks in Hanoi, Vietnam. The amount on this row is 1755.00 VND. It belongs on the Staff Scheduler Restaurant book and is not reused by another application.'
            ]
        );
        StaffSchedulerRestaurantRecord::query()->updateOrCreate(
            ['ticket_no' => 'Staff Scheduler Restaurant record 3 · Mei Wong Marrowworks · Marrowworks'],
            [
                'ticket_no' => 'Staff Scheduler Restaurant record 3 · Mei Wong Marrowworks · Marrowworks',
                'table_code' => 'Hanoi Table 3',
                'cover_count' => 11,
                'opened_on' => '2026-12-11',
                'due_on' => '2026-12-11',
                'condition_note' => 'Staff Scheduler Restaurant record 3 · Mei Wong Marrowworks · Marrowworks is a restaurant row for Marrowworks in Hanoi, Vietnam. The amount on this row is 1779.00 VND. It belongs on the Staff Scheduler Restaurant book and is not reused by another application.'
            ]
        );
        StaffSchedulerRestaurantRecord::query()->updateOrCreate(
            ['ticket_no' => 'Staff Scheduler Restaurant record 4 · Sora Chen Marrowworks · Marrowworks'],
            [
                'ticket_no' => 'Staff Scheduler Restaurant record 4 · Sora Chen Marrowworks · Marrowworks',
                'table_code' => 'Hanoi Table 4',
                'cover_count' => 16,
                'opened_on' => '2026-12-12',
                'due_on' => '2026-12-12',
                'condition_note' => 'Staff Scheduler Restaurant record 4 · Sora Chen Marrowworks · Marrowworks is a restaurant row for Marrowworks in Hanoi, Vietnam. The amount on this row is 1803.00 VND. It belongs on the Staff Scheduler Restaurant book and is not reused by another application.'
            ]
        );
        StaffSchedulerRestaurantParty::query()->updateOrCreate(
            ['guest_name' => 'Staff Scheduler Restaurant party 1 · Minh Wong Marrowworks · Marrowworks'],
            [
                'guest_name' => 'Staff Scheduler Restaurant party 1 · Minh Wong Marrowworks · Marrowworks',
                'favourite_dish' => 'Hanoi Favourite dish 1',
                'cover_count' => 91,
                'house_account' => true,
                'reference_code' => 'Hanoi Reference 1',
                'condition_note' => 'Staff Scheduler Restaurant party 1 · Minh Wong Marrowworks · Marrowworks is a restaurant row for Marrowworks in Hanoi, Vietnam. The amount on this row is 1742.00 VND. It belongs on the Accounts · Staff Scheduler Restaurant book and is not reused by another application.'
            ]
        );
        StaffSchedulerRestaurantParty::query()->updateOrCreate(
            ['guest_name' => 'Staff Scheduler Restaurant party 2 · Aya Chen Marrowworks · Marrowworks'],
            [
                'guest_name' => 'Staff Scheduler Restaurant party 2 · Aya Chen Marrowworks · Marrowworks',
                'favourite_dish' => 'Hanoi Favourite dish 2',
                'cover_count' => 6,
                'house_account' => false,
                'reference_code' => 'Hanoi Reference 2',
                'condition_note' => 'Staff Scheduler Restaurant party 2 · Aya Chen Marrowworks · Marrowworks is a restaurant row for Marrowworks in Hanoi, Vietnam. The amount on this row is 1766.00 VND. It belongs on the Accounts · Staff Scheduler Restaurant book and is not reused by another application.'
            ]
        );
        StaffSchedulerRestaurantParty::query()->updateOrCreate(
            ['guest_name' => 'Staff Scheduler Restaurant party 3 · Wei Wong Marrowworks · Marrowworks'],
            [
                'guest_name' => 'Staff Scheduler Restaurant party 3 · Wei Wong Marrowworks · Marrowworks',
                'favourite_dish' => 'Hanoi Favourite dish 3',
                'cover_count' => 11,
                'house_account' => true,
                'reference_code' => 'Hanoi Reference 3',
                'condition_note' => 'Staff Scheduler Restaurant party 3 · Wei Wong Marrowworks · Marrowworks is a restaurant row for Marrowworks in Hanoi, Vietnam. The amount on this row is 1790.00 VND. It belongs on the Accounts · Staff Scheduler Restaurant book and is not reused by another application.'
            ]
        );
        StaffSchedulerRestaurantParty::query()->updateOrCreate(
            ['guest_name' => 'Staff Scheduler Restaurant party 4 · Haruto Chen Marrowworks · Marrowworks'],
            [
                'guest_name' => 'Staff Scheduler Restaurant party 4 · Haruto Chen Marrowworks · Marrowworks',
                'favourite_dish' => 'Hanoi Favourite dish 4',
                'cover_count' => 16,
                'house_account' => false,
                'reference_code' => 'Hanoi Reference 4',
                'condition_note' => 'Staff Scheduler Restaurant party 4 · Haruto Chen Marrowworks · Marrowworks is a restaurant row for Marrowworks in Hanoi, Vietnam. The amount on this row is 1814.00 VND. It belongs on the Accounts · Staff Scheduler Restaurant book and is not reused by another application.'
            ]
        );
        StaffSchedulerRestaurantCash::query()->updateOrCreate(
            ['money_title' => 'Staff Scheduler Restaurant cash 1 · Linh Wong Marrowworks · Marrowworks'],
            [
                'money_title' => 'Staff Scheduler Restaurant cash 1 · Linh Wong Marrowworks · Marrowworks',
                'due_on' => '2026-12-09',
                'net_amount' => 1753.00,
                'tax_amount' => 1753.00,
                'late_fee' => 1753.00,
                'approved_flag' => true
            ]
        );
        StaffSchedulerRestaurantCash::query()->updateOrCreate(
            ['money_title' => 'Staff Scheduler Restaurant cash 2 · Jiwoo Chen Marrowworks · Marrowworks'],
            [
                'money_title' => 'Staff Scheduler Restaurant cash 2 · Jiwoo Chen Marrowworks · Marrowworks',
                'due_on' => '2026-12-10',
                'net_amount' => 1777.00,
                'tax_amount' => 1777.00,
                'late_fee' => 1777.00,
                'approved_flag' => false
            ]
        );
        StaffSchedulerRestaurantCash::query()->updateOrCreate(
            ['money_title' => 'Staff Scheduler Restaurant cash 3 · An Wong Marrowworks · Marrowworks'],
            [
                'money_title' => 'Staff Scheduler Restaurant cash 3 · An Wong Marrowworks · Marrowworks',
                'due_on' => '2026-12-11',
                'net_amount' => 1801.00,
                'tax_amount' => 1801.00,
                'late_fee' => 1801.00,
                'approved_flag' => true
            ]
        );
        StaffSchedulerRestaurantCash::query()->updateOrCreate(
            ['money_title' => 'Staff Scheduler Restaurant cash 4 · Riku Chen Marrowworks · Marrowworks'],
            [
                'money_title' => 'Staff Scheduler Restaurant cash 4 · Riku Chen Marrowworks · Marrowworks',
                'due_on' => '2026-12-12',
                'net_amount' => 1825.00,
                'tax_amount' => 1825.00,
                'late_fee' => 1825.00,
                'approved_flag' => false
            ]
        );
        StaffSchedulerRestaurantCrew::query()->updateOrCreate(
            ['crew_name' => 'Staff Scheduler Restaurant crew 1 · Hana Wong Marrowworks · Marrowworks'],
            [
                'crew_name' => 'Staff Scheduler Restaurant crew 1 · Hana Wong Marrowworks · Marrowworks',
                'hourly_rate' => 1764.00,
                'hired_on' => '2026-12-09',
                'hours_week' => 91,
                'station_name' => 'Hana Wong Marrowworks',
                'skill_name' => 'Hana Wong Marrowworks'
            ]
        );
        StaffSchedulerRestaurantCrew::query()->updateOrCreate(
            ['crew_name' => 'Staff Scheduler Restaurant crew 2 · Kenji Chen Marrowworks · Marrowworks'],
            [
                'crew_name' => 'Staff Scheduler Restaurant crew 2 · Kenji Chen Marrowworks · Marrowworks',
                'hourly_rate' => 1788.00,
                'hired_on' => '2026-12-10',
                'hours_week' => 6,
                'station_name' => 'Kenji Chen Marrowworks',
                'skill_name' => 'Kenji Chen Marrowworks'
            ]
        );
        StaffSchedulerRestaurantCrew::query()->updateOrCreate(
            ['crew_name' => 'Staff Scheduler Restaurant crew 3 · Mei Wong Marrowworks · Marrowworks'],
            [
                'crew_name' => 'Staff Scheduler Restaurant crew 3 · Mei Wong Marrowworks · Marrowworks',
                'hourly_rate' => 1812.00,
                'hired_on' => '2026-12-11',
                'hours_week' => 11,
                'station_name' => 'Mei Wong Marrowworks',
                'skill_name' => 'Mei Wong Marrowworks'
            ]
        );
        StaffSchedulerRestaurantCrew::query()->updateOrCreate(
            ['crew_name' => 'Staff Scheduler Restaurant crew 4 · Sora Chen Marrowworks · Marrowworks'],
            [
                'crew_name' => 'Staff Scheduler Restaurant crew 4 · Sora Chen Marrowworks · Marrowworks',
                'hourly_rate' => 1836.00,
                'hired_on' => '2026-12-12',
                'hours_week' => 16,
                'station_name' => 'Sora Chen Marrowworks',
                'skill_name' => 'Sora Chen Marrowworks'
            ]
        );
        StaffSchedulerRestaurantSupply::query()->updateOrCreate(
            ['supplier_name' => 'Staff Scheduler Restaurant supply 1 · Minh Wong Marrowworks · Marrowworks'],
            [
                'supplier_name' => 'Staff Scheduler Restaurant supply 1 · Minh Wong Marrowworks · Marrowworks',
                'pack_qty' => 91,
                'next_delivery' => '2026-12-09',
                'preferred' => true,
                'quality_ok' => true,
                'supply_note' => 'Staff Scheduler Restaurant supply 1 · Minh Wong Marrowworks · Marrowworks is a restaurant row for Marrowworks in Hanoi, Vietnam. The amount on this row is 1775.00 VND. It belongs on the Suppliers · Staff Scheduler Restaurant book and is not reused by another application.'
            ]
        );
        StaffSchedulerRestaurantSupply::query()->updateOrCreate(
            ['supplier_name' => 'Staff Scheduler Restaurant supply 2 · Aya Chen Marrowworks · Marrowworks'],
            [
                'supplier_name' => 'Staff Scheduler Restaurant supply 2 · Aya Chen Marrowworks · Marrowworks',
                'pack_qty' => 6,
                'next_delivery' => '2026-12-10',
                'preferred' => false,
                'quality_ok' => false,
                'supply_note' => 'Staff Scheduler Restaurant supply 2 · Aya Chen Marrowworks · Marrowworks is a restaurant row for Marrowworks in Hanoi, Vietnam. The amount on this row is 1799.00 VND. It belongs on the Suppliers · Staff Scheduler Restaurant book and is not reused by another application.'
            ]
        );
        StaffSchedulerRestaurantSupply::query()->updateOrCreate(
            ['supplier_name' => 'Staff Scheduler Restaurant supply 3 · Wei Wong Marrowworks · Marrowworks'],
            [
                'supplier_name' => 'Staff Scheduler Restaurant supply 3 · Wei Wong Marrowworks · Marrowworks',
                'pack_qty' => 11,
                'next_delivery' => '2026-12-11',
                'preferred' => true,
                'quality_ok' => true,
                'supply_note' => 'Staff Scheduler Restaurant supply 3 · Wei Wong Marrowworks · Marrowworks is a restaurant row for Marrowworks in Hanoi, Vietnam. The amount on this row is 1823.00 VND. It belongs on the Suppliers · Staff Scheduler Restaurant book and is not reused by another application.'
            ]
        );
        StaffSchedulerRestaurantSupply::query()->updateOrCreate(
            ['supplier_name' => 'Staff Scheduler Restaurant supply 4 · Haruto Chen Marrowworks · Marrowworks'],
            [
                'supplier_name' => 'Staff Scheduler Restaurant supply 4 · Haruto Chen Marrowworks · Marrowworks',
                'pack_qty' => 16,
                'next_delivery' => '2026-12-12',
                'preferred' => false,
                'quality_ok' => false,
                'supply_note' => 'Staff Scheduler Restaurant supply 4 · Haruto Chen Marrowworks · Marrowworks is a restaurant row for Marrowworks in Hanoi, Vietnam. The amount on this row is 1847.00 VND. It belongs on the Suppliers · Staff Scheduler Restaurant book and is not reused by another application.'
            ]
        );
        StaffSchedulerRestaurantDiary::query()->updateOrCreate(
            ['entry_title' => 'Staff Scheduler Restaurant diary 1 · Linh Wong Marrowworks · Marrowworks'],
            [
                'entry_title' => 'Staff Scheduler Restaurant diary 1 · Linh Wong Marrowworks · Marrowworks',
                'owner_name' => 'Linh Wong Marrowworks',
                'severity' => 'info',
                'witness_name' => 'Linh Wong Marrowworks',
                'cost_impact' => 1786.00,
                'next_step' => 'Hanoi Next step 1'
            ]
        );
        StaffSchedulerRestaurantDiary::query()->updateOrCreate(
            ['entry_title' => 'Staff Scheduler Restaurant diary 2 · Jiwoo Chen Marrowworks · Marrowworks'],
            [
                'entry_title' => 'Staff Scheduler Restaurant diary 2 · Jiwoo Chen Marrowworks · Marrowworks',
                'owner_name' => 'Jiwoo Chen Marrowworks',
                'severity' => 'watch',
                'witness_name' => 'Jiwoo Chen Marrowworks',
                'cost_impact' => 1810.00,
                'next_step' => 'Hanoi Next step 2'
            ]
        );
        StaffSchedulerRestaurantDiary::query()->updateOrCreate(
            ['entry_title' => 'Staff Scheduler Restaurant diary 3 · An Wong Marrowworks · Marrowworks'],
            [
                'entry_title' => 'Staff Scheduler Restaurant diary 3 · An Wong Marrowworks · Marrowworks',
                'owner_name' => 'An Wong Marrowworks',
                'severity' => 'act',
                'witness_name' => 'An Wong Marrowworks',
                'cost_impact' => 1834.00,
                'next_step' => 'Hanoi Next step 3'
            ]
        );
        StaffSchedulerRestaurantDiary::query()->updateOrCreate(
            ['entry_title' => 'Staff Scheduler Restaurant diary 4 · Riku Chen Marrowworks · Marrowworks'],
            [
                'entry_title' => 'Staff Scheduler Restaurant diary 4 · Riku Chen Marrowworks · Marrowworks',
                'owner_name' => 'Riku Chen Marrowworks',
                'severity' => 'stop',
                'witness_name' => 'Riku Chen Marrowworks',
                'cost_impact' => 1858.00,
                'next_step' => 'Hanoi Next step 4'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'staff-scheduler-restaurant-open'],
            [
                'title' => 'How Marrowworks opens Staff Scheduler Restaurant',
                'excerpt' => 'Staff Scheduler Restaurant is the operating desk Marrowworks uses in Hanoi for restaurant work: customers, stock, money, and the people on the kitchen.',
                'body' => 'Marrowworks in Hanoi runs Staff Scheduler Restaurant from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'staff-scheduler-restaurant-monday'],
            [
                'title' => 'Staff Scheduler Restaurant Monday checklist',
                'category' => 'restaurant',
                'body' => 'Open Staff Scheduler Restaurant, then Money · Marrowworks, then Diary · Marrowworks. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
