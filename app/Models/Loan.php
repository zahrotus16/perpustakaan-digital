<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Carbon\Carbon;

class Loan extends Model
{
    protected $fillable = [
        'loan_code', 'user_id', 'book_id', 'loan_date',
        'due_date', 'return_date', 'status', 'notes', 'fine',
    ];

    protected $casts = [
        'loan_date' => 'date',
        'due_date' => 'date',
        'return_date' => 'date',
    ];

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($loan) {
            $loan->loan_code = 'LN-' . strtoupper(Str::random(8));
        });
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function book()
    {
        return $this->belongsTo(Book::class);
    }

    public function isOverdue(): bool
    {
        return in_array($this->status, ['borrowed', 'overdue']) && $this->due_date < Carbon::today();
    }

    public function getDaysOverdueAttribute(): int
    {
        if ($this->status === 'returned' && $this->return_date && $this->return_date > $this->due_date) {
            return $this->return_date->diffInDays($this->due_date);
        }

        if ($this->isOverdue()) {
            return Carbon::today()->diffInDays($this->due_date);
        }
        return 0;
    }

    public function calculateFine(): int
    {
        // Fine: Rp 1.000 per day overdue
        return $this->days_overdue * 1000;
    }
}
