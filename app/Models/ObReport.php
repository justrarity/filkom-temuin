<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ObReport extends Model
{
    protected $fillable = [
        'user_id', 'item_name', 'category_id', 'color', 'description',
        'location', 'found_at', 'photo', 'status', 'is_read',
    ];

    protected $casts = [
        'found_at' => 'datetime',
        'is_read'  => 'boolean',
    ];

    public function user()     { return $this->belongsTo(User::class); }
    public function category() { return $this->belongsTo(Category::class); }
    public function item()     { return $this->hasOne(Item::class, 'ob_report_id'); }

    // Kode laporan, contoh: LPR-0003
    public function getCodeAttribute(): string
    {
        return 'LPR-' . str_pad($this->id, 4, '0', STR_PAD_LEFT);
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'baru'    => 'Menunggu Security',
            'dicatat' => 'Sudah Dicatat',
            default   => $this->status,
        };
    }

    public function getStatusClassAttribute(): string
    {
        return 'badge-report-' . $this->status;
    }
}