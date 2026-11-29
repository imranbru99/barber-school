<?php

namespace Database\Seeders;

use App\Models\Appointment;
use App\Models\Customer;
use App\Models\Invoice;
use App\Models\KnowledgeArticle;
use App\Models\Payment;
use App\Models\Post;
use App\Models\Product;
use App\Models\Project;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['admin', 'manager', 'staff'] as $role) {
            Role::findOrCreate($role);
        }

        $admin = User::query()->updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '(313) 555-0189',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@clipwright.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(313) 555-0189',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'admissions@clipwright.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(313) 555-0189',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Clipwright Barber Academy',
            'company_phone' => '(313) 555-0189',
            'company_email' => 'hello@clipwright.example',
            'whatsapp' => '13135550189',
            'service_area' => 'Detroit, Dearborn, Royal Oak & Metro Detroit',
            'tax_rate' => '6.00',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Fundamentals Seat', 'sku' => 'BRB-FUND', 'category' => 'service', 'unit_cost' => 500, 'unit_price' => 7800, 'stock_qty' => 999],
            ['name' => 'Fade Lab Block', 'sku' => 'BRB-FADE', 'category' => 'service', 'unit_cost' => 40, 'unit_price' => 280, 'stock_qty' => 999],
            ['name' => 'Shave Clinic Seat', 'sku' => 'BRB-SHAVE', 'category' => 'service', 'unit_cost' => 30, 'unit_price' => 190, 'stock_qty' => 999],
            ['name' => 'Apprenticeship Block', 'sku' => 'BRB-APP', 'category' => 'service', 'unit_cost' => 120, 'unit_price' => 960, 'stock_qty' => 999],
            ['name' => 'Clipper Kit Bundle', 'sku' => 'EQ-CLIP', 'category' => 'equipment', 'unit_cost' => 85, 'unit_price' => 0, 'stock_qty' => 35],
            ['name' => 'Cape & Guard Pack', 'sku' => 'SUP-CAPE', 'category' => 'supplies', 'unit_cost' => 22, 'unit_price' => 55, 'stock_qty' => 90],
            ['name' => 'Board Prep Block', 'sku' => 'BRB-BOARD', 'category' => 'service', 'unit_cost' => 35, 'unit_price' => 240, 'stock_qty' => 999],
            ['name' => 'Business Workshop Seat', 'sku' => 'BRB-BIZ', 'category' => 'service', 'unit_cost' => 20, 'unit_price' => 149, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Malik Brooks', 'email' => 'malik@example.com', 'phone' => '(313) 555-3301', 'company' => null, 'city' => 'Detroit', 'state' => 'MI', 'zip' => '48226', 'address' => '1001 Woodward Ave'],
            ['name' => 'Andre Cole', 'email' => 'andre@dearborncuts.com', 'phone' => '(313) 555-3310', 'company' => 'Dearborn Cuts Collective', 'city' => 'Dearborn', 'state' => 'MI', 'zip' => '48124', 'address' => '22050 Michigan Ave'],
            ['name' => 'Jalen Price', 'email' => 'ops@royaloakbarber.org', 'phone' => '(313) 555-3399', 'company' => 'Royal Oak Barber Hub', 'city' => 'Royal Oak', 'state' => 'MI', 'zip' => '48067', 'address' => '300 S Main St'],
            ['name' => 'Chris Nguyen', 'email' => 'chris.nguyen@example.com', 'phone' => '(313) 555-3188', 'company' => null, 'city' => 'Detroit', 'state' => 'MI', 'zip' => '48201', 'address' => '4500 Cass Ave'],
            ['name' => 'Tyrell Adams', 'email' => 'tyrell@motownshops.com', 'phone' => '(313) 555-3177', 'company' => 'Motown Shop Partners', 'city' => 'Detroit', 'state' => 'MI', 'zip' => '48207', 'address' => '1900 St Antoine St'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Fundamentals — Malik Brooks', 'service_type' => 'fundamentals', 'status' => 'scheduled', 'sq_ft' => 1200, 'quoted_amount' => 7800],
            ['customer' => 1, 'title' => 'Fade lab — Cole', 'service_type' => 'fade', 'status' => 'in_progress', 'sq_ft' => 40, 'quoted_amount' => 280],
            ['customer' => 2, 'title' => 'Shave clinic — Price', 'service_type' => 'shave', 'status' => 'quoted', 'sq_ft' => 20, 'quoted_amount' => 190],
            ['customer' => 3, 'title' => 'Board prep — Chris Nguyen', 'service_type' => 'board', 'status' => 'completed', 'sq_ft' => 24, 'quoted_amount' => 240, 'final_amount' => 240],
            ['customer' => 4, 'title' => 'Apprenticeship — Motown', 'service_type' => 'apprentice', 'status' => 'invoiced', 'sq_ft' => 80, 'quoted_amount' => 960, 'final_amount' => 960],
        ];

        $projectModels = [];
        foreach ($projects as $i => $p) {
            $customer = $customers[$p['customer']];
            $projectModels[] = Project::query()->updateOrCreate(
                ['job_number' => 'JOB-26'.str_pad((string) ($i + 1), 3, '0', STR_PAD_LEFT)],
                [
                    'customer_id' => $customer->id,
                    'title' => $p['title'],
                    'service_type' => $p['service_type'],
                    'status' => $p['status'],
                    'sq_ft' => $p['sq_ft'],
                    'quoted_amount' => $p['quoted_amount'],
                    'final_amount' => $p['final_amount'] ?? null,
                    'start_date' => now()->subDays(10 - $i)->toDateString(),
                    'site_address' => trim(($customer->address ?? '').', '.$customer->city.', '.$customer->state),
                    'notes' => 'Seeded demo job for Clipwright ERP.',
                ]
            );
        }

        foreach ([0, 1, 3, 4] as $idx) {
            $project = $projectModels[$idx];
            $invoice = Invoice::query()->updateOrCreate(
                ['invoice_number' => 'INV-26'.str_pad((string) ($idx + 1), 3, '0', STR_PAD_LEFT)],
                [
                    'customer_id' => $project->customer_id,
                    'project_id' => $project->id,
                    'issue_date' => now()->subDays(8 - $idx)->toDateString(),
                    'due_date' => now()->addDays(14)->toDateString(),
                    'subtotal' => $project->final_amount ?? $project->quoted_amount,
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (6.00/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+6.00/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+6.00/100), 2) : 0,
                    'status' => in_array($project->status, ['completed', 'invoiced'], true) ? 'paid' : 'sent',
                ]
            );

            if ($invoice->status === 'paid') {
                Payment::query()->updateOrCreate(
                    ['reference' => 'PMT-'.$invoice->invoice_number],
                    [
                        'invoice_id' => $invoice->id,
                        'amount' => $invoice->total,
                        'paid_at' => now()->subDays(3)->toDateString(),
                        'method' => 'card',
                        'notes' => 'Demo payment',
                    ]
                );
            }
        }

        Appointment::query()->updateOrCreate(
            ['title' => 'Fundamentals floor — Malik'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'floor',
                'starts_at' => now()->addDays(1)->setTime(10, 0),
                'ends_at' => now()->addDays(1)->setTime(14, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Fade lab — Andre Cole'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'lab',
                'starts_at' => now()->addDays(2)->setTime(17, 0),
                'ends_at' => now()->addDays(2)->setTime(20, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Why Fade Labs Need Timed Stations',
                'excerpt' => 'Reps without clocks stall board day.',
                'cover' => 'https://images.unsplash.com/photo-1621607512214-68297480165e?auto=format&fit=crop&w=1200&q=80',
                'body' => "Clipwright scores blends under time so apprentices learn pace, not just shape.",
            ],
            [
                'title' => 'Sanitation Logs Shops Actually Respect',
                'excerpt' => 'Guests notice clean stations.',
                'cover' => 'https://images.unsplash.com/photo-1503951914875-452162b0f3f1?auto=format&fit=crop&w=1200&q=80',
                'body' => "We tie sterilization checks to every clinic block.",
            ],
            [
                'title' => 'From Academy Chair to Booth Rental',
                'excerpt' => 'Business math should not be a surprise after licensing.',
                'cover' => 'https://images.unsplash.com/photo-1621605815971-fbc98d665033?auto=format&fit=crop&w=1200&q=80',
                'body' => "Business workshops cover booth math and retail basics.",
            ],
        ];
        foreach ($posts as $post) {
            Post::query()->updateOrCreate(
                ['slug' => Str::slug($post['title'])],
                [
                    'title' => $post['title'],
                    'excerpt' => $post['excerpt'],
                    'body' => $post['body'],
                    'cover_image' => $post['cover'],
                    'is_published' => true,
                    'published_at' => now()->subDays(random_int(2, 20)),
                ]
            );
        }

        $articles = [
            ['category' => 'issues', 'title' => 'Clipper kit incomplete before lab', 'body' => "1. Check kit inventory on the enrollment.
2. Request a restock from staff.
3. Do not borrow unlabeled tools.
4. Confirm before the lab starts."],
            ['category' => 'issues', 'title' => 'Clinic guest no-show', 'body' => "Mark the appointment, open a walk-in slot if available, and keep hour logs accurate."],
            ['category' => 'guides', 'title' => 'Prep for your first floor day', 'body' => "1. Bring required kit items.
2. Wear closed shoes.
3. Arrive early for station assign.
4. Review sanitation checklist."],
            ['category' => 'guides', 'title' => 'From fundamentals to board day', 'body' => "Enroll.
Fundamentals.
Fade labs.
Clinic hours.
Board prep.
Invoice closed."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add apprentices/clients.
2. Create an enrollment job.
3. Schedule labs and chairs.
4. Track clipper kits.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: enrollments, inventory, invoices, scheduling.
Staff: intake and front desk updates."],
            ['category' => 'troubleshoot', 'title' => 'Chair double-booked', 'body' => "Check appointment overlaps, move the later guest, and confirm chair on the job."],
            ['category' => 'troubleshoot', 'title' => 'Chatbot giving demo answers only', 'body' => "Add OPENAI_API_KEY or GEMINI_API_KEY to .env, then clear config cache."],
        ];
        foreach ($articles as $article) {
            KnowledgeArticle::query()->updateOrCreate(
                ['slug' => Str::slug($article['title'])],
                [
                    'title' => $article['title'],
                    'category' => $article['category'],
                    'body' => $article['body'],
                    'is_published' => true,
                ]
            );
        }

        $this->call(BusinessOpsSeeder::class);
    }
}
