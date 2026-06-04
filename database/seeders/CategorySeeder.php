<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Http\Requests\CategoryRequest;
use App\Http\Controllers\Api\Admin\CategoryController;
use Illuminate\Http\UploadedFile;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create categories with localized names via the controller to reuse upload/slug logic
        // Parent categories first, then children referencing parents by 'parent' key
        $categories = [
            ['name' => ['en' => 'Flowers', 'my' => 'ပန်းများ'], 'logo' => 'assets/images/icons/flower.jpeg'],
            ['name' => ['en' => 'Vegetables', 'my' => 'ဟင်းသီးဟင်းရွက်များ'], 'logo' => 'assets/images/icons/vegetable.webp'],
            ['name' => ['en' => 'Trees', 'my' => 'သစ်ပင်များ'], 'logo' => 'assets/images/icons/trees.png'],

            // children (parent must exist above)
            ['name' => ['en' => 'Fruits', 'my' => 'အသီးအနှံများ'], 'parent' => 'Vegetables', 'logo' => 'assets/images/icons/fruit.png'],
            ['name' => ['en' => 'Leaves', 'my' => 'အရွက်များ'], 'parent' => 'Vegetables', 'logo' => 'assets/images/icons/leaf.webp'],
        ];
        
        foreach ($categories as $data) {
            $payload = ['name' => $data['name']];

            if (isset($data['parent'])) {
                $parent = Category::where('name->en', $data['parent'])->first();
                $payload['parent_id'] = $parent ? $parent->id : null;
            } else {
                $payload['parent_id'] = null;
            }

            $req = CategoryRequest::create('/', 'POST', $payload);
            
            // attach logo file if provided and exists in public path
            if (!empty($data['logo'])) {
                $logoPath = public_path($data['logo']);
                if (file_exists($logoPath)) {
                    $uploaded = new UploadedFile($logoPath, basename($logoPath), null, null, true);
                    $req->files->set('logo', $uploaded);
                }
            }
            
            $req->setContainer(app());
            $req->validateResolved();
            $controller = app(CategoryController::class);
            app()->call([$controller, 'store'], ['request' => $req]);
        }
    }
}
