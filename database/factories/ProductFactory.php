<?php
namespace Database\Factories;
use App\Models\{Product,User,Brand,Category};
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;
class ProductFactory extends Factory {
 protected $model=Product::class;
 public function definition(): array {
  $name=fake()->words(3,true);
  return ['user_id'=>User::factory(),'brand_id'=>Brand::factory(),'category_id'=>Category::factory(),'name'=>ucwords($name),'slug'=>Str::slug($name).'-'.fake()->unique()->numberBetween(100,99999),'sku'=>strtoupper(fake()->unique()->bothify('SKU-####??')),'description'=>fake()->paragraph(),'price'=>fake()->randomFloat(2,500,25000),'count_in_stock'=>fake()->numberBetween(0,100),'status'=>'published','is_featured'=>fake()->boolean(20)];
 }
}
