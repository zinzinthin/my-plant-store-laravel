<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Type;
use App\Http\Requests\TypeRequest;
use App\Http\Controllers\Api\Admin\TypeController;

class TypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Define types with localized names (en/my) to satisfy TypeRequest
        $types = [
            [
                'name' => ['en' => 'Seasonal Plants', 'my' => 'ရာသီပေါင်းစပ် အပင်'],
                'description' => 'Plants that complete their lifecycle in one season',
            ],
            [
                'name' => ['en' => 'Flowers', 'my' => 'ပန်းများ'],
                'description' => '',
            ],
            [
                'name' => ['en' => 'Long Lived Plants', 'my' => 'ရှည်လျားသက်တမ်း အပင်'],
                'description' => 'Plants that live for many years',
            ],
        ];

        foreach ($types as $data) {
            $payload = [
                'name' => $data['name'],
                'description' => $data['description'] ?? null,
            ];

            // Create a FormRequest instance so controller logic/validation runs
            $req = TypeRequest::create('/', 'POST', $payload);
            $req->setContainer(app());
            $req->validateResolved();

            $controller = app(TypeController::class);
            app()->call([$controller, 'store'], ['request' => $req]);
        }
    }
}
