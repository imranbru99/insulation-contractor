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
                'phone' => '(612) 555-0224',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@thermshield.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(612) 555-0224',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'dispatch@thermshield.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(612) 555-0224',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Thermshield Insulation',
            'company_phone' => '(612) 555-0224',
            'company_email' => 'hello@thermshield.example',
            'whatsapp' => '16125550224',
            'service_area' => 'Minneapolis, St. Paul, Bloomington & Twin Cities suburbs',
            'tax_rate' => '8.025',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Cellulose Bag (25lb)', 'sku' => 'INS-CEL-25', 'category' => 'attic', 'unit_cost' => 200, 'unit_price' => 0, 'stock_qty' => 120],
            ['name' => 'Fiberglass Bag Blow', 'sku' => 'INS-FG-BLOW', 'category' => 'attic', 'unit_cost' => 150, 'unit_price' => 0, 'stock_qty' => 80],
            ['name' => 'Closed-Cell Foam Kit', 'sku' => 'INS-SPF-CC', 'category' => 'foam', 'unit_cost' => 20, 'unit_price' => 0, 'stock_qty' => 10],
            ['name' => 'Attic Baffle Pack (50)', 'sku' => 'INS-BAF-50', 'category' => 'vent', 'unit_cost' => 40, 'unit_price' => 55, 'stock_qty' => 25],
            ['name' => 'Air Seal Foam Can', 'sku' => 'INS-SEAL-CAN', 'category' => 'airseal', 'unit_cost' => 100, 'unit_price' => 8, 'stock_qty' => 60],
            ['name' => 'Dense-Pack Hose Kit', 'sku' => 'INS-DP-HOSE', 'category' => 'tools', 'unit_cost' => 8, 'unit_price' => 0, 'stock_qty' => 4],
            ['name' => 'PPE Suit Pack', 'sku' => 'INS-PPE-1', 'category' => 'safety', 'unit_cost' => 30, 'unit_price' => 12, 'stock_qty' => 20],
            ['name' => 'Crew Day (insulation)', 'sku' => 'SVC-CREW-DAY', 'category' => 'service', 'unit_cost' => 25, 'unit_price' => 890, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Ben Larson', 'email' => 'ben@northeastmpls.example', 'phone' => '(612) 555-6601', 'company' => null, 'city' => 'Minneapolis', 'state' => 'MN', 'zip' => '55413', 'address' => '1800 NE 2nd St'],
            ['name' => 'Karen Olson', 'email' => 'karen@stpauleasts.example', 'phone' => '(651) 555-6610', 'company' => null, 'city' => 'St. Paul', 'state' => 'MN', 'zip' => '55106', 'address' => '900 E 7th St'],
            ['name' => 'Diego Ruiz', 'email' => 'diego@bloomington.example', 'phone' => '(952) 555-6699', 'company' => 'Bloomington Properties', 'city' => 'Bloomington', 'state' => 'MN', 'zip' => '55420', 'address' => '8200 Old Cedar Ave'],
            ['name' => 'Amy Berg', 'email' => 'amy@edinahomes.example', 'phone' => '(952) 555-6188', 'company' => null, 'city' => 'Edina', 'state' => 'MN', 'zip' => '55424', 'address' => '4800 W 50th St'],
            ['name' => 'Chris Novak', 'email' => 'chris@warehouseTI.example', 'phone' => '(612) 555-6177', 'company' => 'Warehouse TI Group', 'city' => 'Minneapolis', 'state' => 'MN', 'zip' => '55401', 'address' => '200 N 1st St'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Attic blow-in — NE Mpls', 'service_type' => 'attic', 'status' => 'scheduled', 'sq_ft' => 1400, 'quoted_amount' => 4200],
            ['customer' => 1, 'title' => 'Rim joist foam — St. Paul', 'service_type' => 'rim', 'status' => 'in_progress', 'sq_ft' => 180, 'quoted_amount' => 3100],
            ['customer' => 2, 'title' => 'Dense-pack walls — Edina', 'service_type' => 'densepack', 'status' => 'quoted', 'sq_ft' => 2200, 'quoted_amount' => 9800],
            ['customer' => 3, 'title' => 'Air sealing package', 'service_type' => 'airseal', 'status' => 'completed', 'sq_ft' => 1600, 'quoted_amount' => 1850, 'final_amount' => 1850],
            ['customer' => 4, 'title' => 'Light commercial TI', 'service_type' => 'commercial', 'status' => 'invoiced', 'sq_ft' => 3200, 'quoted_amount' => 12400, 'final_amount' => 12400],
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
                    'notes' => 'Seeded demo job for Thermshield ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (8.025/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+8.025/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+8.025/100), 2) : 0,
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
            ['title' => 'Attic assessment — NE Mpls'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'assessment',
                'starts_at' => now()->addDays(1)->setTime(9, 0),
                'ends_at' => now()->addDays(1)->setTime(10, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Foam prep — St. Paul rim'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'prep',
                'starts_at' => now()->addDays(2)->setTime(13, 0),
                'ends_at' => now()->addDays(2)->setTime(14, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Air Seal First, Blow Second',
                'excerpt' => 'R-value without sealing leaks heat anyway.',
                'cover' => 'https://images.unsplash.com/photo-1581094794329-c8112a89af12?auto=format&fit=crop&w=1200&q=80',
                'body' => "Thermshield documents bypass sealing before bag counts start.",
            ],
            [
                'title' => 'Baffles Keep Soffits Breathing',
                'excerpt' => 'Insulation that blocks vents causes ice dams.',
                'cover' => 'https://images.unsplash.com/photo-1504307651254-35680f356dfd?auto=format&fit=crop&w=1200&q=80',
                'body' => "We stock baffle packs and confirm clear channels.",
            ],
            [
                'title' => 'Rim Joists: Cold Floors Have a Cause',
                'excerpt' => 'Basement edges leak air.',
                'cover' => 'https://images.unsplash.com/photo-1621905251189-08b45d6a269e?auto=format&fit=crop&w=1200&q=80',
                'body' => "Closed-cell foam thickness is logged on every rim job.",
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
            ['category' => 'issues', 'title' => 'Ice dams after insulation', 'body' => "1. Check baffles.
2. Confirm attic ventilation.
3. Revisit air sealing.
4. Adjust depth if uneven."],
            ['category' => 'issues', 'title' => 'Cold rooms after dense-pack', 'body' => "Probe cavities, check missed studs, and re-blow thin spots."],
            ['category' => 'guides', 'title' => 'Homeowner prep for attic day', 'body' => "Clear attic access. Move stored items. Cover belongings. Secure pets."],
            ['category' => 'guides', 'title' => 'Attic job sequence', 'body' => "Assess.
Air seal.
Baffles.
Blow.
Depth check.
Cleanup.
Invoice."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add customers.
2. Create an insulation job.
3. Schedule crews.
4. Track bags and foam kits.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: jobs, inventory, invoices, scheduling.
Staff: field notes and appointments."],
            ['category' => 'troubleshoot', 'title' => 'Bag inventory shows zero', 'body' => "Recount warehouse pallets. Check open jobs holding cellulose."],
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
