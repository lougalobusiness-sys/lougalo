<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'publication_id',
        'amount',
        'duration_days',
        'method',
        'transaction_id',
        'proof_image',
        'status',
        'admin_note',
        'validated_at',
        'validated_by',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'duration_days' => 'integer',
        'validated_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function publication()
    {
        return $this->belongsTo(Publication::class);
    }

    public function validator()
    {
        return $this->belongsTo(User::class, 'validated_by');
    }

    public function scopePending($query)
    {
        return $query->where('status', 'en_attente');
    }

    public function scopeValidated($query)
    {
        return $query->where('status', 'validee');
    }

    public function scopeRejected($query)
    {
        return $query->where('status', 'rejetee');
    }
}
