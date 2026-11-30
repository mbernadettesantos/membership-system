<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\{User,MembershipCategory,MembershipLevel};
class DatabaseSeeder extends Seeder {public function run():void {
 User::updateOrCreate(['email'=>'admin@example.com'],['name'=>'Administrator','password'=>'ChangeMe123!']);
 foreach(['Student','Regular','Senior Citizen','Corporate'] as $name)MembershipCategory::firstOrCreate(['name'=>$name]);
 foreach([['Basic',500,12,'Basic access'],['Silver',1000,12,'Priority support'],['Gold',2000,12,'Special benefits'],['Platinum',3500,12,'All premium benefits']] as [$name,$fee,$months,$benefits])MembershipLevel::firstOrCreate(['name'=>$name],['fee'=>$fee,'validity_months'=>$months,'benefits'=>$benefits]);
 }}
