<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Event;
use App\Models\Artist;
use App\Models\Venue;
use App\Models\Category;
use App\Models\TicketCategory;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        /*
        |--------------------------------------------------------------------------
        | Admin User
        |--------------------------------------------------------------------------
        */

        User::create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
            'is_active' => true,
        ]);

        /*
        |--------------------------------------------------------------------------
        | Normal User
        |--------------------------------------------------------------------------
        */

        User::create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => Hash::make('password123'),
            'role' => 'user',
            'is_active' => true,
        ]);

        /*
        |--------------------------------------------------------------------------
        | Category
        |--------------------------------------------------------------------------
        */

        $category = Category::create([
            'name' => 'Concert',
            'slug' => 'concert',
            'description' => 'Concerten en live muziek evenementen.',
        ]);

        /*
        |--------------------------------------------------------------------------
        | Artist
        |--------------------------------------------------------------------------
        */

        $artist = Artist::create([
            'name' => 'DJ Nova',
            'slug' => 'dj-nova',
            'bio' => 'Professionele DJ voor grote evenementen.',
        ]);

        /*
        |--------------------------------------------------------------------------
        | Venue
        |--------------------------------------------------------------------------
        */

        $venue = Venue::create([
            'name' => 'Main Event Hall',
            'address' => 'Stationsstraat 10',
            'city' => 'Tilburg',
            'postal_code' => '5038 AA',
            'capacity' => 500,
            'description' => 'Moderne evenementenlocatie.',
        ]);

        /*
        |--------------------------------------------------------------------------
        | Event
        |--------------------------------------------------------------------------
        */

        $event = Event::create([
            'category_id' => $category->id,
            'artist_id' => $artist->id,
            'venue_id' => $venue->id,

            'title' => 'Summer Music Night',

            'slug' => Str::slug(
                'Summer Music Night'
            ),

            'description' => 'Een professionele muziekavond met live DJ entertainment.',

            'start_datetime' => now()->addWeeks(2),

            'end_datetime' => now()
                ->addWeeks(2)
                ->addHours(4),

            'base_price' => 25.00,

            'capacity' => 500,

            'status' => 'published',

            'is_featured' => true,
        ]);

        /*
        |--------------------------------------------------------------------------
        | Ticket Categories
        |--------------------------------------------------------------------------
        */

        TicketCategory::create([
            'event_id' => $event->id,
            'name' => 'Standard',
            'description' => 'Normaal toegangsticket',
            'price' => 25.00,
            'quantity_available' => 400,
            'quantity_sold' => 0,
        ]);

        TicketCategory::create([
            'event_id' => $event->id,
            'name' => 'VIP',
            'description' => 'VIP ticket met premium toegang',
            'price' => 75.00,
            'quantity_available' => 100,
            'quantity_sold' => 0,
        ]);
    }
}