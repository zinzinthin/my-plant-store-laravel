<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Discount;
use Carbon\Carbon;
use App\Http\Requests\DiscountRequest;
use App\Http\Controllers\Api\Admin\DiscountController;

class DiscountSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $discounts = [
            [
                'percentage' => 50,
                'start_date' => Carbon::createFromFormat('Y-m-d H:i:s','2024-12-24 00:00:00'),
                'end_date' => Carbon::createFromFormat('Y-m-d H:i:s','2024-12-31 17:59:59'),
                'status' => 1
            ],
            [
                'description' => 'new year sale',
                'percentage' => 30,
                'start_date' => Carbon::createFromFormat('Y-m-d H:i:s','2024-12-28 00:00:00'),
                'end_date' => Carbon::createFromFormat('Y-m-d H:i:s','2025-01-02 17:59:59'),
                'status' => 1
            ],
            [
                'description' => 'special sale',
                'percentage' => 30,
                'start_date' => Carbon::createFromFormat('Y-m-d H:i:s','2025-01-01 00:00:00'),
                'end_date' => Carbon::createFromFormat('Y-m-d H:i:s','2025-01-05 17:59:59'),
                'status' => 1
            ],
        ];

        foreach ($discounts as $data) {
            // FormRequest expects string dates, so format Carbon instances
            $payload = [
                'percentage' => $data['percentage'],
                'description' => $data['description'] ?? null,
                'start_date' => ($data['start_date'] instanceof Carbon) ? $data['start_date']->format('Y-m-d H:i:s') : $data['start_date'],
                'end_date' => ($data['end_date'] instanceof Carbon) ? $data['end_date']->format('Y-m-d H:i:s') : $data['end_date'],
                'status' => $data['status'] ?? null,
            ];

            $req = DiscountRequest::create('/', 'POST', $payload);
            $req->setContainer(app());
            $req->setRedirector(app(\Illuminate\Routing\Redirector::class));
            $req->validateResolved();

            $controller = app(DiscountController::class);
            app()->call([$controller, 'store'], ['request' => $req]);
        }
    }
}
