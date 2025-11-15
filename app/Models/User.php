<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'no_hp',    // (BARU)
        'alamat',   // (BARU)
       // 'role',     // (dihapus saja karena untuk keamanan
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function testResults()
    {
        return $this->hasMany(TestResult::class);
    }
    /**
     * (BARU) Paket-paket yang dimiliki (sudah dibeli) oleh user.
     */
    public function packages()
    {
        // Tambahkan withPivot('expires_at')
        return $this->belongsToMany(Package::class)
                ->withPivot('expires_at')
                ->withTimestamps(); // (Sangat direkomendasikan)
    }

    /**
     * (BARU) Item keranjang milik user.
     */
    public function carts()
    {
        return $this->hasMany(Cart::class);
    }

    /**
     * (BARU) Semua order/pesanan milik user.
     */
    public function orders() 
    {
        return $this->hasMany(Order::class);
    }
    /**
     * (BARU) Sesi ujian serentak yang boleh diikuti oleh user ini.
     */
    public function allowedScheduledExams() 
        {
        return $this->belongsToMany(ScheduledExam::class);
        }
    /**
     * (BARU) Grup yang diikuti oleh user ini.
     */
    public function groups() {
        return $this->belongsToMany(Group::class);
    }
    public function users()
    {
        return $this->belongsToMany(User::class)
                    ->withPivot('expires_at')
                    ->withTimestamps();
    }

    
}


