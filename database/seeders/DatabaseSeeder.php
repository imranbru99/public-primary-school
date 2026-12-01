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
                'phone' => '(608) 555-6901',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@commonsidepublic.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(608) 555-6901',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'office@commonsidepublic.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(608) 555-6901',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Commonside Public Primary',
            'company_phone' => '(608) 555-6901',
            'company_email' => 'hello@commonsidepublic.example',
            'whatsapp' => '16085556901',
            'service_area' => 'Madison, Middleton, Sun Prairie, Fitchburg & Dane County',
            'tax_rate' => '0.00',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Admissions / Intake Session', 'sku' => 'CMS-ADM', 'category' => 'service', 'unit_cost' => 25, 'unit_price' => 0, 'stock_qty' => 999],
            ['name' => 'Annual Primary Enrollment', 'sku' => 'CMS-ENR', 'category' => 'service', 'unit_cost' => 120, 'unit_price' => 9200, 'stock_qty' => 999],
            ['name' => 'Literacy / Curriculum Block (month)', 'sku' => 'CMS-LIT', 'category' => 'service', 'unit_cost' => 45, 'unit_price' => 195, 'stock_qty' => 999],
            ['name' => 'Parent Conference Slot', 'sku' => 'CMS-CONF', 'category' => 'service', 'unit_cost' => 30, 'unit_price' => 0, 'stock_qty' => 999],
            ['name' => 'After-School / Extended Day (month)', 'sku' => 'CMS-EXT', 'category' => 'service', 'unit_cost' => 55, 'unit_price' => 340, 'stock_qty' => 999],
            ['name' => 'Summer Bridge Week', 'sku' => 'CMS-SUM', 'category' => 'service', 'unit_cost' => 35, 'unit_price' => 285, 'stock_qty' => 999],
            ['name' => 'Primary Supply Kit', 'sku' => 'CMS-SUP', 'category' => 'supplies', 'unit_cost' => 25, 'unit_price' => 0, 'stock_qty' => 115],
            ['name' => 'Learner Portfolio Binder', 'sku' => 'CMS-PRT', 'category' => 'supplies', 'unit_cost' => 18, 'unit_price' => 0, 'stock_qty' => 42],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Rachel Harmon', 'email' => 'rachel.h@example.com', 'phone' => '(608) 555-811', 'company' => null, 'city' => 'Madison', 'state' => 'WI', 'zip' => '00001', 'address' => '100 Campus Lane'],
            ['name' => 'Commonside Parent Council', 'email' => 'council@commonsidepublic.example', 'phone' => '(608) 555-821', 'company' => 'Commonside Parent Council', 'city' => 'Madison', 'state' => 'WI', 'zip' => '00002', 'address' => '200 School Plaza'],
            ['name' => 'Miguel Santos', 'email' => 'miguel.s@example.com', 'phone' => '(608) 555-831', 'company' => null, 'city' => 'Madison', 'state' => 'WI', 'zip' => '00003', 'address' => '88 Oak Meadow Dr'],
            ['name' => 'Priya Nambiar', 'email' => 'priya.n@example.com', 'phone' => '(608) 555-841', 'company' => null, 'city' => 'Madison', 'state' => 'WI', 'zip' => '00004', 'address' => '450 River View Ct'],
            ['name' => 'Metro Schools Partner Co-op', 'email' => 'partners@metroschools.example', 'phone' => '(608) 555-851', 'company' => 'Metro Schools Partner Co-op', 'city' => 'Madison', 'state' => 'WI', 'zip' => '00005', 'address' => '900 Learning Way'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Enrollment intake — Harmon', 'service_type' => 'admissions', 'status' => 'scheduled', 'sq_ft' => 1, 'quoted_amount' => 9200],
            ['customer' => 1, 'title' => 'Curriculum cohort — Parent Council', 'service_type' => 'placement', 'status' => 'in_progress', 'sq_ft' => 24, 'quoted_amount' => 4680],
            ['customer' => 2, 'title' => 'Extended day — Santos', 'service_type' => 'literacy', 'status' => 'quoted', 'sq_ft' => 9, 'quoted_amount' => 3060],
            ['customer' => 3, 'title' => 'Summer bridge — Nambiar', 'service_type' => 'aftercare', 'status' => 'completed', 'sq_ft' => 2, 'quoted_amount' => 570, 'final_amount' => 570],
            ['customer' => 4, 'title' => 'Partner co-op cycle', 'service_type' => 'summer', 'status' => 'invoiced', 'sq_ft' => 18, 'quoted_amount' => 0, 'final_amount' => 0],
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
                    'notes' => 'Seeded demo job for Commonside ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (0.00/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+0.00/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+0.00/100), 2) : 0,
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
            ['title' => 'Admissions session — Rachel Harmon'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'admissions',
                'starts_at' => now()->addDays(1)->setTime(10, 0),
                'ends_at' => now()->addDays(1)->setTime(11, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Parent conference — Miguel Santos'],
            [
                'customer_id' => $customers[2]->id,
                'project_id' => $projectModels[2]->id,
                'type' => 'conference',
                'starts_at' => now()->addDays(2)->setTime(14, 0),
                'ends_at' => now()->addDays(2)->setTime(15, 0),
                'status' => 'confirmed',
                'location' => $customers[2]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Admissions Desks Need One Pupil Timeline',
                'excerpt' => 'Families deserve visible milestones.',
                'cover' => 'https://images.unsplash.com/photo-1497633762265-9d179a990aa6?auto=format&fit=crop&w=1200&q=80',
                'body' => "Commonside publishes enrollment checkpoints on the guardian portal before classroom placement.",
            ],
            [
                'title' => 'Literacy Blocks Should Travel With Conference Notes',
                'excerpt' => 'Teachers and parents must read the same map.',
                'cover' => 'https://images.unsplash.com/photo-1523050854053-8deb96d68b7a?auto=format&fit=crop&w=1200&q=80',
                'body' => "ERP curriculum pages sync reading levels advisers and homeroom teams both trust.",
            ],
            [
                'title' => 'After-School Holds Belong on the Enrollment Record',
                'excerpt' => 'Pickup authorizations live in one place.',
                'cover' => 'https://images.unsplash.com/photo-1503454537195-1c649d5752e5?auto=format&fit=crop&w=1200&q=80',
                'body' => "Extended-day contracts and attendance flags merge on a single pupil dashboard.",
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
            ['category' => 'issues', 'title' => 'Pupil missing immunization in enrollment queue', 'body' => "1. Request clinic record.
2. Log receipt date.
3. Notify admissions.
4. Update portal checklist."],
            ['category' => 'issues', 'title' => 'Extended-day pickup not on authorized list', 'body' => "Verify guardian form; document late pickup; notify front office manager."],
            ['category' => 'guides', 'title' => 'First semester after public primary school admissions', 'body' => "1. Pay deposit.
2. Complete supply list.
3. Meet homeroom teacher.
4. Register extended day.
5. Activate portal login."],
            ['category' => 'guides', 'title' => 'From tour to first bell', 'body' => "Tour.
Apply.
Placement review.
Supply pickup.
Orientation.
First day."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add pupils and guardians.
2. Open admissions cohorts.
3. Schedule conferences.
4. Track supply inventory.
5. Invoice tuition.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: admissions, cohorts, inventory, invoices.
Staff: classroom notes and appointment updates."],
            ['category' => 'issues', 'title' => 'Homeroom job out of sync with registrar', 'body' => "Reconcile enrollment term; update homeroom job; notify partner programs."],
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
    }
}
