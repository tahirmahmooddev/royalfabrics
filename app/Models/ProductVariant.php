<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
class ProductVariant extends Model { protected $fillable=['product_id','sku','attributes','price','compare_at_price','stock','image','is_active']; protected $casts=['attributes'=>'array','price'=>'decimal:4','compare_at_price'=>'decimal:4','stock'=>'integer','is_active'=>'boolean']; public function product():BelongsTo{return $this->belongsTo(Product::class);} }
