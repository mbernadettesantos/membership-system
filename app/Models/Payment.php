<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Payment extends Model { protected $table='payments'; protected $fillable=['membership_transaction_id','amount','method','payment_date','notes','receipt_number']; protected function casts():array{return ['payment_date'=>'date'];} public function transaction(){return $this->belongsTo(MembershipTransaction::class,'membership_transaction_id');} }
