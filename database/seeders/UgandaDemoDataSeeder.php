<?php

namespace Database\Seeders;

use App\Models\Complaint;
use App\Models\Invoice;
use App\Models\Notice;
use App\Models\Payment;
use App\Models\Property;
use App\Models\Receipt;
use App\Models\SystemSetting;
use App\Models\Unit;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UgandaDemoDataSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::query()->updateOrCreate(
            ['email' => 'admin@tenpay.com'],
            [
                'name' => 'System Admin',
                'phone' => '+256700000001',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'status' => 'active',
            ],
        );

        $kibenge = User::query()->updateOrCreate(
            ['email' => 'bulasiokibenge@gmail.com'],
            [
                'name' => 'Kibenge Victor Bulasio',
                'phone' => '+256772123456',
                'password' => Hash::make('password'),
                'role' => 'landlord',
                'status' => 'active',
            ],
        );

        $landlords = collect([
            $kibenge,
            User::query()->updateOrCreate(
                ['email' => 'namutebi.grace@tenpay.ug'],
                [
                    'name' => 'Namutebi Grace',
                    'phone' => '+256701222333',
                    'password' => Hash::make('password'),
                    'role' => 'landlord',
                    'status' => 'active',
                ],
            ),
            User::query()->updateOrCreate(
                ['email' => 'okello.james@tenpay.ug'],
                [
                    'name' => 'Okello James',
                    'phone' => '+256782444555',
                    'password' => Hash::make('password'),
                    'role' => 'landlord',
                    'status' => 'pending',
                ],
            ),
        ]);

        $tenants = collect([
            User::query()->updateOrCreate(['email' => 'mugabi.isaac@tenpay.ug'], ['name' => 'Mugabi Isaac Sooma', 'phone' => '+256754111222', 'password' => Hash::make('password'), 'role' => 'tenant', 'status' => 'active']),
            User::query()->updateOrCreate(['email' => 'nakato.sarah@tenpay.ug'], ['name' => 'Nakato Sarah', 'phone' => '+256701333444', 'password' => Hash::make('password'), 'role' => 'tenant', 'status' => 'active']),
            User::query()->updateOrCreate(['email' => 'kato.brian@tenpay.ug'], ['name' => 'Kato Brian', 'phone' => '+256776555666', 'password' => Hash::make('password'), 'role' => 'tenant', 'status' => 'active']),
            User::query()->updateOrCreate(['email' => 'akello.mercy@tenpay.ug'], ['name' => 'Akello Mercy', 'phone' => '+256789777888', 'password' => Hash::make('password'), 'role' => 'tenant', 'status' => 'active']),
            User::query()->updateOrCreate(['email' => 'tumusiime.paul@tenpay.ug'], ['name' => 'Tumusiime Paul', 'phone' => '+256752999000', 'password' => Hash::make('password'), 'role' => 'tenant', 'status' => 'suspended']),
            User::query()->updateOrCreate(['email' => 'nassuna.joan@tenpay.ug'], ['name' => 'Nassuna Joan', 'phone' => '+256704121212', 'password' => Hash::make('password'), 'role' => 'tenant', 'status' => 'active']),
        ]);

        $properties = collect([
            Property::query()->updateOrCreate(['name' => 'Kiwatule Heights'], ['landlord_id' => $kibenge->id, 'type' => 'apartment', 'address' => 'Kiwatule Road, near Ntinda', 'city' => 'Kampala', 'status' => 'active', 'description' => 'Modern apartments close to Ntinda and Naalya.']),
            Property::query()->updateOrCreate(['name' => 'Munyonyo Lake View Rentals'], ['landlord_id' => $kibenge->id, 'type' => 'residential', 'address' => 'Munyonyo, Ggaba Road', 'city' => 'Kampala', 'status' => 'active', 'description' => 'Self-contained rentals near Lake Victoria.']),
            Property::query()->updateOrCreate(['name' => 'Mukono Central Shops'], ['landlord_id' => $kibenge->id, 'type' => 'commercial', 'address' => 'Kayunga Road, Mukono Central', 'city' => 'Mukono', 'status' => 'active', 'description' => 'Commercial units for retail businesses.']),
            Property::query()->updateOrCreate(['name' => 'Mbarara High Street Arcade'], ['landlord_id' => $landlords[1]->id, 'type' => 'commercial', 'address' => 'High Street', 'city' => 'Mbarara', 'status' => 'active', 'description' => 'Retail arcade in Mbarara town.']),
        ]);

        $unitData = [
            [$properties[0], 'A1', 'Two Bedroom', 850000, $tenants[0], 'occupied'],
            [$properties[0], 'A2', 'One Bedroom', 600000, $tenants[1], 'occupied'],
            [$properties[0], 'A3', 'Bedsitter', 350000, null, 'vacant'],
            [$properties[1], 'B1', 'Two Bedroom', 750000, $tenants[2], 'occupied'],
            [$properties[1], 'B2', 'Single Room', 280000, null, 'maintenance'],
            [$properties[1], 'B3', 'One Bedroom', 500000, null, 'vacant'],
            [$properties[2], 'Shop 01', 'Retail Shop', 1200000, $tenants[3], 'occupied'],
            [$properties[2], 'Shop 02', 'Retail Shop', 1000000, null, 'vacant'],
            [$properties[3], 'Stall 12', 'Retail Stall', 450000, $tenants[5], 'occupied'],
        ];

        $units = collect();
        foreach ($unitData as [$property, $name, $type, $rent, $tenant, $status]) {
            $units->push(Unit::query()->updateOrCreate(
                ['property_id' => $property->id, 'name' => $name],
                [
                    'tenant_id' => $tenant?->id,
                    'type' => $type,
                    'rent_amount' => $rent,
                    'status' => $status,
                    'description' => $type . ' unit in ' . $property->name,
                ],
            ));
        }

        $occupiedUnits = $units->filter(fn (Unit $unit) => filled($unit->tenant_id));
        foreach ($occupiedUnits as $index => $unit) {
            $invoice = Invoice::query()->updateOrCreate(
                ['invoice_number' => 'INV-' . now()->format('Ym') . '-' . str_pad((string) ($index + 1), 5, '0', STR_PAD_LEFT)],
                [
                    'tenant_id' => $unit->tenant_id,
                    'unit_id' => $unit->id,
                    'billing_period' => now()->startOfMonth(),
                    'amount' => $unit->rent_amount,
                    'paid_amount' => $index % 3 === 0 ? $unit->rent_amount : ($index % 3 === 1 ? $unit->rent_amount / 2 : 0),
                    'due_date' => now()->startOfMonth()->addDays(9),
                    'status' => $index % 3 === 0 ? 'paid' : ($index % 3 === 1 ? 'partially_paid' : 'pending'),
                    'notes' => 'Monthly rent for ' . now()->format('F Y'),
                ],
            );

            if ($invoice->paid_amount > 0) {
                $payment = Payment::query()->updateOrCreate(
                    ['reference' => 'MTN-' . now()->format('Ym') . '-' . str_pad((string) ($index + 1), 5, '0', STR_PAD_LEFT)],
                    [
                        'invoice_id' => $invoice->id,
                        'tenant_id' => $unit->tenant_id,
                        'amount' => $invoice->paid_amount,
                        'method' => 'mobile_money',
                        'provider' => $index % 2 === 0 ? 'MTN MoMo' : 'Airtel Money',
                        'status' => 'successful',
                        'paid_at' => now()->subDays($index + 1),
                    ],
                );

                Receipt::query()->updateOrCreate(
                    ['receipt_number' => 'RCT-' . now()->format('Ym') . '-' . str_pad((string) ($index + 1), 5, '0', STR_PAD_LEFT)],
                    [
                        'payment_id' => $payment->id,
                        'amount' => $payment->amount,
                        'issued_at' => $payment->paid_at,
                    ],
                );
            }
        }

        Complaint::query()->updateOrCreate(['subject' => 'Water pressure is low in bathroom'], ['tenant_id' => $tenants[0]->id, 'unit_id' => $units[0]->id, 'category' => 'water', 'priority' => 'medium', 'status' => 'open', 'description' => 'Water pressure has been low every morning for the past three days.']);
        Complaint::query()->updateOrCreate(['subject' => 'Security light not working'], ['tenant_id' => $tenants[1]->id, 'unit_id' => $units[1]->id, 'category' => 'security', 'priority' => 'high', 'status' => 'in_progress', 'description' => 'The security light near the gate is off at night.']);
        Complaint::query()->updateOrCreate(['subject' => 'Shop shutter needs repair'], ['tenant_id' => $tenants[3]->id, 'unit_id' => $units[6]->id, 'category' => 'repairs', 'priority' => 'urgent', 'status' => 'open', 'description' => 'The front shutter is difficult to close after business hours.']);

        Notice::query()->updateOrCreate(['title' => 'Rent payment reminder'], ['author_id' => $kibenge->id, 'target' => 'tenants', 'body' => 'Please clear your rent by the 10th of this month to avoid late payment follow-up.', 'published_at' => now()]);
        Notice::query()->updateOrCreate(['title' => 'Plumbing inspection at Kiwatule Heights'], ['author_id' => $kibenge->id, 'property_id' => $properties[0]->id, 'target' => 'property', 'body' => 'A plumber will inspect all water lines on Saturday from 10:00 AM.', 'published_at' => now()->subDay()]);

        SystemSetting::query()->updateOrCreate(['key' => 'default_currency'], ['value' => 'UGX', 'group' => 'billing', 'is_public' => true]);
        SystemSetting::query()->updateOrCreate(['key' => 'rent_due_day'], ['value' => '10', 'group' => 'billing', 'is_public' => false]);
        SystemSetting::query()->updateOrCreate(['key' => 'support_phone'], ['value' => '+256700000001', 'group' => 'general', 'is_public' => true]);
    }
}
