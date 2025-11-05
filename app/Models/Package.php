<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Package extends Model
{
    use HasFactory;

    /**
     * (REVISI) Hapus 'exam_id' dari $fillable.
     * Kita tidak lagi menyimpannya di tabel 'packages'.
     */
    protected $fillable = [
        'package_category_id',
        // 'exam_id', // <-- DIHAPUS
        'title',
        'slug',
        'thumbnail',
        'short_description',
        'long_description',
        'original_price',
        'sale_price',
        'discount_percentage',
        'status',
        'validity_days',
    ];

    // Relasi ke Kategori Paket (Ini sudah benar)
    public function category()
    {
        return $this->belongsTo(PackageCategory::class, 'package_category_id');
    }

    /**
     * (REVISI UTAMA)
     * Ganti nama fungsi ke plural: exams()
     * Ganti relasi ke: belongsToMany()
     */
    public function exams()
    {
        // Asumsi nama tabel pivot Anda adalah 'exam_package'
        return $this->belongsToMany(Exam::class, 'exam_package');
    }

    // Relasi ke User (Ini sudah benar)
    public function users()
    {
        return $this->belongsToMany(User::class)->withPivot('expires_at')->withTimestamps();
    }
}