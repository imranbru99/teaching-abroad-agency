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
                'phone' => '(512) 555-2803',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@chalkreach.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(512) 555-2803',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'placements@chalkreach.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(512) 555-2803',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Chalkreach Teaching Abroad',
            'company_phone' => '(512) 555-2803',
            'company_email' => 'hello@chalkreach.example',
            'whatsapp' => '15125552803',
            'service_area' => 'Austin, Central Texas & remote teaching-abroad corridors',
            'tax_rate' => '8.25',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'School Intake', 'sku' => 'CR-INTAKE', 'category' => 'service', 'unit_cost' => 32, 'unit_price' => 295, 'stock_qty' => 999],
            ['name' => 'Credential Desk', 'sku' => 'CR-CRED', 'category' => 'service', 'unit_cost' => 26, 'unit_price' => 360, 'stock_qty' => 999],
            ['name' => 'Housing Match Desk', 'sku' => 'CR-HOUSE', 'category' => 'service', 'unit_cost' => 30, 'unit_price' => 250, 'stock_qty' => 999],
            ['name' => 'Departure Logistics', 'sku' => 'CR-DEP', 'category' => 'service', 'unit_cost' => 38, 'unit_price' => 175, 'stock_qty' => 999],
            ['name' => 'Kit Routing', 'sku' => 'CR-KIT', 'category' => 'service', 'unit_cost' => 44, 'unit_price' => 70, 'stock_qty' => 999],
            ['name' => 'Classroom Credit Pack', 'sku' => 'CR-PACK', 'category' => 'supplies', 'unit_cost' => 85, 'unit_price' => 0, 'stock_qty' => 50],
            ['name' => 'Private Advisor Add-On', 'sku' => 'CR-PRIV', 'category' => 'service', 'unit_cost' => 15, 'unit_price' => 205, 'stock_qty' => 999],
            ['name' => 'Placement-Week Support Day', 'sku' => 'CR-SUP', 'category' => 'service', 'unit_cost' => 15, 'unit_price' => 95, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Maya Torres', 'email' => 'maya@example.com', 'phone' => '(512) 555-3801', 'company' => null, 'city' => 'Austin', 'state' => 'TX', 'zip' => '78701', 'address' => '401 Congress Ave'],
            ['name' => 'Eli Grant', 'email' => 'eli@hillcountryclub.example', 'phone' => '(512) 555-3810', 'company' => 'Hill Country Club Educators', 'city' => 'Round Rock', 'state' => 'TX', 'zip' => '78664', 'address' => '100 Main St'],
            ['name' => 'Nadia Kim', 'email' => 'ops@lakelineserve.example', 'phone' => '(512) 555-3899', 'company' => 'Lakeline Serve Collective', 'city' => 'Cedar Park', 'state' => 'TX', 'zip' => '78613', 'address' => '200 Cypress Creek'],
            ['name' => 'Theo Blake', 'email' => 'theo.blake@example.com', 'phone' => '(512) 555-3188', 'company' => null, 'city' => 'Georgetown', 'state' => 'TX', 'zip' => '78626', 'address' => '222 Austin Ave'],
            ['name' => 'Aria Wells', 'email' => 'aria@chalkreachnet.example', 'phone' => '(512) 555-3177', 'company' => 'Chalkreach Network', 'city' => 'Austin', 'state' => 'TX', 'zip' => '78702', 'address' => '300 East 6th St'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Intake - Torres', 'service_type' => 'intake', 'status' => 'scheduled', 'sq_ft' => 10, 'quoted_amount' => 295],
            ['customer' => 1, 'title' => 'Credential - Hill Country', 'service_type' => 'credential', 'status' => 'in_progress', 'sq_ft' => 11, 'quoted_amount' => 360],
            ['customer' => 2, 'title' => 'Housing - Lakeline Serve', 'service_type' => 'housing', 'status' => 'quoted', 'sq_ft' => 8, 'quoted_amount' => 250],
            ['customer' => 3, 'title' => 'Depart - Blake', 'service_type' => 'depart', 'status' => 'completed', 'sq_ft' => 2, 'quoted_amount' => 175, 'final_amount' => 175],
            ['customer' => 4, 'title' => 'Kit - Chalkreach Net', 'service_type' => 'kit', 'status' => 'invoiced', 'sq_ft' => 3, 'quoted_amount' => 70, 'final_amount' => 70],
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
                    'notes' => 'Seeded demo job for Chalkreach ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (8.25/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+8.25/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+8.25/100), 2) : 0,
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
            ['title' => 'Intake - Torres'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'intake',
                'starts_at' => now()->addDays(1)->setTime(10, 0),
                'ends_at' => now()->addDays(1)->setTime(11, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Credential - Hill Country'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'credential',
                'starts_at' => now()->addDays(2)->setTime(14, 0),
                'ends_at' => now()->addDays(2)->setTime(15, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Why School Intakes Need Credential Windows on Day One',
                'excerpt' => 'A vague subject list creates remakes.',
                'cover' => 'https://images.unsplash.com/photo-1454497403536-31047c4ead11?auto=format&fit=crop&w=1200&q=80',
                'body' => "Chalkreach keeps housing holds and kit counts on one Austin board.",
            ],
            [
                'title' => 'Housing Matches Fail Without Campus Notes',
                'excerpt' => 'A pin alone is not a teaching-abroad plan.',
                'cover' => 'https://images.unsplash.com/photo-1469474968028-56623f02e42e?auto=format&fit=crop&w=1200&q=80',
                'body' => "Match jobs attach campus notes before leases lock.",
            ],
            [
                'title' => 'Kit Routing Needs Inventory Credits',
                'excerpt' => 'Group chats lose starter-kit counts.',
                'cover' => 'https://images.unsplash.com/photo-1592919505780-303950717480?auto=format&fit=crop&w=1200&q=80',
                'body' => "Kit jobs publish credits per placement.",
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
            ['category' => 'issues', 'title' => 'Housing cancelled after credentials locked', 'body' => "Open the housing desk, hold credentials, then update the placement with alternate rooms."],
            ['category' => 'issues', 'title' => 'Classroom kit short mid-arrival week', 'body' => "Pull the kit board, reissue kit notes, then confirm with the field desk."],
            ['category' => 'guides', 'title' => 'First teaching-abroad intake checklist', 'body' => "1. List subjects and grade bands.
2. Note credential status.
3. Share destination windows.
4. Flag housing budget band."],
            ['category' => 'guides', 'title' => 'From intake to first classroom week', 'body' => "Intake.
Credential desk.
Housing match.
Departure logistics.
Kit routing.
Placement-week support.
Invoice close."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add educators.
2. Create teaching placements.
3. Schedule intakes.
4. Track kit packs.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: placements, inventory, invoices, scheduling.
Staff: credential status and educator updates."],
            ['category' => 'troubleshoot', 'title' => 'Kit inventory shows zero mid-placement', 'body' => "Reconcile issued packs against open placements, restock, and pause add-ons until counts match."],
            ['category' => 'troubleshoot', 'title' => 'Chatbot giving demo answers only', 'body' => "Demo mode is expected without API keys. Add OPENAI_API_KEY or GEMINI_API_KEY to .env, then clear config cache."],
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
