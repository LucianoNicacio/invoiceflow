<?php

namespace Database\Seeders;

use App\Models\Client;
use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Models\Product;
use App\Models\Team;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        $user = User::factory()->create([
            'name' => 'Demo User',
            'email' => 'demo@invoiceflow.com',
            'password' => bcrypt('password'),
        ]);

        // Create team and attach user as owner
        $team = Team::factory()->create([
            'name' => 'Demo Web Agency',
            'slug' => 'demo-web-agency',
        ]);

        $team->users()->attach($user->id, ['role' => 'owner']);

        // Create products
        $products = Product::factory()->count(8)->forTeam($team)->create();

        // Create Clients
        $clients = Client::factory()->count(10)->forTeam($team)->create();

        //Create invoices with items
        foreach ($clients->random(6) as $client) {
            $invoiceCount = fake()->numberBetween(1, 3);

            for ($i = 0; $i < $invoiceCount; $i++) {
                $status = fake()->randomElement(['draft', 'sent', 'paid', 'overdue']);

                $invoice = Invoice::factory()
                    ->forTeam($team, $client)
                    ->when($status === 'sent', fn($f) => $f->sent())
                    ->when($status === 'paid', fn($f) => $f->paid())
                    ->when($status === 'overdue', fn($f) => $f->overdue())
                    ->create();

                // Add 1-4 line items
                $itemCount = fake()->numberBetween(1, 4);
                for ($j = 0; $j < $itemCount; $j++) {
                    $product = $products->random();
                    InvoiceItem::create([
                        'invoice_id' => $invoice->id,
                        'product_id' => $product->id,
                        'description' => $product->name,
                        'quantity' => fake()->randomFloat(2, 1, 10),
                        'unit' => $product->unit,
                        'unit_price' => $product->price,
                        'sort_order' => $j,
                    ]);
                }

                // Totals auto-calculate by model events

            }
        }
        $this->command->info('✓ Created demo user: demo@invoiceflow.test / password');
        $this->command->info('✓ Created team: ' . $team->name);
        $this->command->info('✓ Created ' . $products->count() . ' products');
        $this->command->info('✓ Created ' . $clients->count() . ' clients');
        $this->command->info('✓ Created ' . Invoice::count() . ' invoices');
    }
}
