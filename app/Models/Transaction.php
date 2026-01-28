<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'book_id',
        'tanggal_pinjam',
        'tanggal_kembali',
        'batas_pengembalian',
        'status',
        'denda',
        'catatan',
    ];

    protected $casts = [
        'tanggal_pinjam' => 'date',
        'tanggal_kembali' => 'date',
        'batas_pengembalian' => 'date',
        'denda' => 'integer',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function book()
    {
        return $this->belongsTo(Book::class);
    }

    public function isOverdue()
    {
        return $this->status === 'dipinjam' && 
               $this->batas_pengembalian < now() && 
               is_null($this->tanggal_kembali);
    }

    public function calculateFine()
    {
        if ($this->isOverdue()) {
            $daysOverdue = now()->diffInDays($this->batas_pengembalian);
            return $daysOverdue * 1000; // 1000 per hari
        }
        return 0;
    }

    public function scopeByUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'dipinjam');
    }

    public function scopeOverdue($query)
    {
        return $query->where('status', 'dipinjam')
                    ->where('batas_pengembalian', '<', now());
    }
}
