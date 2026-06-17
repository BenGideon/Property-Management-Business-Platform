<?php

namespace Database\Seeders;

use App\Enums\LeaseStatus;
use App\Enums\PaymentStatus;
use App\Enums\UnitStatus;
use App\Enums\WorkOrderPriority;
use App\Enums\WorkOrderStatus;
use App\Models\Building;
use App\Models\Lease;
use App\Models\Payment;
use App\Models\Property;
use App\Models\Resident;
use App\Models\Unit;
use App\Models\User;
use App\Models\Vendor;
use App\Models\WorkOrder;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function (): void {
            $permissions = [
                'manage-users',
                'manage-properties',
                'manage-residents',
                'manage-leases',
                'manage-work-orders',
                'manage-payments',
                'view-resident-portal',
            ];

            foreach ($permissions as $permission) {
                Permission::firstOrCreate(['name' => $permission, 'guard_name' => 'web']);
            }

            $superAdmin = Role::firstOrCreate(['name' => 'super-admin', 'guard_name' => 'web']);
            $manager = Role::firstOrCreate(['name' => 'property-manager', 'guard_name' => 'web']);
            $staff = Role::firstOrCreate(['name' => 'staff', 'guard_name' => 'web']);
            $maintenance = Role::firstOrCreate(['name' => 'maintenance-technician', 'guard_name' => 'web']);
            $residentRole = Role::firstOrCreate(['name' => 'resident', 'guard_name' => 'web']);

            $superAdmin->syncPermissions($permissions);
            $manager->syncPermissions(array_diff($permissions, ['view-resident-portal']));
            $staff->syncPermissions(['manage-residents', 'manage-work-orders', 'manage-payments']);
            $maintenance->syncPermissions(['manage-work-orders']);
            $residentRole->syncPermissions(['view-resident-portal']);

            $admin = User::firstOrCreate(['email' => 'admin@example.com'], ['name' => 'Avery Admin', 'password' => Hash::make('password')]);
            $admin->assignRole('super-admin');

            $ben = User::firstOrCreate(['email' => 'Ben@gmail.com'], ['name' => 'Ben', 'password' => Hash::make('789456')]);
            $ben->assignRole('super-admin');

            $managerUser = User::firstOrCreate(['email' => 'manager@example.com'], ['name' => 'Morgan Manager', 'password' => Hash::make('password')]);
            $managerUser->assignRole('property-manager');

            $tech = User::firstOrCreate(['email' => 'tech@example.com'], ['name' => 'Taylor Technician', 'password' => Hash::make('password')]);
            $tech->assignRole('maintenance-technician');

            $properties = collect([
                ['name' => 'Oak Ridge Apartments', 'address' => '100 Oak Ridge Dr', 'city' => 'Austin', 'state' => 'TX', 'zip' => '78701', 'phone' => '512-555-0142'],
                ['name' => 'Cedar Flats', 'address' => '240 Cedar St', 'city' => 'Dallas', 'state' => 'TX', 'zip' => '75201', 'phone' => '214-555-0188'],
                ['name' => 'Riverbend Villas', 'address' => '88 Riverbend Way', 'city' => 'San Antonio', 'state' => 'TX', 'zip' => '78205', 'phone' => '210-555-0191'],
            ])->map(fn (array $data) => Property::create($data + ['phone' => '555-0100', 'status' => 'active']));

            $vendors = collect([
                ['name' => 'Lone Star Plumbing Co.', 'category' => 'plumbing', 'email' => 'dispatch@lonestarplumbing.test', 'phone' => '512-555-1120'],
                ['name' => 'BrightGrid Electrical', 'category' => 'electrical', 'email' => 'service@brightgrid.test', 'phone' => '214-555-1184'],
                ['name' => 'ClimateWorks HVAC', 'category' => 'hvac', 'email' => 'support@climateworks.test', 'phone' => '210-555-1448'],
                ['name' => 'Greenline Groundskeeping', 'category' => 'landscaping', 'email' => 'crew@greenline.test', 'phone' => '512-555-1702'],
                ['name' => 'SparkleTurn Cleaning', 'category' => 'cleaning', 'email' => 'ops@sparkleturn.test', 'phone' => '469-555-1309'],
                ['name' => 'SecureEntry Locksmiths', 'category' => 'security', 'email' => 'help@secureentry.test', 'phone' => '737-555-1622'],
                ['name' => 'ClearPane Glass Repair', 'category' => 'windows', 'email' => 'repairs@clearpane.test', 'phone' => '972-555-1286'],
                ['name' => 'Metro Appliance Service', 'category' => 'appliance', 'email' => 'dispatch@metroappliance.test', 'phone' => '830-555-1554'],
            ])->map(fn (array $data) => Vendor::create($data + ['status' => 'active']));

            $units = collect();
            foreach ($properties as $property) {
                foreach (range(1, 2) as $buildingNumber) {
                    $building = Building::create(['property_id' => $property->id, 'name' => "Building {$buildingNumber}", 'status' => 'active']);
                    foreach (range(1, 10) as $unitNumber) {
                        $units->push(Unit::create([
                            'property_id' => $property->id,
                            'building_id' => $building->id,
                            'unit_number' => "{$buildingNumber}0{$unitNumber}",
                            'bedrooms' => rand(1, 3),
                            'bathrooms' => rand(1, 2),
                            'rent_amount' => rand(110000, 240000),
                            'status' => UnitStatus::Vacant,
                        ]));
                    }
                }
            }

            $residentProfiles = [
                ['Maya', 'Hernandez', 'maya.hernandez@example.com', '512-555-2011'],
                ['Ethan', 'Brooks', 'ethan.brooks@example.com', '512-555-2012'],
                ['Priya', 'Shah', 'priya.shah@example.com', '512-555-2013'],
                ['Noah', 'Williams', 'noah.williams@example.com', '512-555-2014'],
                ['Sofia', 'Martinez', 'sofia.martinez@example.com', '512-555-2015'],
                ['Marcus', 'Johnson', 'marcus.johnson@example.com', '214-555-2021'],
                ['Ava', 'Chen', 'ava.chen@example.com', '214-555-2022'],
                ['Liam', 'OConnor', 'liam.oconnor@example.com', '214-555-2023'],
                ['Nadia', 'Rahman', 'nadia.rahman@example.com', '214-555-2024'],
                ['Caleb', 'Turner', 'caleb.turner@example.com', '214-555-2025'],
                ['Grace', 'Kim', 'grace.kim@example.com', '210-555-2031'],
                ['Julian', 'Reed', 'julian.reed@example.com', '210-555-2032'],
                ['Amara', 'Okafor', 'amara.okafor@example.com', '210-555-2033'],
                ['Owen', 'Parker', 'owen.parker@example.com', '210-555-2034'],
                ['Isabella', 'Nguyen', 'isabella.nguyen@example.com', '210-555-2035'],
                ['Daniel', 'Morgan', 'daniel.morgan@example.com', '512-555-2041'],
                ['Leah', 'Bennett', 'leah.bennett@example.com', '512-555-2042'],
                ['Mateo', 'Garcia', 'mateo.garcia@example.com', '512-555-2043'],
                ['Chloe', 'Adams', 'chloe.adams@example.com', '512-555-2044'],
                ['Andre', 'Wallace', 'andre.wallace@example.com', '512-555-2045'],
                ['Hannah', 'Foster', 'hannah.foster@example.com', '214-555-2051'],
                ['Ravi', 'Patel', 'ravi.patel@example.com', '214-555-2052'],
                ['Elena', 'Morales', 'elena.morales@example.com', '214-555-2053'],
                ['Miles', 'Carter', 'miles.carter@example.com', '214-555-2054'],
                ['Zoe', 'Sullivan', 'zoe.sullivan@example.com', '214-555-2055'],
                ['Jasmine', 'Price', 'jasmine.price@example.com', '210-555-2061'],
                ['Theo', 'Bishop', 'theo.bishop@example.com', '210-555-2062'],
                ['Mina', 'Kobayashi', 'mina.kobayashi@example.com', '210-555-2063'],
                ['Carlos', 'Rivera', 'carlos.rivera@example.com', '210-555-2064'],
                ['Tessa', 'Miller', 'tessa.miller@example.com', '210-555-2065'],
            ];

            $workOrderTemplates = [
                ['Kitchen sink backing up during dinner prep', 'Resident reports slow drainage and water pooling under the cabinet.', WorkOrderPriority::High, WorkOrderStatus::Submitted],
                ['Bedroom window will not lock', 'Latch is loose and the resident is concerned about overnight security.', WorkOrderPriority::Medium, WorkOrderStatus::Assigned],
                ['AC blowing warm air', 'Indoor temperature is above 82 degrees and the compressor is not cycling.', WorkOrderPriority::Emergency, WorkOrderStatus::InProgress],
                ['Dishwasher leaking from lower seal', 'Water appears after each cycle and is spreading toward the pantry.', WorkOrderPriority::High, WorkOrderStatus::Submitted],
                ['Hallway light flickering', 'Fixture flickers intermittently near the unit entrance.', WorkOrderPriority::Low, WorkOrderStatus::Assigned],
                ['Garbage disposal jammed', 'Disposal hums but does not spin; resident stopped using it.', WorkOrderPriority::Medium, WorkOrderStatus::Submitted],
                ['Toilet running continuously', 'Tank does not refill properly and water has been running overnight.', WorkOrderPriority::Medium, WorkOrderStatus::Completed],
                ['Washer making loud spin-cycle noise', 'Resident reports banging during high-speed spin cycle.', WorkOrderPriority::Medium, WorkOrderStatus::Assigned],
                ['Front door weather stripping damaged', 'Visible gap under door is letting air and insects in.', WorkOrderPriority::Low, WorkOrderStatus::Submitted],
                ['Smoke detector chirping after battery change', 'Detector continues to chirp every minute after resident replaced battery.', WorkOrderPriority::High, WorkOrderStatus::InProgress],
            ];

            foreach ($residentProfiles as $index => [$firstName, $lastName, $email, $phone]) {
                $i = $index + 1;
                $user = User::create(['name' => "{$firstName} {$lastName}", 'email' => $email, 'password' => Hash::make('password')]);
                $user->assignRole('resident');
                $resident = Resident::create([
                    'user_id' => $user->id,
                    'first_name' => $firstName,
                    'last_name' => $lastName,
                    'email' => $email,
                    'phone' => $phone,
                    'emergency_contact' => 'Emergency contact '.$lastName.' - '.$phone,
                ]);

                if ($i <= 25) {
                    $unit = $units->shift();
                    $unit->update(['status' => UnitStatus::Occupied]);
                    $leaseStart = now()->subMonths(($i % 6) + 1)->startOfMonth();
                    $lease = Lease::create([
                        'resident_id' => $resident->id,
                        'unit_id' => $unit->id,
                        'lease_start' => $leaseStart,
                        'lease_end' => $leaseStart->copy()->addYear(),
                        'monthly_rent' => $unit->rent_amount,
                        'deposit_amount' => $unit->rent_amount,
                        'status' => LeaseStatus::Active,
                    ]);

                    $isOverdue = in_array($i, [5, 10, 15, 20, 25], true);
                    $isPartial = in_array($i, [3, 8, 13, 18, 23], true);
                    Payment::create([
                        'resident_id' => $resident->id,
                        'lease_id' => $lease->id,
                        'amount_due' => $unit->rent_amount,
                        'amount_paid' => $isOverdue ? 0 : ($isPartial ? (int) round($unit->rent_amount * 0.45) : $unit->rent_amount),
                        'due_date' => $isOverdue ? now()->subDays(12) : now()->addDays(($i % 9) + 1),
                        'paid_at' => $isOverdue ? null : now()->subDays($i % 4),
                        'status' => $isOverdue ? PaymentStatus::Overdue : ($isPartial ? PaymentStatus::Partial : PaymentStatus::Paid),
                        'memo' => $isOverdue ? 'June rent balance outstanding' : 'Monthly rent payment',
                    ]);

                    $ticket = $workOrderTemplates[$index % count($workOrderTemplates)];
                    WorkOrder::create([
                        'resident_id' => $resident->id,
                        'unit_id' => $unit->id,
                        'assigned_user_id' => $tech->id,
                        'title' => $ticket[0],
                        'description' => $ticket[1],
                        'priority' => $ticket[2],
                        'status' => $ticket[3],
                        'assigned_at' => $ticket[3] === WorkOrderStatus::Submitted ? null : now()->subHours(($i % 8) + 1),
                        'completed_at' => $ticket[3] === WorkOrderStatus::Completed ? now()->subHours(2) : null,
                    ]);
                }
            }
        });
    }
}
