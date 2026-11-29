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
                'phone' => '(503) 555-0198',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@nestgrovelearning.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(503) 555-0198',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'rooms@nestgrovelearning.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(503) 555-0198',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Nestgrove Early Learning',
            'company_phone' => '(503) 555-0198',
            'company_email' => 'hello@nestgrovelearning.example',
            'whatsapp' => '15035550198',
            'service_area' => 'Portland, Beaverton, Gresham, Lake Oswego & Metro',
            'tax_rate' => '0.00',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Infant Full-Time Month', 'sku' => 'DAY-INF', 'category' => 'service', 'unit_cost' => 420, 'unit_price' => 1680, 'stock_qty' => 999],
            ['name' => 'Toddler Full-Time Month', 'sku' => 'DAY-TOD', 'category' => 'service', 'unit_cost' => 380, 'unit_price' => 1490, 'stock_qty' => 999],
            ['name' => 'Preschool Full-Time Month', 'sku' => 'DAY-PRE', 'category' => 'service', 'unit_cost' => 360, 'unit_price' => 1390, 'stock_qty' => 999],
            ['name' => 'Extended Day Add-on', 'sku' => 'DAY-EXT', 'category' => 'service', 'unit_cost' => 80, 'unit_price' => 220, 'stock_qty' => 999],
            ['name' => 'Summer Enrichment Week', 'sku' => 'DAY-SUM', 'category' => 'service', 'unit_cost' => 95, 'unit_price' => 325, 'stock_qty' => 999],
            ['name' => 'Allergy Meal Kit Week', 'sku' => 'SUP-MEAL', 'category' => 'supplies', 'unit_cost' => 42, 'unit_price' => 0, 'stock_qty' => 30],
            ['name' => 'Classroom Supply Pack', 'sku' => 'SUP-CLS', 'category' => 'supplies', 'unit_cost' => 28, 'unit_price' => 0, 'stock_qty' => 40],
            ['name' => 'Parent Workshop Seat', 'sku' => 'DAY-WS', 'category' => 'service', 'unit_cost' => 15, 'unit_price' => 45, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Elena Morales', 'email' => 'elena.morales@example.com', 'phone' => '(503) 555-3601', 'company' => null, 'city' => 'Portland', 'state' => 'OR', 'zip' => '97232', 'address' => '2100 NE Broadway'],
            ['name' => 'Tom Bridger', 'email' => 'tom@beavertonfamilies.example', 'phone' => '(503) 555-3610', 'company' => 'Beaverton Families Co-op', 'city' => 'Beaverton', 'state' => 'OR', 'zip' => '97005', 'address' => '4755 SW Griffith Dr'],
            ['name' => 'Sara Okonkwo', 'email' => 'ops@greshamparents.example', 'phone' => '(503) 555-3699', 'company' => 'Gresham Parent Network', 'city' => 'Gresham', 'state' => 'OR', 'zip' => '97030', 'address' => '1333 NW Eastman Pkwy'],
            ['name' => 'Maya Chen', 'email' => 'maya.chen@example.com', 'phone' => '(503) 555-3188', 'company' => null, 'city' => 'Lake Oswego', 'state' => 'OR', 'zip' => '97034', 'address' => '380 A Ave'],
            ['name' => 'Derek Holt', 'email' => 'derek@portlandhealth.example', 'phone' => '(503) 555-3177', 'company' => 'Portland Health Partners', 'city' => 'Portland', 'state' => 'OR', 'zip' => '97209', 'address' => '111 SW 5th Ave'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Infant full-time — Morales', 'service_type' => 'infant', 'status' => 'scheduled', 'sq_ft' => 20, 'quoted_amount' => 1680],
            ['customer' => 1, 'title' => 'Toddler cohort — Beaverton Co-op', 'service_type' => 'toddler', 'status' => 'in_progress', 'sq_ft' => 80, 'quoted_amount' => 11920],
            ['customer' => 2, 'title' => 'Preschool seats — Gresham Network', 'service_type' => 'preschool', 'status' => 'quoted', 'sq_ft' => 40, 'quoted_amount' => 5560],
            ['customer' => 3, 'title' => 'Extended day — Chen', 'service_type' => 'extended', 'status' => 'completed', 'sq_ft' => 20, 'quoted_amount' => 220, 'final_amount' => 220],
            ['customer' => 4, 'title' => 'Summer week — Portland Health Partners', 'service_type' => 'summer', 'status' => 'invoiced', 'sq_ft' => 5, 'quoted_amount' => 1625, 'final_amount' => 1625],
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
                    'notes' => 'Seeded demo job for Nestgrove ERP.',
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
            ['title' => 'Center tour — Elena Morales'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'tour',
                'starts_at' => now()->addDays(1)->setTime(9, 0),
                'ends_at' => now()->addDays(1)->setTime(10, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Parent conference — Beaverton toddler room'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'meeting',
                'starts_at' => now()->addDays(2)->setTime(16, 0),
                'ends_at' => now()->addDays(2)->setTime(17, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'What Good Room Journals Include',
                'excerpt' => 'Parents need the full day story.',
                'cover' => 'https://images.unsplash.com/photo-1587654780291-39c9404d746b?auto=format&fit=crop&w=1200&q=80',
                'body' => "Nestgrove logs meals, naps, and moments so Portland pickups feel informed.",
            ],
            [
                'title' => 'Allergy-Aware Kitchens Without Chaos',
                'excerpt' => 'Meal plans belong on the child record.',
                'cover' => 'https://images.unsplash.com/photo-1503454537195-1dcabb73ffb9?auto=format&fit=crop&w=1200&q=80',
                'body' => "Inventory and notes stay linked so substitutions are intentional.",
            ],
            [
                'title' => 'Waitlists That Stay Fair',
                'excerpt' => 'Tours and deposits need one system.',
                'cover' => 'https://images.unsplash.com/photo-1567057419565-6710bb3c826b?auto=format&fit=crop&w=1200&q=80',
                'body' => "ERP enrollments keep fairness visible to families and staff.",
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
            ['category' => 'issues', 'title' => 'Child transitioning rooms', 'body' => "1. Schedule overlap days.
2. Share journal notes.
3. Update enrollment room.
4. Brief parents."],
            ['category' => 'issues', 'title' => 'Late pickup after hours', 'body' => "Log time; apply policy fee if needed; offer extended-day options."],
            ['category' => 'guides', 'title' => 'First week enrollment checklist', 'body' => "1. Tour.
2. Forms and allergy card.
3. Supply pack.
4. Soft-start schedule."],
            ['category' => 'guides', 'title' => 'From waitlist to preschool readiness', 'body' => "Waitlist.
Tour.
Enrollment.
Room journals.
Conferences.
Kindergarten bridge."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add families.
2. Create enrollments.
3. Schedule tours/conferences.
4. Track supplies/meals.
5. Invoice tuition.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: enrollments, inventory, invoices, scheduling.
Staff: room-facing appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Meal kit stock shows zero mid-week', 'body' => "Recount kitchen. Check open checkouts. Adjust stock and re-link SKUs."],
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
