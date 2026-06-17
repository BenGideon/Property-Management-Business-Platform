<?php

namespace App\Models;

use App\Enums\PaymentStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use HasFactory;

    protected $fillable = ['resident_id', 'lease_id', 'amount_due', 'amount_paid', 'due_date', 'paid_at', 'status', 'memo'];

    protected function casts(): array
    {
        return [
            'amount_due' => 'integer',
            'amount_paid' => 'integer',
            'due_date' => 'date',
            'paid_at' => 'datetime',
            'status' => PaymentStatus::class,
        ];
    }

    public function resident()
    {
        return $this->belongsTo(Resident::class);
    }

    public function lease()
    {
        return $this->belongsTo(Lease::class);
    }
}
