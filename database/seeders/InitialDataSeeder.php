<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Organization;
use App\Models\Event;
use App\Models\Announcement;
use Illuminate\Support\Facades\Hash;

class InitialDataSeeder extends Seeder
{
    public function run(): void
    {
        // Create Admin User
        $admin = User::create([
            'name' => 'System Administrator',
            'first_name' => 'System',
            'last_name' => 'Administrator',
            'email' => 'admin@csucc.edu.ph',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
            'status' => 'active',
        ]);

        // Create Organizations
        $csOrg = Organization::create([
            'name' => 'Computer Science Department',
            'description' => 'Official Computer Science department organization',
            'category' => 'Department',
            'contact_email' => 'cs@csucc.edu.ph',
            'contact_phone' => '+63 123 456 7890',
            'status' => 'active',
        ]);

        $itOrg = Organization::create([
            'name' => 'Information Technology Club',
            'description' => 'Student organization for IT enthusiasts',
            'category' => 'Club',
            'contact_email' => 'it@csucc.edu.ph',
            'contact_phone' => '+63 123 456 7891',
            'status' => 'active',
        ]);

        $baOrg = Organization::create([
            'name' => 'Business Administration Society',
            'description' => 'Organization for Business Administration students and alumni',
            'category' => 'Society',
            'contact_email' => 'ba@csucc.edu.ph',
            'contact_phone' => '+63 123 456 7892',
            'status' => 'active',
        ]);

        // Create Sub-Admins
        $csSubAdmin = User::create([
            'name' => 'CS Department Admin',
            'first_name' => 'CS Department',
            'last_name' => 'Admin',
            'email' => 'cs.admin@csucc.edu.ph',
            'password' => Hash::make('subadmin123'),
            'role' => 'sub_admin',
            'status' => 'active',
            'organization_id' => $csOrg->id,
        ]);

        $csOrg->update(['admin_id' => $csSubAdmin->id]);

        $itSubAdmin = User::create([
            'name' => 'IT Club Admin',
            'first_name' => 'IT Club',
            'last_name' => 'Admin',
            'email' => 'it.admin@csucc.edu.ph',
            'password' => Hash::make('subadmin123'),
            'role' => 'sub_admin',
            'status' => 'active',
            'organization_id' => $itOrg->id,
        ]);

        $itOrg->update(['admin_id' => $itSubAdmin->id]);

        // Create Alumni Users
        $alumni1 = User::create([
            'name' => 'John Doe',
            'first_name' => 'John',
            'middle_name' => 'M',
            'last_name' => 'Doe',
            'email' => 'john.doe@alumni.csucc.edu.ph',
            'password' => Hash::make('alumni123'),
            'role' => 'alumni',
            'status' => 'active',
            'student_number' => '2020-0001',
            'contact_number' => '+63 912 345 6789',
            'course' => 'Bachelor of Science in Computer Science',
            'batch_year' => '2020',
            'organization_id' => $csOrg->id,
            'employer' => 'Tech Company Inc.',
            'position' => 'Software Developer',
            'employment_status' => 'employed',
        ]);

        $alumni2 = User::create([
            'name' => 'Jane Smith',
            'first_name' => 'Jane',
            'last_name' => 'Smith',
            'email' => 'jane.smith@alumni.csucc.edu.ph',
            'password' => Hash::make('alumni123'),
            'role' => 'alumni',
            'status' => 'active',
            'student_number' => '2020-0002',
            'contact_number' => '+63 912 345 6790',
            'course' => 'Bachelor of Science in Information Technology',
            'batch_year' => '2020',
            'organization_id' => $itOrg->id,
            'employer' => 'Digital Solutions Ltd.',
            'position' => 'Web Developer',
            'employment_status' => 'employed',
        ]);

        // Create pending alumni for approval demo
        User::create([
            'name' => 'Michael Brown',
            'first_name' => 'Michael',
            'last_name' => 'Brown',
            'email' => 'michael.brown@alumni.csucc.edu.ph',
            'password' => Hash::make('alumni123'),
            'role' => 'alumni',
            'status' => 'pending',
            'student_number' => '2021-0001',
            'course' => 'Bachelor of Science in Computer Science',
            'batch_year' => '2021',
        ]);

        // Create Events
        Event::create([
            'title' => 'Annual Alumni Homecoming 2025',
            'description' => 'Join us for our annual homecoming celebration!',
            'venue' => 'CSU Cabadbaran Main Auditorium',
            'event_date' => now()->addDays(30),
            'type' => 'university',
            'status' => 'approved',
            'created_by' => $admin->id,
            'target_audience' => 'all',
        ]);

        Event::create([
            'title' => 'CS Department Tech Summit 2025',
            'description' => 'Annual technology summit featuring industry leaders and innovation showcase',
            'venue' => 'Engineering Building Hall',
            'event_date' => now()->addDays(45),
            'type' => 'organization',
            'status' => 'approved',
            'organization_id' => $csOrg->id,
            'created_by' => $csSubAdmin->id,
            'target_audience' => 'cs',
        ]);

        Event::create([
            'title' => 'IT Career Fair 2025',
            'description' => 'Connect with top employers in the IT industry',
            'venue' => 'University Gymnasium',
            'event_date' => now()->addDays(60),
            'type' => 'organization',
            'status' => 'approved',
            'organization_id' => $itOrg->id,
            'created_by' => $itSubAdmin->id,
        ]);

        // Pending event for approval demo
        Event::create([
            'title' => 'Proposed Multi-Department Collaboration',
            'description' => 'A proposed university-wide collaborative event',
            'venue' => 'Main Campus Grounds',
            'event_date' => now()->addDays(90),
            'type' => 'university',
            'status' => 'pending',
            'organization_id' => $csOrg->id,
            'created_by' => $csSubAdmin->id,
        ]);

        // Create Announcements
        Announcement::create([
            'title' => 'Welcome to the Alumni Portal',
            'content' => 'We are pleased to announce the launch of our new Alumni Engagement and Tracking System. Stay connected with your alma mater!',
            'type' => 'global',
            'status' => 'active',
            'created_by' => $admin->id,
            'published_at' => now(),
        ]);

        Announcement::create([
            'title' => 'CS Department Newsletter - January 2025',
            'content' => 'Check out the latest updates from the Computer Science department, including faculty achievements and student projects.',
            'type' => 'organization',
            'status' => 'active',
            'organization_id' => $csOrg->id,
            'created_by' => $csSubAdmin->id,
            'published_at' => now(),
        ]);

        Announcement::create([
            'title' => 'Spring Semester Registration Open',
            'content' => 'Registration for the Spring 2025 semester is now open. Please complete your registration before the deadline.',
            'type' => 'global',
            'status' => 'active',
            'created_by' => $admin->id,
            'published_at' => now()->subDays(2),
        ]);
    }
}
