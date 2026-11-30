<?php
namespace App\Http\Controllers;
use App\Models\{Member,MembershipCategory,MembershipLevel};
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
class MemberController extends Controller {
 public function index(Request $r){$q=Member::with(['category','level'])->latest();if($r->filled('search')){$s=$r->search;$q->where(fn($x)=>$x->where('first_name','like',"%$s%")->orWhere('last_name','like',"%$s%")->orWhere('membership_number','like',"%$s%"));}if($r->filled('category'))$q->where('membership_category_id',$r->category);if($r->filled('level'))$q->where('membership_level_id',$r->level);return view('members.index',['members'=>$q->paginate(12)->withQueryString(),'categories'=>MembershipCategory::all(),'levels'=>MembershipLevel::all()]);}
 public function create(){return view('members.form',['member'=>new Member,'categories'=>MembershipCategory::all(),'levels'=>MembershipLevel::all()]);}
 private function rules(?Member $m=null):array{return ['first_name'=>'required|string|max:100','last_name'=>'required|string|max:100','email'=>['required','email','max:255',Rule::unique('members','email')->ignore($m?->id)],'phone'=>'nullable|string|max:30','address'=>'nullable|string|max:1000','membership_category_id'=>'required|exists:membership_categories,id','membership_level_id'=>'required|exists:membership_levels,id'];}
 public function store(Request $r){$data=$r->validate($this->rules());$data['membership_number']='MEM-'.strtoupper(Str::random(12));Member::create($data);return redirect()->route('members.index')->with('success','Member registered. Create an application transaction to activate membership.');}
 public function show(Member $member){return view('members.show',['member'=>$member->load(['category','level','transactions.payments'])]);}
 public function edit(Member $member){return view('members.form',['member'=>$member,'categories'=>MembershipCategory::all(),'levels'=>MembershipLevel::all()]);}
 public function update(Request $r,Member $member){$member->update($r->validate($this->rules($member)));return redirect()->route('members.show',$member)->with('success','Member updated.');}
 public function destroy(Member $member){$member->update(['status'=>'Inactive']);return redirect()->route('members.index')->with('success','Member deactivated; history preserved.');}
}
