<?php
namespace Database\Factories;
use App\Models\Coupon;
use Illuminate\Database\Eloquent\Factories\Factory;
class CouponFactory extends Factory {
 protected $model=Coupon::class;
 public function definition(): array {return ['code'=>strtoupper(fake()->unique()->bothify('SAVE####')),'description'=>'Sample promotion','type'=>'percentage','value'=>10,'minimum_order_amount'=>0,'per_user_limit'=>1,'is_active'=>true];}
}
