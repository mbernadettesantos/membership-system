<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class MembershipLevel extends Model { protected $table='membership_levels'; protected $fillable=['name','fee','validity_months','benefits']; public function members(){return $this->hasMany(Member::class);} }
