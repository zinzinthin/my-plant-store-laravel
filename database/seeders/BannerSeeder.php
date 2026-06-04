<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Banner;
use App\Http\Requests\BannerRequest;
use App\Http\Controllers\Api\Admin\BannerController;
use Illuminate\Http\UploadedFile;
use App\Models\Discount;

class BannerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $banners = [
            [
                'cover' => 'assets/images/christmas_sale.png',
                'title' => ['en' => 'Christmas Sale', 'my' => 'ခရစ်စမတ် အရောင်း'],
                'description' => ['en' => 'Seasonal discounts on select items', 'my' => 'ရွေးချယ်ထားသောပစ္စည်းများတွင်ရာသီလျှော့စျေး'],
                'status' => 1,
                'discount_id' => 1,
            ],

            [
                'cover' => 'assets/images/newyearsale.png',
                'title' => ['en' => 'New Year Sale', 'my' => 'နှစ်သစ် အရောင်း'],
                'description' => ['en' => 'Start the year with great savings', 'my' => 'နှစ်ပတ်လည် စျေးလျော့ပေးခြင်း'],
                'status' => 1,
                'discount_id' => 2,
            ],

            [
                'cover' => 'assets/images/smallplant.jpeg',
                'title' => ['en' => 'Example Banner', 'my' => 'ပုံစံဘန်နာ'],
                'description' => ['en' => 'Hello, testing 1, 2, 3...', 'my' => 'မင်္ဂလာပါ စမ်းသပ်ခြင်း ၁, ၂, ၃...'],
                'status' => 1,
                'discount_id' => null,
            ],
        ];

        foreach ($banners as $data) {
            $discountId = null;
            if (!empty($data['discount_id']) && Discount::where('id', $data['discount_id'])->exists()) {
                $discountId = $data['discount_id'];
            }

            $payload = [
                'title' => $data['title'],
                'description' => $data['description'] ?? null,
                'status' => $data['status'] ?? 1,
                'discount_id' => $discountId,
            ];

            $req = BannerRequest::create('/', 'POST', $payload);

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

            $controller = app(BannerController::class);
            app()->call([$controller, 'store'], ['request' => $req]);
        }
    }
}
