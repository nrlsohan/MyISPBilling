<?php

namespace Database\Seeders;

use App\Models\MainSiteData;
use App\Models\RouterList;
use App\Models\Team;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        MainSiteData::setValue('site_name', 'Leon Telecom');
        MainSiteData::setValue('site_title', 'Leon Telecom'); MainSiteData::setValue('portal_name', 'Leon Telecom'); MainSiteData::setValue('site_favicon', 'images/favicon.png'); MainSiteData::setValue('favicon', 'images/favicon.png');
        MainSiteData::setValue('theme_preset', 'neo');
        MainSiteData::setValue('theme_name', 'midnight_purple');
        MainSiteData::setValue('theme_primary_color', '#6366f1');
        MainSiteData::setValue('theme_accent_color', '#06b6d4');
        MainSiteData::setValue('theme_card_style', 'glass');
        MainSiteData::setValue('theme_border_radius', '20px');
        RouterList::create([
            'router_name' => 'Test Router',
            'ip_address' => '127.0.0.1',
            'username' => 'root',
            'password' => '1234',
            'action' => 'connected',
            'ssh_port' => '22',
        ]);
        $testUser = User::create(['name' => 'Test User', 'email' => 'test@example.com', 'email_verified_at' => now(), 'password' => Hash::make('password')]);
        $testUser->ownedTeams()->save(Team::forceCreate(['user_id' => $testUser->id, 'name' => "Test User's Team", 'personal_team' => true]));
        $this->call([
            PermissionSeeder::class,
            RoleSeeder::class,
            SuperAdminSeeder::class,
            ResellerModuleSeeder::class,
            SmsTemplateSeeder::class,
        ]);
    }
}
