<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    protected $fillable = [
        'name', 'category_id', 'color', 'description', 'special_features',
        'found_location', 'found_at', 'photo', 'storage_location_id',
        'reporter_id', 'ob_report_id', 'status', 'created_by',
    ];

    protected $casts = ['found_at' => 'datetime'];

    public function category()        { return $this->belongsTo(Category::class); }
    public function storageLocation() { return $this->belongsTo(StorageLocation::class); }
    public function reporter()        { return $this->belongsTo(Reporter::class); }
    public function pickup()          { return $this->hasOne(Pickup::class); }
    public function obReport()        { return $this->belongsTo(ObReport::class, 'ob_report_id'); }

    // Kode barang, contoh: TMN-0007
    public function getCodeAttribute(): string
    {
        return 'TMN-' . str_pad($this->id, 4, '0', STR_PAD_LEFT);
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'belum_diambil' => 'Belum Diambil',
            'sudah_diambil' => 'Sudah Diambil',
            default         => $this->status,
        };
    }

    public function getStatusClassAttribute(): string
    {
        return 'badge-' . $this->status;
    }
}