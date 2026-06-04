<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Lifespan;
use App\Http\Requests\LifespanRequest;
use App\Http\Controllers\Api\Admin\LifespanController;

class LifespanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Localized durations (en/my) to satisfy LifespanRequest
        $lifespans = [
            ['duration' => ['en' => 'less than 6 months', 'my' => '၆ လထက်နည်း']],
            ['duration' => ['en' => 'between 6 months and 1 year', 'my' => '၆ လမှ ၁ နှစ်အတွင်း']],
            ['duration' => ['en' => 'between 1 year and 2 years', 'my' => '၁ နှစ်မှ ၂ နှစ်အတွင်း']],
            ['duration' => ['en' => '2 year and above', 'my' => '၂ နှစ်နှင့်အထက်']],
        ];

        foreach ($lifespans as $data) {
            $payload = [
                'duration' => $data['duration'],
                'description' => $data['description'] ?? null,
            ];

            $req = LifespanRequest::create('/', 'POST', $payload);
            $req->setContainer(app());
            $req->validateResolved();

            $controller = app(LifespanController::class);
            app()->call([$controller, 'store'], ['request' => $req]);
        }
    }
}
