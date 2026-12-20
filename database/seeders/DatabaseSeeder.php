<?php

namespace Database\Seeders;

use App\Models\Building;
use App\Models\Category;
use App\Models\Report;
use App\Models\ReportUpdate;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the UniFix database with demo users, buildings, categories,
     * and sample facility reports with complete audit trails.
     */
    public function run(): void
    {
        // 1. Seed Users (passwords are hashed via bcrypt)
        $admin = User::updateOrCreate(
            ['email' => 'admin@campus.edu'],
            [
                'name' => 'System Administrator',
                'password' => Hash::make('Admin@123456'),
                'role' => User::ROLE_ADMIN,
                'phone' => '555-0100',
                'department_or_id' => 'Facilities Management',
            ]
        );

        $maintAlex = User::updateOrCreate(
            ['email' => 'maint.alex@campus.edu'],
            [
                'name' => 'Marcus Vance',
                'password' => Hash::make('Maint@123456'),
                'role' => User::ROLE_MAINTENANCE,
                'phone' => '555-0114',
                'department_or_id' => 'HVAC & Plumbing Team',
            ]
        );

        $maintElena = User::updateOrCreate(
            ['email' => 'maint.elena@campus.edu'],
            [
                'name' => 'Elena Ramos',
                'password' => Hash::make('Maint@123456'),
                'role' => User::ROLE_MAINTENANCE,
                'phone' => '555-0118',
                'department_or_id' => 'Electrical & Structural Team',
            ]
        );

        $student = User::updateOrCreate(
            ['email' => 'student.jane@campus.edu'],
            [
                'name' => 'Jane Doe',
                'password' => Hash::make('Student@123456'),
                'role' => User::ROLE_REPORTER,
                'phone' => '555-0199',
                'department_or_id' => 'STU-2024-8841',
            ]
        );

        // 2. Seed Campus Buildings
        $buildingsData = [
            ['name' => 'Engineering Complex', 'code' => 'ENG', 'description' => 'Main faculty building and mechanical/electrical labs'],
            ['name' => 'Science Center', 'code' => 'SCI', 'description' => 'Chemistry, physics, and biological research wings'],
            ['name' => 'University Library', 'code' => 'LIB', 'description' => 'Four-floor main academic library and study suites'],
            ['name' => 'Student Union', 'code' => 'STU', 'description' => 'Dining, campus services, and student association offices'],
            ['name' => 'North Residential Hall', 'code' => 'NRH', 'description' => 'Undergraduate dormitory towers A & B'],
            ['name' => 'Athletics & Recreation Center', 'code' => 'ARC', 'description' => 'Gymnasium, indoor pool, and athletic courts'],
        ];

        $buildings = [];
        foreach ($buildingsData as $data) {
            $buildings[$data['code']] = Building::updateOrCreate(['code' => $data['code']], $data);
        }

        // 3. Seed Issue Categories
        $categoriesData = [
            ['name' => 'Electrical & Lighting', 'description' => 'Flickering lights, broken outlets, tripped breakers, fixture faults'],
            ['name' => 'Plumbing & Restrooms', 'description' => 'Leaks, clogged toilets/drains, low water pressure, broken faucets'],
            ['name' => 'HVAC & Climate Control', 'description' => 'No heat, AC failure, abnormal thermostat behavior, ventilation noise'],
            ['name' => 'Doors, Windows & Locks', 'description' => 'Stuck doors, broken latches, cracked glass, handle damage'],
            ['name' => 'Furniture & Fixtures', 'description' => 'Broken desks, damaged chairs, fallen whiteboards, loose shelving'],
            ['name' => 'Structural & Safety Hazard', 'description' => 'Water damage, loose ceiling tiles, handrail instability, trip hazards'],
        ];

        $categories = [];
        foreach ($categoriesData as $data) {
            $categories[$data['name']] = Category::updateOrCreate(['name' => $data['name']], $data);
        }

        // 4. Seed Sample Facility Reports (idempotent)
        if (Report::withTrashed()->count() > 0) {
            return;
        }

        // Report 1: Fixed (complete before/after lifecycle)
        $r1 = Report::create([
            'ticket_code' => 'FIX-0001',
            'reporter_id' => $student->id,
            'building_id' => $buildings['ENG']->id,
            'room' => 'Rm 304 (East Wing)',
            'category_id' => $categories['Plumbing & Restrooms']->id,
            'description' => 'Heavy water leak under the washroom basin causing puddling on the floor. Water continues dripping even when valves are closed.',
            'photo_before' => 'sample_leak_before.png',
            'photo_after' => 'sample_leak_after.png',
            'status' => Report::STATUS_FIXED,
            'assigned_to' => $maintAlex->id,
            'assigned_at' => now()->subDays(3),
            'in_progress_at' => now()->subDays(2),
            'resolved_at' => now()->subDay(),
            'created_at' => now()->subDays(4),
            'updated_at' => now()->subDay(),
        ]);

        ReportUpdate::insert([
            ['report_id' => $r1->id, 'user_id' => $student->id, 'status_from' => null, 'status_to' => Report::STATUS_REPORTED, 'remarks' => 'Issue submitted by reporter with photo evidence.', 'photo_attachment' => null, 'created_at' => now()->subDays(4)],
            ['report_id' => $r1->id, 'user_id' => $admin->id, 'status_from' => Report::STATUS_REPORTED, 'status_to' => Report::STATUS_ASSIGNED, 'remarks' => 'Dispatched to Marcus Vance. High priority due to water hazard.', 'photo_attachment' => null, 'created_at' => now()->subDays(3)],
            ['report_id' => $r1->id, 'user_id' => $maintAlex->id, 'status_from' => Report::STATUS_ASSIGNED, 'status_to' => Report::STATUS_IN_PROGRESS, 'remarks' => 'Inspected basin plumbing. Shut off main supply line; replacing worn copper compression fitting.', 'photo_attachment' => null, 'created_at' => now()->subDays(2)],
            ['report_id' => $r1->id, 'user_id' => $maintAlex->id, 'status_from' => Report::STATUS_IN_PROGRESS, 'status_to' => Report::STATUS_FIXED, 'remarks' => 'Replaced valve fitting and sealed joint with silicone gasket. Verified zero leak under pressure test.', 'photo_attachment' => 'sample_leak_after.png', 'created_at' => now()->subDay()],
        ]);

        // Report 2: In Progress
        $r2 = Report::create([
            'ticket_code' => 'FIX-0002',
            'reporter_id' => $student->id,
            'building_id' => $buildings['SCI']->id,
            'room' => 'Lab B-12 (Ground Floor)',
            'category_id' => $categories['HVAC & Climate Control']->id,
            'description' => 'Central air conditioning unit shut down unexpectedly during laboratory session. Thermostat display shows error code E4 and unit makes a humming noise.',
            'photo_before' => 'sample_ac_before.png',
            'status' => Report::STATUS_IN_PROGRESS,
            'assigned_to' => $maintAlex->id,
            'assigned_at' => now()->subDays(2),
            'in_progress_at' => now()->subHours(6),
            'created_at' => now()->subDays(2),
            'updated_at' => now()->subHours(6),
        ]);

        ReportUpdate::insert([
            ['report_id' => $r2->id, 'user_id' => $student->id, 'status_from' => null, 'status_to' => Report::STATUS_REPORTED, 'remarks' => 'Submitted by student via portal.', 'photo_attachment' => null, 'created_at' => now()->subDays(2)],
            ['report_id' => $r2->id, 'user_id' => $admin->id, 'status_from' => Report::STATUS_REPORTED, 'status_to' => Report::STATUS_ASSIGNED, 'remarks' => 'Assigned to HVAC team for diagnostic checkout.', 'photo_attachment' => null, 'created_at' => now()->subDays(2)->addHour()],
            ['report_id' => $r2->id, 'user_id' => $maintAlex->id, 'status_from' => Report::STATUS_ASSIGNED, 'status_to' => Report::STATUS_IN_PROGRESS, 'remarks' => 'Tested capacitor and refrigerant line. Capacitor replaced; running load test.', 'photo_attachment' => null, 'created_at' => now()->subHours(6)],
        ]);

        // Report 3: Assigned
        $r3 = Report::create([
            'ticket_code' => 'FIX-0003',
            'reporter_id' => $student->id,
            'building_id' => $buildings['LIB']->id,
            'room' => '2nd Floor Reading Room',
            'category_id' => $categories['Electrical & Lighting']->id,
            'description' => 'Fluorescent light fixture buzzing loudly and flickering intermittently directly above study cubicles 14 through 18.',
            'photo_before' => 'sample_light_before.png',
            'status' => Report::STATUS_ASSIGNED,
            'assigned_to' => $maintElena->id,
            'assigned_at' => now()->subDay(),
            'created_at' => now()->subDay(),
            'updated_at' => now()->subDay(),
        ]);

        ReportUpdate::insert([
            ['report_id' => $r3->id, 'user_id' => $student->id, 'status_from' => null, 'status_to' => Report::STATUS_REPORTED, 'remarks' => 'Report logged by library study coordinator.', 'photo_attachment' => null, 'created_at' => now()->subDay()],
            ['report_id' => $r3->id, 'user_id' => $admin->id, 'status_from' => Report::STATUS_REPORTED, 'status_to' => Report::STATUS_ASSIGNED, 'remarks' => 'Assigned to Elena Ramos. Bring replacement T8 LED ballast.', 'photo_attachment' => null, 'created_at' => now()->subHours(20)],
        ]);

        // Report 4: Reported (unassigned)
        $r4 = Report::create([
            'ticket_code' => 'FIX-0004',
            'reporter_id' => $student->id,
            'building_id' => $buildings['STU']->id,
            'room' => 'Room 102 Side Exit',
            'category_id' => $categories['Doors, Windows & Locks']->id,
            'description' => 'Heavy fire exit latch is jammed and fails to latch closed automatically when pushed. Potential security and draft hazard.',
            'photo_before' => 'sample_door_before.png',
            'status' => Report::STATUS_REPORTED,
            'created_at' => now()->subHours(4),
            'updated_at' => now()->subHours(4),
        ]);

        ReportUpdate::create([
            'report_id' => $r4->id,
            'user_id' => $student->id,
            'status_from' => null,
            'status_to' => Report::STATUS_REPORTED,
            'remarks' => 'New submission by Jane Doe.',
            'created_at' => now()->subHours(4),
        ]);

        // Report 5: Reported & Overdue (> 7 days)
        $r5 = Report::create([
            'ticket_code' => 'FIX-0005',
            'reporter_id' => $student->id,
            'building_id' => $buildings['ARC']->id,
            'room' => 'Court B Locker Area',
            'category_id' => $categories['Structural & Safety Hazard']->id,
            'description' => 'Water stains and sagging ceiling tile observed near ventilation duct. Requires ceiling inspection and scaffolding.',
            'photo_before' => 'sample_vent_before.png',
            'status' => Report::STATUS_REPORTED,
            'created_at' => now()->subDays(9),
            'updated_at' => now()->subDays(9),
        ]);

        ReportUpdate::create([
            'report_id' => $r5->id,
            'user_id' => $student->id,
            'status_from' => null,
            'status_to' => Report::STATUS_REPORTED,
            'remarks' => 'Initial report submitted 9 days ago.',
            'created_at' => now()->subDays(9),
        ]);
    }
}
