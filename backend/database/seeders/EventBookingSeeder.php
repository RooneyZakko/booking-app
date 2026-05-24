<?php

namespace Database\Seeders;

use App\Models\Artist;
use App\Models\Category;
use App\Models\Event;
use App\Models\TicketCategory;
use App\Models\Venue;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class EventBookingSeeder extends Seeder
{
    public function run(): void
    {
        $category = Category::create([
            'name' => 'Concert',
            'slug' => 'concert',
            'description' => 'Muziek evenementen en live optredens.',
        ]);

        $artist = Artist::create([
            'name' => 'DJ Nova',
            'slug' => 'dj-nova',
            'bio' => 'Populaire DJ voor grote evenementen.',
        ]);

        $venue = Venue::create([
            'name' => 'Main Event Hall',
            'address' => 'Stationsstraat 10',
            'city' => 'Tilburg',
            'postal_code' => '5038 AA',
            'capacity' => 500,
            'description' => 'Moderne evenementenlocatie in Tilburg.',
        ]);

        $event = Event::create([
            'category_id' => $category->id,
            'artist_id' => $artist->id,
            'venue_id' => $venue->id,
            'title' => 'Summer Music Night',
            'slug' => Str::slug('Summer Music Night'),
            'description' => 'Een professionele muziekavond met live DJ en entertainment.',
            'start_datetime' => now()->addWeeks(2),
            'end_datetime' => now()->addWeeks(2)->addHours(4),
            'base_price' => 25.00,
            'capacity' => 500,
            'status' => 'published',
            'is_featured' => true,
        ]);

        TicketCategory::create([
            'event_id' => $event->id,
            'name' => 'Standard',
            'description' => 'Normaal ticket',
            'price' => 25.00,
            'quantity_available' => 400,
            'quantity_sold' => 0,
        ]);

        TicketCategory::create([
            'event_id' => $event->id,
            'name' => 'VIP',
            'description' => 'VIP ticket met betere plaatsen',
            'price' => 75.00,
            'quantity_available' => 100,
            'quantity_sold' => 0,
        ]);
    }
}