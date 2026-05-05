<?php
include 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

\App\Models\Coupon::updateOrCreate(['code' => 'SALE20'], ['type' => 'percentage', 'value' => 20]);
\App\Models\Coupon::updateOrCreate(['code' => 'SAVE50'], ['type' => 'fixed', 'value' => 50000]);

echo "Sample coupons created successfully.";
