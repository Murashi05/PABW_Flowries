<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Voucher extends Model
{
    use HasFactory;
    protected $fillable = ['code', 'discount', 'quota', 'valid_until'];
    protected $casts = ['valid_until' => 'date'];

    public function users()
    {
        return $this->belongsToMany(User::class, 'user_vouchers', 'voucher_id', 'user_id')
                    ->withPivot('claimed_at', 'used')
                    ->withTimestamps();
    }

    public function isActive()
    {
        return $this->valid_until >= now()->toDateString() && $this->quota > 0;
    }

    public function decreaseQuota()
    {
        if ($this->quota > 0) {
            $this->decrement('quota');
        }
    }
}
