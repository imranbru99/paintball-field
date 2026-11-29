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
                'phone' => '(704) 555-0262',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@splattridge.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(704) 555-0262',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'marshals@splattridge.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(704) 555-0262',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Splattridge Paintball',
            'company_phone' => '(704) 555-0262',
            'company_email' => 'hello@splattridge.example',
            'whatsapp' => '17045550262',
            'service_area' => 'Charlotte, Concord, Gastonia & metro Carolinas',
            'tax_rate' => '7.25',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Open Field Day Pass', 'sku' => 'PB-OPEN', 'category' => 'service', 'unit_cost' => 15, 'unit_price' => 45, 'stock_qty' => 999],
            ['name' => 'Private Field Half-Day', 'sku' => 'PB-PRIV', 'category' => 'service', 'unit_cost' => 80, 'unit_price' => 350, 'stock_qty' => 999],
            ['name' => 'Scenario Event Entry', 'sku' => 'PB-SCEN', 'category' => 'service', 'unit_cost' => 25, 'unit_price' => 75, 'stock_qty' => 999],
            ['name' => 'Marker Rental Kit', 'sku' => 'EQ-MARK', 'category' => 'equipment', 'unit_cost' => 18, 'unit_price' => 35, 'stock_qty' => 30],
            ['name' => 'Paint Case (2000)', 'sku' => 'SUP-PNT', 'category' => 'supplies', 'unit_cost' => 28, 'unit_price' => 65, 'stock_qty' => 40],
            ['name' => 'Mask Rental', 'sku' => 'EQ-MASK', 'category' => 'equipment', 'unit_cost' => 5, 'unit_price' => 12, 'stock_qty' => 50],
            ['name' => 'Air Fill', 'sku' => 'PB-AIR', 'category' => 'service', 'unit_cost' => 2, 'unit_price' => 8, 'stock_qty' => 999],
            ['name' => 'Goggle Foam Pack', 'sku' => 'SUP-FOAM', 'category' => 'supplies', 'unit_cost' => 4, 'unit_price' => 15, 'stock_qty' => 60],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Derek Holt', 'email' => 'derek@example.com', 'phone' => '(704) 555-7201', 'company' => null, 'city' => 'Charlotte', 'state' => 'NC', 'zip' => '28269', 'address' => '8420 Old Statesville'],
            ['name' => 'Nina Brooks', 'email' => 'nina@concordscouts.example', 'phone' => '(704) 555-7210', 'company' => 'Concord Scouts', 'city' => 'Concord', 'state' => 'NC', 'zip' => '28027', 'address' => '100 Cabarrus Ave'],
            ['name' => 'Omar Reed', 'email' => 'ops@gastoniateam.org', 'phone' => '(704) 555-7299', 'company' => 'Gastonia Team Ops', 'city' => 'Gastonia', 'state' => 'NC', 'zip' => '28052', 'address' => '200 W Main'],
            ['name' => 'Casey Flynn', 'email' => 'casey.flynn@example.com', 'phone' => '(704) 555-7288', 'company' => null, 'city' => 'Charlotte', 'state' => 'NC', 'zip' => '28216', 'address' => '5200 Brookshire'],
            ['name' => 'Lauren Park', 'email' => 'lauren@queencitycorp.example', 'phone' => '(704) 555-7277', 'company' => 'Queen City Corp', 'city' => 'Charlotte', 'state' => 'NC', 'zip' => '28202', 'address' => '100 N Tryon'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Open field — Holt walk-on', 'service_type' => 'openday', 'status' => 'scheduled', 'sq_ft' => 6, 'quoted_amount' => 270],
            ['customer' => 1, 'title' => 'Private field — Concord Scouts', 'service_type' => 'private', 'status' => 'in_progress', 'sq_ft' => 18, 'quoted_amount' => 350],
            ['customer' => 2, 'title' => 'Scenario weekend — Gastonia Team', 'service_type' => 'scenario', 'status' => 'quoted', 'sq_ft' => 40, 'quoted_amount' => 3000],
            ['customer' => 3, 'title' => 'Paint case order — Flynn', 'service_type' => 'paint', 'status' => 'completed', 'sq_ft' => 2, 'quoted_amount' => 130, 'final_amount' => 130],
            ['customer' => 4, 'title' => 'Corporate private — Queen City Corp', 'service_type' => 'private', 'status' => 'invoiced', 'sq_ft' => 24, 'quoted_amount' => 350, 'final_amount' => 350],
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
                    'notes' => 'Seeded demo job for Splattridge ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (7.25/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+7.25/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+7.25/100), 2) : 0,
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
            ['title' => 'Chrono briefing — Derek Holt group'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'session',
                'starts_at' => now()->addDays(1)->setTime(9, 0),
                'ends_at' => now()->addDays(1)->setTime(10, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Field walkthrough — Concord Scouts'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'consult',
                'starts_at' => now()->addDays(2)->setTime(11, 0),
                'ends_at' => now()->addDays(2)->setTime(12, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Why Chronograph Checks Happen Every Visit',
                'excerpt' => 'FPS limits protect players and fields.',
                'cover' => 'https://images.unsplash.com/photo-1628771065518-0d82f1935462?auto=format&fit=crop&w=1200&q=80',
                'body' => "Splattridge logs chrono results so Charlotte weekends stay inside field rules.",
            ],
            [
                'title' => 'Private Fields Without Overbooking Bunkers',
                'excerpt' => 'Maps need owner tags.',
                'cover' => 'https://images.unsplash.com/photo-1551698618-1dfe5d97d256?auto=format&fit=crop&w=1200&q=80',
                'body' => "We lock bunker layouts to the booking so rival squads do not collide.",
            ],
            [
                'title' => 'Paint Cases Belong on the Invoice',
                'excerpt' => 'Stockouts ruin scenario days.',
                'cover' => 'https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?auto=format&fit=crop&w=1200&q=80',
                'body' => "Paint reservations pull from inventory before gate open.",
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
            ['category' => 'issues', 'title' => 'Marker chrono fails at gate', 'body' => "1. Adjust regulator.
2. Recheck FPS.
3. Swap rental if needed.
4. Log serial on the day sheet."],
            ['category' => 'issues', 'title' => 'Paint case sold out mid-day', 'body' => "Offer alternate grade, note shortage, and reorder from supplier same day."],
            ['category' => 'guides', 'title' => 'First-time paintball checklist', 'body' => "1. Long sleeves.
2. Closed shoes.
3. Waiver.
4. Arrive for safety brief."],
            ['category' => 'guides', 'title' => 'From inquiry to private field invoice', 'body' => "Tour.
Hold field.
Roster.
Paint order.
Invoice.
Day-of chrono."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add customers.
2. Create field bookings.
3. Schedule scenario days.
4. Track rental stock.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: bookings, inventory, invoices, scheduling.
Staff: chrono notes and appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Rental kit count disagrees with rack', 'body' => "Reconcile checked-out kits in Projects, mark damaged masks, and recount."],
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
