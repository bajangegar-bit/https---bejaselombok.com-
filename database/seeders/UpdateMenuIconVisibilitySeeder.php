<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\MenuItem;

class UpdateMenuIconVisibilitySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Update all existing menu items to show icons by default
        MenuItem::whereNotNull('icon')->update(['show_icon' => true]);
        MenuItem::whereNull('icon')->update(['show_icon' => false]);
        
        $this->command->info('Updated menu icon visibility settings successfully!');
    }
}
