<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Normalize seeded image names so they match the case-sensitive filesystem.
     */
    public function up(): void
    {
        foreach ($this->filenames() as $oldName => $newName) {
            DB::table('menus')
                ->where('gambar', $oldName)
                ->update(['gambar' => $newName]);
        }
    }

    public function down(): void
    {
        foreach ($this->filenames() as $oldName => $newName) {
            DB::table('menus')
                ->where('gambar', $newName)
                ->update(['gambar' => $oldName]);
        }
    }

    /**
     * @return array<string, string>
     */
    private function filenames(): array
    {
        return [
            'creamy chicken pasta.jpeg' => 'creamy-chicken-pasta.jpeg',
            'beef steak.jpeg' => 'beef-steak.jpeg',
            'chicken katsu rice.jpeg' => 'chicken-katsu-rice.jpeg',
            'salmon teriyaki.jpeg' => 'salmon-teriyaki.jpeg',
            'french fries.jpeg' => 'french-fries.jpeg',
            'bbqchicken wings.jpeg' => 'bbq-chicken-wings.jpeg',
            'chocolate lava cake.jpeg' => 'chocolate-lava-cake.jpeg',
            'strawberry cheesecake.jpeg' => 'strawberry-cheesecake.jpeg',
            'matcha latte.jpeg' => 'matcha-latte.jpeg',
            'strawberry milk.jpeg' => 'strawberry-milk.jpeg',
            'caramel latte.jpeg' => 'caramel-latte.jpeg',
            'fresh orange juice.jpeg' => 'fresh-orange-juice.jpeg',
            'nasi goreng spesial.jpeg' => 'nasi-goreng-spesial.jpg',
        ];
    }
};
