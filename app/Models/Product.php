<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
class Product extends Model {
 use SoftDeletes;
 protected $fillable=['user_id','brand_id','category_id','name','slug','sku','description','image','price','old_price','cost_price','cost_currency','count_in_stock','has_variants','options','is_featured','status','seo','rating','num_reviews','ratings'];
 protected $hidden=['cost_price','cost_currency'];
 protected $casts=['price'=>'decimal:4','old_price'=>'decimal:4','cost_price'=>'decimal:4','count_in_stock'=>'integer','has_variants'=>'boolean','options'=>'array','is_featured'=>'boolean','seo'=>'array','rating'=>'decimal:2','ratings'=>'array'];
 public function creator():BelongsTo{return $this->belongsTo(User::class,'user_id');} public function category():BelongsTo{return $this->belongsTo(Category::class);} public function brand():BelongsTo{return $this->belongsTo(Brand::class);} public function images():HasMany{return $this->hasMany(ProductImage::class)->orderBy('sort_order');} public function variants():HasMany{return $this->hasMany(ProductVariant::class);} public function specifications():HasMany{return $this->hasMany(ProductSpecification::class);} public function reviews():HasMany{return $this->hasMany(Review::class);}
}
