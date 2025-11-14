<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
class PaymentProof extends Model {
    use HasFactory;
    protected $fillable = ['order_id', 'proof_image_path', 'status', 'admin_notes'];
    public function order() { return $this->belongsTo(Order::class); }
}