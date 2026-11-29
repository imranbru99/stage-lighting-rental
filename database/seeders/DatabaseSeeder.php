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
                'phone' => '(213) 555-0221',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@luxrig.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(213) 555-0221',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'shop@luxrig.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(213) 555-0221',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Luxrig Stage Lighting',
            'company_phone' => '(213) 555-0221',
            'company_email' => 'hello@luxrig.example',
            'whatsapp' => '12135550221',
            'service_area' => 'Los Angeles, Burbank, Pasadena, Santa Monica & Greater LA',
            'tax_rate' => '9.50',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'LED Wash Fixture (day)', 'sku' => 'LX-WASH', 'category' => 'equipment', 'unit_cost' => 12, 'unit_price' => 28, 'stock_qty' => 400],
            ['name' => 'Moving Head Spot (day)', 'sku' => 'LX-MOV', 'category' => 'equipment', 'unit_cost' => 35, 'unit_price' => 85, 'stock_qty' => 120],
            ['name' => 'Lighting Console (day)', 'sku' => 'LX-CON', 'category' => 'equipment', 'unit_cost' => 80, 'unit_price' => 220, 'stock_qty' => 18],
            ['name' => 'Truss 10ft Section', 'sku' => 'LX-TR', 'category' => 'equipment', 'unit_cost' => 10, 'unit_price' => 24, 'stock_qty' => 200],
            ['name' => 'DMX Cable Kit', 'sku' => 'LX-DMX', 'category' => 'supplies', 'unit_cost' => 4, 'unit_price' => 12, 'stock_qty' => 300],
            ['name' => 'Tech Support Hour', 'sku' => 'LX-TECH', 'category' => 'service', 'unit_cost' => 45, 'unit_price' => 95, 'stock_qty' => 999],
            ['name' => 'Load-In Delivery', 'sku' => 'LX-DEL', 'category' => 'service', 'unit_cost' => 60, 'unit_price' => 180, 'stock_qty' => 999],
            ['name' => 'Damage Deposit Hold', 'sku' => 'LX-DEP', 'category' => 'service', 'unit_cost' => 100, 'unit_price' => 400, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Jordan Vale', 'email' => 'jordan@sunsetstages.example', 'phone' => '(213) 555-3301', 'company' => 'Sunset Stages', 'city' => 'Los Angeles', 'state' => 'CA', 'zip' => '90028', 'address' => '6500 Sunset Blvd'],
            ['name' => 'Samira Khan', 'email' => 'samira@burbanklive.example', 'phone' => '(818) 555-3310', 'company' => 'Burbank Live Co', 'city' => 'Burbank', 'state' => 'CA', 'zip' => '91502', 'address' => '200 N San Fernando'],
            ['name' => 'Leo Grant', 'email' => 'ops@pasadenahalls.example', 'phone' => '(626) 555-3399', 'company' => 'Pasadena Halls', 'city' => 'Pasadena', 'state' => 'CA', 'zip' => '91101', 'address' => '300 E Colorado'],
            ['name' => 'Casey Ng', 'email' => 'casey.ng@example.com', 'phone' => '(310) 555-3188', 'company' => null, 'city' => 'Santa Monica', 'state' => 'CA', 'zip' => '90401', 'address' => '1400 3rd Street'],
            ['name' => 'Riley Soto', 'email' => 'riley@lalightops.example', 'phone' => '(213) 555-3177', 'company' => 'LA Light Ops', 'city' => 'Los Angeles', 'state' => 'CA', 'zip' => '90007', 'address' => '1200 S Broadway'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Club wash pack — 48 fixtures', 'service_type' => 'wash', 'status' => 'scheduled', 'sq_ft' => 48, 'quoted_amount' => 1344],
            ['customer' => 1, 'title' => 'Festival movers — weekend', 'service_type' => 'mover', 'status' => 'in_progress', 'sq_ft' => 24, 'quoted_amount' => 2040],
            ['customer' => 2, 'title' => 'Console + tech — corporate', 'service_type' => 'console', 'status' => 'quoted', 'sq_ft' => 1, 'quoted_amount' => 410],
            ['customer' => 3, 'title' => 'Truss ground support — Pasadena', 'service_type' => 'truss', 'status' => 'completed', 'sq_ft' => 12, 'quoted_amount' => 288, 'final_amount' => 288],
            ['customer' => 4, 'title' => 'Overnight strike — Sunset Stages', 'service_type' => 'strike', 'status' => 'invoiced', 'sq_ft' => 1, 'quoted_amount' => 180, 'final_amount' => 175],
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
                    'notes' => 'Seeded demo job for Luxrig ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (9.50/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+9.50/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+9.50/100), 2) : 0,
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
            ['title' => 'Load-in — Sunset club show'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'loadin',
                'starts_at' => now()->addDays(1)->setTime(14, 0),
                'ends_at' => now()->addDays(1)->setTime(17, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Tech focus — Burbank Live'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'tech',
                'starts_at' => now()->addDays(2)->setTime(11, 0),
                'ends_at' => now()->addDays(2)->setTime(13, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Patch Notes That Survive Guest Ops',
                'excerpt' => 'Consoles fail when address sheets stay in a tech\'s pocket.',
                'cover' => 'https://images.unsplash.com/photo-1470229722913-7c0e2dbbafd3?auto=format&fit=crop&w=1200&q=80',
                'body' => "Luxrig ships DMX sheets with every mover pack so resident crews can recover.",
            ],
            [
                'title' => 'Truss Spans Need Documented Notes',
                'excerpt' => 'Soft goods and lights share the same beam.',
                'cover' => 'https://images.unsplash.com/photo-1459749411177-039905411ded?auto=format&fit=crop&w=1200&q=80',
                'body' => "Truss jobs capture span notes before load-in day.",
            ],
            [
                'title' => 'Strike Counts Protect Fixture Deposits',
                'excerpt' => 'Missing clamps show up after the truck leaves.',
                'cover' => 'https://images.unsplash.com/photo-1501281668745-f7f57925c3b4?auto=format&fit=crop&w=1200&q=80',
                'body' => "Strike crews log inventory before deposits close.",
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
            ['category' => 'issues', 'title' => 'Fixture dead on arrival', 'body' => "Swap from truck spare, log serial on the job, quarantine unit, and update inventory."],
            ['category' => 'issues', 'title' => 'Console show file missing', 'body' => "Restore from backup USB, rebuild from patch sheet, and confirm with resident tech."],
            ['category' => 'guides', 'title' => 'Producer checklist before load-in', 'body' => "1. Lock fixture count.
2. Share plot.
3. Confirm power.
4. Set strike window."],
            ['category' => 'guides', 'title' => 'From quote to strike', 'body' => "Quote.
Deposit.
Pull inventory.
Load-in.
Show.
Strike.
Close invoice."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add customers.
2. Create show jobs.
3. Schedule load-in/tech/strike.
4. Track fixture inventory.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: shows, inventory, invoices, scheduling.
Staff: load-in and tech updates."],
            ['category' => 'troubleshoot', 'title' => 'Fixtures show free but cases empty', 'body' => "Return units from closed shows. Adjust stock after count. Check open jobs holding gear."],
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
