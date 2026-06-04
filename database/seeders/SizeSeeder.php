<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Size;
use App\Http\Requests\SizeRequest;
use App\Http\Controllers\Api\Admin\SizeController;

class SizeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Localized size labels (en/my) to satisfy SizeRequest
        $sizes = [
            ['size' => ['en' => 'Small', 'my' => 'သေးငယ်']],
            ['size' => ['en' => 'Medium', 'my' => 'အလယ်']],
            ['size' => ['en' => 'Large', 'my' => 'ကြီး']],
            ['size' => ['en' => 'Seeds', 'my' => 'စေ့များ']],
        ];

        foreach ($sizes as $data) {
            $payload = [
                'size' => $data['size'],
                'description' => $data['description'] ?? null,
            ];

            $req = SizeRequest::create('/', 'POST', $payload);
            $req->setContainer(app());
            $req->validateResolved();

            $controller = app(SizeController::class);
            app()->call([$controller, 'store'], ['request' => $req]);
        }
    }
}
