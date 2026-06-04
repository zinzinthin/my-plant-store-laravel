<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Tag;
use App\Http\Requests\TagRequest;
use App\Http\Controllers\Api\Admin\TagController;

class TagSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $tags = [
            ['name' => ['en' => 'vines', 'my' => 'ချည်ပင်'], 'description' => 'climbing or trailing plants with long, flexible stems'],
            ['name' => ['en' => 'herbs', 'my' => 'Herbs'], 'description' => 'non-woody plants with soft, green stems'],
            ['name' => ['en' => 'shrubs', 'my' => 'ပင်လယ်ပင်များ'], 'description' => 'woody plants with multiple stems, generally shorter than trees'],
            ['name' => ['en' => 'sour', 'my' => 'ချိုမုန့်']],
            ['name' => ['en' => 'forest trees', 'my' => 'သစ်တော သစ်ပင်']],
            ['name' => ['en' => 'fruits', 'my' => 'အသီးများ']],
            ['name' => ['en' => 'leaves', 'my' => ' အရွက်များ']],
            ['name' => ['en' => 'beans', 'my' => 'ပဲ'],],
            ['name' => ['en' => 'flowers', 'my' => 'ပန်းများ']],
            ['name' => ['en' => 'bitter', 'my' => 'စပ်']],
            ['name' => ['en' => 'seeds', 'my' => 'စေ့များ']],
            ['name' => ['en' => 'white', 'my' => 'ဖြူ']],
        ];

        foreach ($tags as $data) {
            $en = $data['name']['en'] ?? null;
            if ($en && Tag::where('name->en', $en)->exists()) {
                continue; // skip existing
            }

            $payload = [
                'name' => $data['name'],
                'description' => $data['description'] ?? null,
                'status' => $data['status'] ?? 1,
            ];

            $req = TagRequest::create('/', 'POST', $payload);
            $req->setContainer(app());
            $req->setRedirector(app(\Illuminate\Routing\Redirector::class));
            $req->validateResolved();

            $controller = app(TagController::class);
            app()->call([$controller, 'store'], ['request' => $req]);
        }
    }
}
