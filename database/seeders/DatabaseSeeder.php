<?php

namespace Database\Seeders;

use App\Models\Media;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Seed Users
        /** @var \App\Models\User $user1 */
        $user1 = User::updateOrCreate(
            ['email' => 'farel@gmail.com'],
            [
                'name' => 'Farel',
                'password' => Hash::make('12345678'),
            ],
        );
        $user1->forceFill(['role' => 'creator'])->save();

        /** @var \App\Models\User $user2 */
        $user2 = User::create([
            'name' => 'Eren Jaeger',
            'email' => 'eren@flipplay.app',
            'password' => Hash::make('password123'),
        ]);

        /** @var \App\Models\User $user3 */
        $user3 = User::create([
            'name' => 'Frieren',
            'email' => 'frieren@flipplay.app',
            'password' => Hash::make('password123'),
        ]);

        // 2. Seed Media (FlipPlay Catalog)
        /** @var \App\Models\Media $media1 */
        $media1 = Media::create([
            'title' => 'Attack on Titan: The Final Season',
            'type' => 'anime',
            'vibe' => 'High-Energy',
            'rating' => 9.1,
            'synopsis' => 'After his hometown is destroyed, Eren Jaeger vows to cleanse the earth of the giant humanoid Titans that have brought humanity to the brink of extinction.',
            'release_year' => 2020,
        ]);

        /** @var \App\Models\Media $media2 */
        $media2 = Media::create([
            'title' => 'Attack on Titan (Manga Edition)',
            'type' => 'manga',
            'vibe' => 'Melancholy',
            'rating' => 8.9,
            'synopsis' => 'Centuries ago, mankind was slaughtered to near extinction by monstrous creatures called Titans. Humanity retreated behind massive walls.',
            'release_year' => 2009,
        ]);

        /** @var \App\Models\Media $media3 */
        $media3 = Media::create([
            'title' => "Frieren: Beyond Journey's End",
            'type' => 'anime',
            'vibe' => 'Cozy-Escapism',
            'rating' => 9.3,
            'synopsis' => 'An elf mage reflects on life and mortality as she embarks on a nostalgic pilgrimage across the continent after her party defeats the Demon King.',
            'release_year' => 2023,
        ]);

        /** @var \App\Models\Media $media4 */
        $media4 = Media::create([
            'title' => "Frieren: Beyond Journey's End (Manga)",
            'type' => 'manga',
            'vibe' => 'Cozy-Escapism',
            'rating' => 9.0,
            'synopsis' => 'The adventure is over, but life goes on for an elf mage just beginning to learn what living is all about.',
            'release_year' => 2020,
        ]);

        /** @var \App\Models\Media $media5 */
        $media5 = Media::create([
            'title' => 'Solo Leveling',
            'type' => 'anime',
            'vibe' => 'High-Energy',
            'rating' => 8.5,
            'synopsis' => 'In a world where hunters must battle deadly monsters, weak hunter Sung Jinwoo is chosen by a mysterious program called the System.',
            'release_year' => 2024,
        ]);

        /** @var \App\Models\Media $media6 */
        $media6 = Media::create([
            'title' => 'Solo Leveling (Manhwa Webtoon)',
            'type' => 'manga',
            'vibe' => 'Binge-Mode',
            'rating' => 8.8,
            'synopsis' => 'The complete webtoon adaptation detailing Sung Jinwoo\'s ascent from the Weakest of All Mankind to the Shadow Monarch.',
            'release_year' => 2018,
        ]);

        /** @var \App\Models\Media $media7 */
        $media7 = Media::create([
            'title' => 'Spy x Family',
            'type' => 'anime',
            'vibe' => 'Cozy-Escapism',
            'rating' => 8.6,
            'synopsis' => 'A spy on an undercover mission marries an assassin and adopts a telepath girl, none of them knowing each other\'s secrets.',
            'release_year' => 2022,
        ]);

        /** @var \App\Models\Media $media8 */
        $media8 = Media::create([
            'title' => 'Cyberpunk: Edgerunners',
            'type' => 'anime',
            'vibe' => 'Melancholy',
            'rating' => 8.7,
            'synopsis' => 'A street kid trying to survive in a technology and body modification-obsessed city loses everything and chooses to become an edgerunner.',
            'release_year' => 2022,
        ]);

        // 3. Seed User Collections (Pivot Relationship)
        $user1->media()->attach([
            $media1->id => ['status' => 'watching', 'notes' => 'Episode 12 next'],
            $media3->id => ['status' => 'completed', 'notes' => 'Masterpiece soundtrack'],
            $media4->id => ['status' => 'reading', 'notes' => 'Chapter 60'],
        ]);

        $user2->media()->attach([
            $media1->id => ['status' => 'completed', 'notes' => 'Tatakae!'],
            $media2->id => ['status' => 'completed', 'notes' => 'Read whole manga'],
        ]);

        $user3->media()->attach([
            $media3->id => ['status' => 'completed', 'notes' => 'Recalling Himmel'],
            $media4->id => ['status' => 'reading', 'notes' => 'Continuous journey'],
            $media7->id => ['status' => 'plan_to_consume', 'notes' => 'Recommended by Fern'],
        ]);
    }
}
