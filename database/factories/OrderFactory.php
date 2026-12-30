<?php
namespace Database\Factories;
use App\Models\{Order,User};
use Illuminate\Database\Eloquent\Factories\Factory;
class OrderFactory extends Factory {
 protected $model=Order::class;
 public function definition(): array {return ['order_number'=>'ORD-'.strtoupper(fake()->unique()->bothify('########')),'user_id'=>User::factory(),'status'=>'pending','fulfillment_status'=>'unfulfilled','payment_status'=>'pending','customer_snapshot'=>['name'=>fake()->name(),'email'=>fake()->safeEmail(),'phone'=>fake()->phoneNumber()],'billing_address'=>['address1'=>fake()->streetAddress(),'city'=>fake()->city(),'country'=>'Pakistan'],'shipping_address'=>['address1'=>fake()->streetAddress(),'city'=>fake()->city(),'country'=>'Pakistan'],'pricing_snapshot'=>['itemsSubtotal'=>1000,'grandTotal'=>1000],'currency'=>'PKR','grand_total'=>1000];}
}
