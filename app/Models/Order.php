<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
class Order extends Model {
    use HasFactory;
    protected $fillable = ['user_id', 'invoice_number', 'total_amount', 'unique_code', 'payment_method', 'status'];
    public function user() { return $this->belongsTo(User::class); } //
    public function items() { return $this->hasMany(OrderItem::class); }
    public function paymentProof() { return $this->hasOne(PaymentProof::class); }
}