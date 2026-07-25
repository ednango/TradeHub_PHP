<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Auction;
use Carbon\Carbon;

class ActiveAuctionSeeder extends Seeder
{
    public function run(): void
    {
        $now = Carbon::now();

        // Auction 1: iPhone 15 Pro Max
        Auction::create([
            'listing_id' => 1,
            'shop_id' => 1,
            'starting_price_cents' => 2000000000, // 20 triệu
            'current_price_cents' => 2000000000,
            'bid_increment_cents' => 10000000, // 100k
            'starts_at' => $now->copy()->subHours(2),
            'ends_at' => $now->copy()->addDays(3),
            'status' => 'active',
            'created_by' => 2,
            'total_bids' => 0,
            'auto_extend' => true,
            'extend_minutes' => 5,
        ]);

        // Auction 2: Laptop Dell XPS 13
        Auction::create([
            'listing_id' => 2,
            'shop_id' => 2,
            'starting_price_cents' => 3000000000, // 30 triệu
            'current_price_cents' => 3000000000,
            'bid_increment_cents' => 20000000, // 200k
            'starts_at' => $now->copy()->subHours(1),
            'ends_at' => $now->copy()->addDays(5),
            'status' => 'active',
            'created_by' => 3,
            'total_bids' => 0,
            'auto_extend' => true,
            'extend_minutes' => 5,
        ]);

        // Auction 3: AirPods Pro 2
        Auction::create([
            'listing_id' => 7,
            'shop_id' => 1,
            'starting_price_cents' => 500000000, // 5 triệu
            'current_price_cents' => 500000000,
            'bid_increment_cents' => 5000000, // 50k
            'starts_at' => $now->copy()->subMinutes(30),
            'ends_at' => $now->copy()->addDays(2),
            'status' => 'active',
            'created_by' => 2,
            'total_bids' => 0,
            'auto_extend' => true,
            'extend_minutes' => 5,
        ]);

        $this->command->info('Created 3 active auctions!');
    }
}
