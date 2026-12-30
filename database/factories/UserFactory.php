<?php
namespace Database\Factories;
use App\Models\{User,Role};
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
class UserFactory extends Factory {
 protected $model=User::class;
 protected static ?string $password=null;
 public function definition(): array {return ['first_name'=>fake()->firstName(),'last_name'=>fake()->lastName(),'email'=>fake()->unique()->safeEmail(),'phone'=>fake()->unique()->numerify('+923#########'),'password'=>static::$password??=Hash::make('ChangeMe-Local-Only-123!'),'role_id'=>Role::where('name','customer')->value('id')??Role::factory(),'is_active'=>true];}
}
