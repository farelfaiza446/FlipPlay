<?php

declare(strict_types=1);

/**
 * ============================================================================
 * FlipPlay Backend Engine Prototype - CLI Interactive & Simulation System
 * Case Study: FlipPlay ("Watch it. Read it. One place.")
 * 
 * Demonstrates:
 * 1. Multiple Classes: Media (Abstract Base), Anime, Manga, User, Library
 * 2. Constructors (__construct) with strict property initialization
 * 3. Encapsulation & Access Modifiers (public, protected, private)
 * 4. Inheritance & Polymorphism (Anime & Manga extend Media, overriding getMediaType & getSpecificDetails)
 * 5. Namespaces (FlipPlay\Models, FlipPlay\Services) & PSR-4 Autoloading
 * 6. Type Hinting & Return Type Declarations on all methods
 * ============================================================================
 */

// --- PSR-4 Autoloader for FlipPlay Namespace ---
spl_autoload_register(function (string $class): void {
    $prefix = 'FlipPlay\\';
    $baseDir = __DIR__ . DIRECTORY_SEPARATOR . 'app' . DIRECTORY_SEPARATOR;

    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) {
        return;
    }

    $relativeClass = substr($class, $len);
    $file = $baseDir . str_replace('\\', DIRECTORY_SEPARATOR, $relativeClass) . '.php';

    if (file_exists($file)) {
        require_once $file;
    }
});

use FlipPlay\Models\Anime;
use FlipPlay\Models\Manga;
use FlipPlay\Models\Media;
use FlipPlay\Models\User;
use FlipPlay\Services\Library;

// Terminal Helper Functions
function printDivider(int $len = 75, string $char = "="): void
{
    echo str_repeat($char, $len) . "\n";
}

function printHeader(string $title): void
{
    echo "\n";
    printDivider(75, "=");
    echo "  " . strtoupper($title) . "\n";
    printDivider(75, "=");
}

function printBanner(): void
{
    echo "\n";
    echo "╔═════════════════════════════════════════════════════════════════════════╗\n";
    echo "║                      FLIPPLAY BACKEND ENGINE PROTOTYPE                  ║\n";
    echo "║                  \"Watch the episode. Read the next chapter.\"            ║\n";
    echo "║                      OOP CLI Interactive Engine v2.0                    ║\n";
    echo "╚═════════════════════════════════════════════════════════════════════════╝\n";
}

function prompt(string $label): string
{
    echo $label . ": ";
    $input = fgets(STDIN);
    return $input !== false ? trim($input) : '';
}

function renderMediaTable(array $items): void
{
    if (empty($items)) {
        echo "  [i] Tidak ada media yang ditemukan.\n";
        return;
    }

    echo sprintf(
        "%-5s | %-36s | %-15s | %-14s | %-6s\n",
        "ID", "TITLE", "FORMAT", "VIBE", "RATING"
    );
    echo str_repeat("-", 85) . "\n";

    foreach ($items as $media) {
        if ($media instanceof Media) {
            echo sprintf(
                "#%-4d | %-36s | %-15s | %-14s | ★ %.1f\n",
                $media->getId(),
                mb_strimwidth($media->getTitle(), 0, 36, "..."),
                $media->getMediaType(),
                $media->getVibe(),
                $media->getRating()
            );
        }
    }
}

// Inisialisasi Data Awal (Seeding)
function initializeSampleData(Library $library): void
{
    $seed = [
        new Anime(
            id: 101,
            title: "Attack on Titan: The Final Season",
            vibe: "High-Energy",
            rating: 9.1,
            synopsis: "After his hometown is destroyed, Eren Jaeger vows to cleanse the earth of the giant humanoid Titans that have brought humanity to the brink of extinction.",
            releaseYear: 2020,
            episodeCount: 28,
            durationPerEpisode: 24,
            studio: "MAPPA",
            streamQuality: "4K Ultra HD"
        ),
        new Manga(
            id: 102,
            title: "Attack on Titan (Manga Edition)",
            vibe: "Melancholy",
            rating: 8.9,
            synopsis: "Centuries ago, mankind was slaughtered to near extinction by monstrous creatures called Titans. Humanity retreated behind massive walls.",
            releaseYear: 2009,
            chapterCount: 139,
            volumeCount: 34,
            author: "Hajime Isayama",
            readingDirection: "Right-to-Left (RTL)"
        ),
        new Anime(
            id: 103,
            title: "Frieren: Beyond Journey's End",
            vibe: "Cozy-Escapism",
            rating: 9.3,
            synopsis: "An elf mage reflects on life and mortality as she embarks on a nostalgic pilgrimage across the continent after her party defeats the Demon King.",
            releaseYear: 2023,
            episodeCount: 28,
            durationPerEpisode: 24,
            studio: "Madhouse",
            streamQuality: "1080p FHD"
        ),
        new Manga(
            id: 104,
            title: "Frieren: Beyond Journey's End (Manga)",
            vibe: "Cozy-Escapism",
            rating: 9.0,
            synopsis: "The adventure is over, but life goes on for an elf mage just beginning to learn what living is all about.",
            releaseYear: 2020,
            chapterCount: 128,
            volumeCount: 13,
            author: "Kanehito Yamada & Tsukasa Abe",
            readingDirection: "Right-to-Left (RTL)"
        ),
        new Anime(
            id: 105,
            title: "Solo Leveling",
            vibe: "High-Energy",
            rating: 8.5,
            synopsis: "In a world where hunters must battle deadly monsters, weak hunter Sung Jinwoo is chosen by a mysterious program called the System.",
            releaseYear: 2024,
            episodeCount: 12,
            durationPerEpisode: 24,
            studio: "A-1 Pictures",
            streamQuality: "4K Ultra HD"
        ),
        new Manga(
            id: 106,
            title: "Solo Leveling (Manhwa Webtoon)",
            vibe: "Binge-Mode",
            rating: 8.8,
            synopsis: "The complete webtoon adaptation detailing Sung Jinwoo's ascent from the Weakest of All Mankind to the Shadow Monarch.",
            releaseYear: 2018,
            chapterCount: 200,
            volumeCount: 10,
            author: "Chugong & DUBU (REDICE Studio)",
            readingDirection: "Top-to-Bottom (Webtoon)"
        ),
        new Anime(
            id: 107,
            title: "Spy x Family",
            vibe: "Cozy-Escapism",
            rating: 8.6,
            synopsis: "A spy on an undercover mission marries an assassin and adopts a girl who is a telepath, none of them knowing each other's secrets.",
            releaseYear: 2022,
            episodeCount: 25,
            durationPerEpisode: 24,
            studio: "Wit Studio & CloverWorks",
            streamQuality: "1080p FHD"
        ),
        new Anime(
            id: 108,
            title: "Cyberpunk: Edgerunners",
            vibe: "Melancholy",
            rating: 8.7,
            synopsis: "A street kid trying to survive in a technology and body modification-obsessed city of the future loses everything and chooses to become an edgerunner.",
            releaseYear: 2022,
            episodeCount: 10,
            durationPerEpisode: 25,
            studio: "Studio Trigger",
            streamQuality: "4K HDR"
        )
    ];

    foreach ($seed as $item) {
        $library->addMedia($item);
    }
}

// Simulasi Otomatis (Auto Demo)
function runAutomatedSimulation(Library $library, User $user): void
{
    printHeader("STEP 1: Add Media to FlipPlay Library");
    foreach ($library->getAllMedia() as $item) {
        echo sprintf("  [+] Registered %-14s: %-36s (Vibe: %s)\n", $item->getMediaType(), $item->getTitle(), $item->getVibe());
    }
    echo "\n>> Total media registered in Library: " . $library->count() . " items.\n";

    printHeader("STEP 2: Display All Available Media");
    renderMediaTable($library->getAllMedia());

    printHeader("STEP 3: Search Media by Title");
    $queries = ["Frieren", "Titan", "NonExistent"];
    foreach ($queries as $q) {
        echo "\n--- Pencarian: \"{$q}\" ---\n";
        $results = $library->searchByTitle($q);
        if (empty($results)) {
            echo "  [i] Tidak ada media yang cocok dengan \"{$q}\".\n";
        } else {
            echo "  Ditemukan " . count($results) . " item:\n";
            foreach ($results as $res) {
                echo "    -> " . $res->getSummary() . "\n";
            }
        }
    }

    printHeader("STEP 4: Display Detailed Information (Polymorphism Showcase)");
    echo "1. Detail Anime (format tontonan):\n";
    $anime = $library->findById(101);
    if ($anime) {
        echo $anime->getDetailedInfo();
    }

    echo "2. Detail Manga (format bacaan):\n";
    $manga = $library->findById(102);
    if ($manga) {
        echo $manga->getDetailedInfo();
    }

    printHeader("STEP 5: User Media Collection & Watchlist");
    echo "Profil Pengguna:\n";
    echo "  Nama            : " . $user->getUsername() . "\n";
    echo "  Membership Tier : " . $user->getMembershipTier() . "\n";
    echo "  ID Akun         : #" . $user->getId() . "\n\n";

    echo "Menambahkan media ke koleksi...\n";
    foreach ([101, 103, 104, 106] as $mid) {
        $media = $library->findById($mid);
        if ($media) {
            $user->addToCollection($media);
            echo "  [+] Ditambahkan: " . $media->getTitle() . " (" . $media->getMediaType() . ")\n";
        }
    }

    echo "\nUji proteksi duplikasi (#101):\n";
    $dup = $library->findById(101);
    if ($dup) {
        $res = $user->addToCollection($dup);
        echo $res ? "  [+] Berhasil ditambahkan.\n" : "  [!] Sudah ada di koleksi, duplikasi dicegah!\n";
    }

    echo "\n--- Daftar Koleksi {$user->getUsername()} ({$user->getCollectionCount()} item) ---\n";
    echo sprintf(
        "%-5s | %-32s | %-14s | %-13s | %-18s\n",
        "ID", "TITLE", "TYPE", "VIBE", "CONSUMPTION METRIC"
    );
    echo str_repeat("-", 90) . "\n";
    foreach ($user->getCollection() as $colItem) {
        $metric = ($colItem instanceof Anime) 
            ? "Watch: " . $colItem->getFormattedWatchTime() 
            : (($colItem instanceof Manga) ? "Read: ~" . $colItem->getEstimatedReadingHours() . " hrs" : "-");
        echo sprintf(
            "#%-4d | %-32s | %-14s | %-13s | %-18s\n",
            $colItem->getId(),
            mb_strimwidth($colItem->getTitle(), 0, 32, "..."),
            $colItem->getMediaType(),
            $colItem->getVibe(),
            $metric
        );
    }

    printHeader("BONUS: FlipPlay 'The Vibe Grid' Filter");
    echo "Filter mood/vibe 'Cozy-Escapism':\n";
    foreach ($library->filterByVibe("Cozy-Escapism") as $vItem) {
        echo "  [Chill Vibe] " . $vItem->getSummary() . "\n";
    }

    printHeader("Simulasi Berhasil Selesai");
}

// Inisialisasi Instance
$library = new Library();
initializeSampleData($library);
$user = new User(id: 1, username: "ArimaKousei", membershipTier: "Early Access VIP");

// Cek apakah dijalankan dengan argumen non-interaktif seperti `php index.php --auto`
global $argv;
if (isset($argv[1]) && in_array($argv[1], ['--auto', '--demo', '-a', '-d'], true)) {
    printBanner();
    runAutomatedSimulation($library, $user);
    exit(0);
}

// ============================================================================
// MENU INTERAKTIF CLI
// ============================================================================
printBanner();

while (true) {
    echo "\n" . str_repeat("-", 50) . "\n";
    echo "               MENU UTAMA FLIPPLAY\n";
    echo str_repeat("-", 50) . "\n";
    echo "  [1] Tampilkan Semua Media di Library (Catalog)\n";
    echo "  [2] Cari Media berdasarkan Judul (Search)\n";
    echo "  [3] Tampilkan Kartu Informasi Detail (Polymorphic Details)\n";
    echo "  [4] Tambah Media Baru ke Library (Anime / Manga)\n";
    echo "  [5] Kelola Koleksi / Watchlist Pengguna\n";
    echo "  [6] Filter berdasarkan The Vibe Grid (Mood)\n";
    echo "  [7] Jalankan Auto-Demo Lengkap (Step 1 s/d 5 Otomatis)\n";
    echo "  [0] Keluar (Exit)\n";
    echo str_repeat("-", 50) . "\n";

    $choice = prompt("Pilih menu [0-7]");

    switch ($choice) {
        case '1':
            printHeader("Daftar Semua Media di Library");
            renderMediaTable($library->getAllMedia());
            break;

        case '2':
            printHeader("Pencarian Media");
            $q = prompt("Masukkan kata kunci judul");
            if ($q === '') {
                echo "  [!] Kata kunci tidak boleh kosong.\n";
                break;
            }
            $results = $library->searchByTitle($q);
            echo "\nHasil Pencarian untuk \"{$q}\":\n";
            renderMediaTable($results);
            break;

        case '3':
            printHeader("Informasi Detail Media");
            $idStr = prompt("Masukkan ID Media (contoh: 101, 102, 103)");
            $id = (int)$idStr;
            $media = $library->findById($id);
            if ($media === null) {
                echo "  [!] Media dengan ID #{$id} tidak ditemukan.\n";
            } else {
                echo "\n" . $media->getDetailedInfo();
            }
            break;

        case '4':
            printHeader("Tambah Media Baru ke Library");
            echo "Format media:\n  [1] Anime (Watch)\n  [2] Manga (Read)\n";
            $type = prompt("Pilih format [1/2]");

            $id = $library->count() + 101;
            $title = prompt("Judul");
            echo "Pilihan Vibe: High-Energy, Melancholy, Cozy-Escapism, Binge-Mode\n";
            $vibe = prompt("Vibe");
            $rating = (float)prompt("Rating (0.0 - 10.0)");
            $synopsis = prompt("Sinopsis singkat");
            $year = (int)prompt("Tahun Rilis");

            if ($type === '1') {
                $episodes = (int)prompt("Jumlah Episode");
                $duration = (int)prompt("Durasi per episode (menit, default 24)");
                $studio = prompt("Nama Studio Produksi");
                $quality = prompt("Kualitas Streaming (contoh: 1080p FHD, 4K)");

                $newMedia = new Anime(
                    $id,
                    $title,
                    $vibe ?: "High-Energy",
                    $rating ?: 8.0,
                    $synopsis ?: "No synopsis provided.",
                    $year ?: 2024,
                    $episodes ?: 12,
                    $duration ?: 24,
                    $studio ?: "Independent",
                    $quality ?: "1080p FHD"
                );
            } else {
                $chapters = (int)prompt("Jumlah Chapter");
                $volumes = (int)prompt("Jumlah Volume");
                $author = prompt("Nama Penulis/Mangaka");
                $direction = prompt("Arah Baca (default: Right-to-Left (RTL))");

                $newMedia = new Manga(
                    $id,
                    $title,
                    $vibe ?: "Cozy-Escapism",
                    $rating ?: 8.0,
                    $synopsis ?: "No synopsis provided.",
                    $year ?: 2024,
                    $chapters ?: 50,
                    $volumes ?: 5,
                    $author ?: "Anonymous",
                    $direction ?: "Right-to-Left (RTL)"
                );
            }

            $library->addMedia($newMedia);
            echo "\n  [✓] Sukses menambahkan " . $newMedia->getTitle() . " (#{$id}) ke Library!\n";
            break;

        case '5':
            printHeader("Koleksi Pengguna: " . $user->getUsername());
            echo "  [1] Lihat Koleksi Saat Ini\n";
            echo "  [2] Tambah Media ke Koleksi\n";
            echo "  [3] Hapus Media dari Koleksi\n";
            $sub = prompt("Pilih opsi [1-3]");

            if ($sub === '1') {
                $cols = $user->getCollection();
                if (empty($cols)) {
                    echo "  [i] Koleksi masih kosong.\n";
                } else {
                    echo "\nTotal Item: " . $user->getCollectionCount() . "\n";
                    echo sprintf(
                        "%-5s | %-32s | %-14s | %-13s | %-18s\n",
                        "ID", "TITLE", "TYPE", "VIBE", "CONSUMPTION METRIC"
                    );
                    echo str_repeat("-", 90) . "\n";
                    foreach ($cols as $item) {
                        $metric = ($item instanceof Anime) 
                            ? "Watch: " . $item->getFormattedWatchTime() 
                            : (($item instanceof Manga) ? "Read: ~" . $item->getEstimatedReadingHours() . " hrs" : "-");
                        echo sprintf(
                            "#%-4d | %-32s | %-14s | %-13s | %-18s\n",
                            $item->getId(),
                            mb_strimwidth($item->getTitle(), 0, 32, "..."),
                            $item->getMediaType(),
                            $item->getVibe(),
                            $metric
                        );
                    }
                }
            } elseif ($sub === '2') {
                $targetId = (int)prompt("Masukkan ID Media yang ingin ditambahkan");
                $media = $library->findById($targetId);
                if ($media === null) {
                    echo "  [!] Media #{$targetId} tidak ditemukan di Library.\n";
                } else {
                    $added = $user->addToCollection($media);
                    if ($added) {
                        echo "  [✓] Berhasil menambahkan {$media->getTitle()} ke koleksi!\n";
                    } else {
                        echo "  [!] Media tersebut sudah ada di koleksi Anda.\n";
                    }
                }
            } elseif ($sub === '3') {
                $targetId = (int)prompt("Masukkan ID Media yang ingin dihapus");
                $removed = $user->removeFromCollection($targetId);
                if ($removed) {
                    echo "  [✓] Berhasil menghapus media #{$targetId} dari koleksi!\n";
                } else {
                    echo "  [!] Media #{$targetId} tidak ada di koleksi Anda.\n";
                }
            }
            break;

        case '6':
            printHeader("The Vibe Grid - Mood Filter");
            echo "Pilih Vibe:\n";
            echo "  [1] High-Energy    (Action, Shonen, Adrenaline)\n";
            echo "  [2] Melancholy     (Drama, Emotional, Deep)\n";
            echo "  [3] Cozy-Escapism  (Slice of Life, Chill, Wholesome)\n";
            echo "  [4] Binge-Mode     (Epic Journey, Immersive, Non-stop)\n";
            $vChoice = prompt("Pilih [1-4]");
            $vMap = [
                '1' => 'High-Energy',
                '2' => 'Melancholy',
                '3' => 'Cozy-Escapism',
                '4' => 'Binge-Mode'
            ];
            $selectedVibe = $vMap[$vChoice] ?? 'Cozy-Escapism';
            echo "\nFilter Media untuk Vibe: \"{$selectedVibe}\"\n";
            $vItems = $library->filterByVibe($selectedVibe);
            renderMediaTable($vItems);
            break;

        case '7':
            runAutomatedSimulation($library, $user);
            break;

        case '0':
            echo "\nTerima kasih telah menggunakan FlipPlay Engine. Sampai jumpa!\n\n";
            exit(0);

        default:
            echo "  [!] Pilihan tidak valid. Silakan pilih 0-7.\n";
            break;
    }
}
