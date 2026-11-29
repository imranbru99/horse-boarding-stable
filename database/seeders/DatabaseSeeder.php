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
                'phone' => '(859) 555-0162',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@ridgepasturestables.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(859) 555-0162',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'barn@ridgepasturestables.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(859) 555-0162',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Ridgepasture Stables',
            'company_phone' => '(859) 555-0162',
            'company_email' => 'hello@ridgepasturestables.example',
            'whatsapp' => '18595550162',
            'service_area' => 'Lexington, Versailles, Nicholasville, Georgetown & Central Kentucky',
            'tax_rate' => '6.00',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Full-Care Board Month', 'sku' => 'HB-FULL', 'category' => 'service', 'unit_cost' => 450, 'unit_price' => 750, 'stock_qty' => 999],
            ['name' => 'Pasture Board Month', 'sku' => 'HB-PAST', 'category' => 'service', 'unit_cost' => 280, 'unit_price' => 480, 'stock_qty' => 999],
            ['name' => 'Arena Membership Month', 'sku' => 'HB-ARENA', 'category' => 'service', 'unit_cost' => 40, 'unit_price' => 95, 'stock_qty' => 999],
            ['name' => 'Blanketing Add-On Month', 'sku' => 'HB-BLKT', 'category' => 'service', 'unit_cost' => 25, 'unit_price' => 65, 'stock_qty' => 999],
            ['name' => 'Guest Stall Night', 'sku' => 'HB-GUEST', 'category' => 'service', 'unit_cost' => 35, 'unit_price' => 75, 'stock_qty' => 999],
            ['name' => 'Orchard Grass Bale', 'sku' => 'FD-HAY', 'category' => 'supplies', 'unit_cost' => 8, 'unit_price' => 0, 'stock_qty' => 120],
            ['name' => 'Grain Bag Custom', 'sku' => 'FD-GRN', 'category' => 'supplies', 'unit_cost' => 18, 'unit_price' => 0, 'stock_qty' => 40],
            ['name' => 'Bedding Bag', 'sku' => 'SUP-BED', 'category' => 'supplies', 'unit_cost' => 6, 'unit_price' => 0, 'stock_qty' => 90],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Claire Benton', 'email' => 'claire@example.com', 'phone' => '(859) 555-3301', 'company' => null, 'city' => 'Lexington', 'state' => 'KY', 'zip' => '40503', 'address' => '2000 Nicholasville Rd'],
            ['name' => 'Hugh Mercer', 'email' => 'hugh@bluegrasssporthorses.com', 'phone' => '(859) 555-3310', 'company' => 'Bluegrass Sport Horses', 'city' => 'Versailles', 'state' => 'KY', 'zip' => '40383', 'address' => '100 Main St'],
            ['name' => 'Elena Vargas', 'email' => 'ops@jessamineequine.com', 'phone' => '(859) 555-3399', 'company' => 'Jessamine Equine', 'city' => 'Nicholasville', 'state' => 'KY', 'zip' => '40356', 'address' => '300 N Main'],
            ['name' => 'Owen Hart', 'email' => 'owen.hart@example.com', 'phone' => '(859) 555-3188', 'company' => null, 'city' => 'Georgetown', 'state' => 'KY', 'zip' => '40324', 'address' => '150 E Main'],
            ['name' => 'Ruth Kim', 'email' => 'ruth@oakandpine.org', 'phone' => '(859) 555-3177', 'company' => 'Oak & Pine Realty', 'city' => 'Lexington', 'state' => 'KY', 'zip' => '40507', 'address' => '100 Cheapside'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Full-care intake — mare Claire', 'service_type' => 'full_care', 'status' => 'scheduled', 'sq_ft' => 30, 'quoted_amount' => 750],
            ['customer' => 1, 'title' => 'Pasture board — gelding Mercer', 'service_type' => 'pasture', 'status' => 'in_progress', 'sq_ft' => 30, 'quoted_amount' => 480],
            ['customer' => 2, 'title' => 'Arena membership — Vargas', 'service_type' => 'arena', 'status' => 'quoted', 'sq_ft' => 0, 'quoted_amount' => 95],
            ['customer' => 3, 'title' => 'Blanketing season — Hart', 'service_type' => 'blanket', 'status' => 'completed', 'sq_ft' => 90, 'quoted_amount' => 195, 'final_amount' => 190],
            ['customer' => 4, 'title' => 'Guest stall — show weekend', 'service_type' => 'guest', 'status' => 'invoiced', 'sq_ft' => 2, 'quoted_amount' => 150, 'final_amount' => 150],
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
                    'notes' => 'Seeded demo job for Ridgepasture ERP.',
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
            ['title' => 'Barn tour — Benton mare'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'tour',
                'starts_at' => now()->addDays(1)->setTime(10, 0),
                'ends_at' => now()->addDays(1)->setTime(11, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Farrier day — Mercer barn'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'farrier',
                'starts_at' => now()->addDays(2)->setTime(13, 0),
                'ends_at' => now()->addDays(2)->setTime(16, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'How We Build Turnout Groups',
                'excerpt' => 'Temperament and forage matter more than convenience.',
                'cover' => 'https://images.unsplash.com/photo-1553284965-83fd3e82fa5a?auto=format&fit=crop&w=1200&q=80',
                'body' => "Ridgepasture logs group mates and rest paddocks so grass and horses stay workable through summer.",
            ],
            [
                'title' => 'Feed Sheets That Survive Shift Changes',
                'excerpt' => 'The morning crew and evening crew must feed the same horse.',
                'cover' => 'https://images.unsplash.com/photo-1598974357801-cbca100e65d3?auto=format&fit=crop&w=1200&q=80',
                'body' => "ERP feed sheets print grain, hay, and supplements for every stall card.",
            ],
            [
                'title' => 'Arena Booking Without Text Chaos',
                'excerpt' => 'Lessons and free-rides need a shared calendar.',
                'cover' => 'https://images.unsplash.com/photo-1511886929837-354d827aa814?auto=format&fit=crop&w=1200&q=80',
                'body' => "Boarders reserve arena slots in the system so collisions are caught early.",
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
            ['category' => 'issues', 'title' => 'Horse not finishing grain', 'body' => "1. Check dental / vet notes with owner.
2. Confirm feed sheet accuracy.
3. Rule out herd stress at turnout.
4. Adjust slowly with owner approval."],
            ['category' => 'issues', 'title' => 'Blanket left on during warm spell', 'body' => "Follow owner thresholds, log weather, and update the blanketing appointment series."],
            ['category' => 'guides', 'title' => 'New boarder intake checklist', 'body' => "1. Coggins and vaccine records.
2. Feed and supplement list.
3. Emergency contacts.
4. Farrier/vet preferences."],
            ['category' => 'guides', 'title' => 'From tour to first month board', 'body' => "Tour.
Contract.
Stall assigned.
Feed sheet live.
First invoice."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add owners.
2. Create boarder jobs.
3. Schedule arena and farrier days.
4. Track hay and bedding.
5. Invoice monthly.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: boarders, inventory, invoices, scheduling.
Staff: barn-facing stall and appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Hay stock zero but barn has bales', 'body' => "Adjust stock after physical count. Deduct open boarder usage. Reorder when under threshold."],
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
