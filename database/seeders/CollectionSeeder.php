<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Collection;
use App\Http\Requests\CollectionRequest;
use App\Http\Controllers\Api\Admin\CollectionController;
use Illuminate\Http\UploadedFile;

class CollectionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Localized names to satisfy CollectionRequest
        $collections = [
            [
                'cover' => 'assets/images/plant-health.jpg',
                'name' => ['en' => 'Healths', 'my' => 'ကျန်းမာရေး'],
                'label_id' => '1'
            ],
            [
                'cover' => 'assets/images/banner.webp',
                'name' => ['en' => 'Outdoor', 'my' => 'ပြင်ပ'],
                'label_id' => '2'
            ],
            [
                'cover' => 'assets/images/plant-indoor.webp',
                'name' => ['en' => 'Indoor', 'my' => 'အိမ်တွင်း'],
                'label_id' => '3'
            ],
        ];

        foreach ($collections as $data) {
            $payload = array_filter([
                'name' => $data['name'],
                'label_id' => $data['label_id'] ?? null,
                'description' => $data['description'] ?? null,
                'status' => $data['status'] ?? null,
                'show_at_plant' => $data['show_at_plant'] ?? null,
                'show_at_blog' => $data['show_at_blog'] ?? null,
            ], fn ($value) => $value !== null);

            $req = CollectionRequest::create('/', 'POST', $payload);

            if (!empty($data['cover'])) {
                $coverPath = public_path($data['cover']);
                if (file_exists($coverPath)) {
                    $uploaded = new UploadedFile($coverPath, basename($coverPath), null, null, true);
                    $req->files->set('cover', $uploaded);
                }
            }

            $req->setContainer(app());
            $req->setRedirector(app(\Illuminate\Routing\Redirector::class));
            $req->validateResolved();

            $controller = app(CollectionController::class);
            app()->call([$controller, 'store'], ['request' => $req]);
        }
    }
}
