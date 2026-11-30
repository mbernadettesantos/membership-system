<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class MembershipTransaction extends Model { protected $table='membership_transactions'; protected $fillable=['reference_number','member_id','type','amount_due','status','approved_at','starts_at','ends_at']; protected function casts():array{return ['approved_at'=>'datetime','starts_at'=>'date','ends_at'=>'date'];} public function member(){return $this->belongsTo(Member::class);} public function payments(){return $this->hasMany(Payment::class);} public function getAmountPaidAttribute(){return $this->payments()->sum('amount');} }
