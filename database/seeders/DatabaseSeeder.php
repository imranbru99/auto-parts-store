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
                'phone' => '(602) 555-0524',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@torquebay.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(602) 555-0524',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'counter@torquebay.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(602) 555-0524',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Torquebay Auto Parts',
            'company_phone' => '(602) 555-0524',
            'company_email' => 'hello@torquebay.example',
            'whatsapp' => '16025550524',
            'service_area' => 'Phoenix, Scottsdale, Tempe & East Valley',
            'tax_rate' => '8.60',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Brake Pad Set', 'sku' => 'TB-PAD', 'category' => 'retail', 'unit_cost' => 28, 'unit_price' => 64, 'stock_qty' => 80],
            ['name' => 'Rotor Pair', 'sku' => 'TB-ROT', 'category' => 'retail', 'unit_cost' => 45, 'unit_price' => 110, 'stock_qty' => 40],
            ['name' => 'Group 65 Battery', 'sku' => 'TB-BAT', 'category' => 'retail', 'unit_cost' => 95, 'unit_price' => 189, 'stock_qty' => 24],
            ['name' => 'Oil Change Filter Kit', 'sku' => 'TB-OIL', 'category' => 'retail', 'unit_cost' => 8, 'unit_price' => 22, 'stock_qty' => 120],
            ['name' => 'Will-Call Pull Fee', 'sku' => 'TB-WC', 'category' => 'service', 'unit_cost' => 0, 'unit_price' => 0, 'stock_qty' => 999],
            ['name' => 'Route Delivery Stop', 'sku' => 'TB-DEL', 'category' => 'service', 'unit_cost' => 5, 'unit_price' => 12, 'stock_qty' => 999],
            ['name' => 'Brake Hardware Kit', 'sku' => 'SUP-HW', 'category' => 'supplies', 'unit_cost' => 4, 'unit_price' => 12, 'stock_qty' => 90],
            ['name' => 'Counter Catalog Terminal', 'sku' => 'EQ-CAT', 'category' => 'equipment', 'unit_cost' => 200, 'unit_price' => 0, 'stock_qty' => 3],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Diego Alvarez', 'email' => 'diego@example.com', 'phone' => '(602) 555-3301', 'company' => null, 'city' => 'Phoenix', 'state' => 'AZ', 'zip' => '85018', 'address' => '3800 E Thomas Rd'],
            ['name' => 'Shop Lead Kim', 'email' => 'parts@eastvalleygarage.example', 'phone' => '(480) 555-3310', 'company' => 'East Valley Garage', 'city' => 'Tempe', 'state' => 'AZ', 'zip' => '85281', 'address' => '1200 W University Dr'],
            ['name' => 'Rina Patel', 'email' => 'ops@scottsdaleimport.example', 'phone' => '(480) 555-3399', 'company' => 'Scottsdale Import Care', 'city' => 'Scottsdale', 'state' => 'AZ', 'zip' => '85251', 'address' => '7000 E Indian School Rd'],
            ['name' => 'Marcus Hale', 'email' => 'marcus.hale@example.com', 'phone' => '(602) 555-3188', 'company' => null, 'city' => 'Phoenix', 'state' => 'AZ', 'zip' => '85004', 'address' => '200 E Washington St'],
            ['name' => 'Elena Brooks', 'email' => 'elena@desertfleet.example', 'phone' => '(602) 555-3177', 'company' => 'Desert Fleet Services', 'city' => 'Phoenix', 'state' => 'AZ', 'zip' => '85034', 'address' => '4000 E Washington St'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Brake kit — Alvarez', 'service_type' => 'brakes', 'status' => 'scheduled', 'sq_ft' => 4, 'quoted_amount' => 248],
            ['customer' => 1, 'title' => 'Will-call pads — East Valley Garage', 'service_type' => 'willcall', 'status' => 'in_progress', 'sq_ft' => 12, 'quoted_amount' => 768],
            ['customer' => 2, 'title' => 'Battery + test — Scottsdale Import', 'service_type' => 'battery', 'status' => 'quoted', 'sq_ft' => 1, 'quoted_amount' => 189],
            ['customer' => 3, 'title' => 'Filter kit — Hale', 'service_type' => 'fluids', 'status' => 'completed', 'sq_ft' => 3, 'quoted_amount' => 66, 'final_amount' => 60],
            ['customer' => 4, 'title' => 'Route delivery — Desert Fleet', 'service_type' => 'delivery', 'status' => 'invoiced', 'sq_ft' => 8, 'quoted_amount' => 96, 'final_amount' => 96],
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
                    'notes' => 'Seeded demo job for Torquebay ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (8.60/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+8.60/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+8.60/100), 2) : 0,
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
            ['title' => 'Will-call ready — East Valley Garage'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'pickup',
                'starts_at' => now()->addDays(1)->setTime(9, 0),
                'ends_at' => now()->addDays(1)->setTime(10, 0),
                'status' => 'scheduled',
                'location' => $customers[1]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Delivery window — Desert Fleet'],
            [
                'customer_id' => $customers[4]->id,
                'project_id' => $projectModels[4]->id,
                'type' => 'delivery',
                'starts_at' => now()->addDays(2)->setTime(13, 0),
                'ends_at' => now()->addDays(2)->setTime(15, 0),
                'status' => 'confirmed',
                'location' => $customers[4]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Vehicle Notes Beat Guesswork at the Counter',
                'excerpt' => 'Year/make/model is not always enough.',
                'cover' => 'https://images.unsplash.com/photo-1486262715619-67b85e0b08d3?auto=format&fit=crop&w=1200&q=80',
                'body' => "Torquebay stores application notes so reorders match the last correct pull.",
            ],
            [
                'title' => 'Phoenix Heat and Battery Reality',
                'excerpt' => 'Summer CCA demand is not theoretical.',
                'cover' => 'https://images.unsplash.com/photo-1492144534655-ae79c964c9d7?auto=format&fit=crop&w=1200&q=80',
                'body' => "We stock and advise for desert heat cycles.",
            ],
            [
                'title' => 'Will-Call Ready Times Shops Can Trust',
                'excerpt' => 'Techs plan around honesty, not optimism.',
                'cover' => 'https://images.unsplash.com/photo-1487754180451-c456f719a1fc?auto=format&fit=crop&w=1200&q=80',
                'body' => "Ready flags update when the bin is actually pulled.",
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
            ['category' => 'issues', 'title' => 'Part did not fit last purchase', 'body' => "Bring the old part or VIN. We log application notes before reorder."],
            ['category' => 'issues', 'title' => 'Core return not credited', 'body' => "Return cores with the ticket reference. Desk posts credit on the invoice."],
            ['category' => 'guides', 'title' => 'Prep for a brake parts pull', 'body' => "1. Have year/make/model or VIN.
2. Note front vs rear.
3. Ask about hardware kits.
4. Confirm rotor thickness needs."],
            ['category' => 'guides', 'title' => 'From lookup to will-call', 'body' => "Lookup.
Confirm application.
Pull bin.
Ready flag.
Pickup/delivery.
Invoice."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add customers/shops.
2. Create will-call/delivery jobs.
3. Schedule pickups.
4. Track inventory SKUs.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: orders, inventory, invoices, deliveries.
Staff: counter notes and appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Popular pad SKU shows zero mid-day', 'body' => "Reconcile open will-calls. Restock. Adjust stock_qty after count."],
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
