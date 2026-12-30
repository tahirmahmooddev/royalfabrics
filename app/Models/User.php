<?php
namespace App\Models;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
class User extends Authenticatable {
    use HasApiTokens, Notifiable, SoftDeletes;
    protected $fillable = ['role_id','first_name','last_name','email','phone','password','image','address','city','state','postal_code','country','is_super_admin','is_active'];
    protected $hidden = ['password','remember_token'];
    protected $casts = ['email_verified_at'=>'datetime','password'=>'hashed','is_super_admin'=>'boolean','is_active'=>'boolean','reauthenticated_at'=>'datetime'];
    protected $appends = ['name'];
    public function getNameAttribute(): string { return trim($this->first_name.' '.$this->last_name); }
    public function role(): BelongsTo { return $this->belongsTo(Role::class); }
    public function addresses(): HasMany { return $this->hasMany(UserAddress::class); }
    public function hasPermission(string $permission): bool {
        if (!$this->is_active) return false;
        if ($this->is_super_admin) return true;
        return $this->role?->is_active && $this->role->permissions()->where('name',$permission)->exists();
    }
}
