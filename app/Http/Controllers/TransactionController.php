<?php
namespace App\Http\Controllers;
use App\Models\{Member,MembershipTransaction};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
class TransactionController extends Controller {
 public function index(){return view('transactions.index',['transactions'=>MembershipTransaction::with(['member','payments'])->latest()->paginate(15)]);}
 public function create(){return view('transactions.form',['members'=>Member::with('level')->orderBy('last_name')->get()]);}
 public function store(Request $r){$data=$r->validate(['member_id'=>'required|exists:members,id','type'=>'required|in:Application,Renewal']);$member=Member::with('level')->findOrFail($data['member_id']);if(MembershipTransaction::where('member_id',$member->id)->whereIn('status',['Pending','Paid'])->exists())return back()->withErrors(['member_id'=>'Resolve the existing unpaid or unapproved transaction first.'])->withInput();MembershipTransaction::create(['reference_number'=>'TXN-'.strtoupper(Str::random(14)),'member_id'=>$member->id,'type'=>$data['type'],'amount_due'=>$member->level->fee,'status'=>$member->level->fee==0?'Paid':'Pending']);return redirect()->route('transactions.index')->with('success','Transaction created.');}
 public function show(MembershipTransaction $transaction){return view('transactions.show',['transaction'=>$transaction->load(['member.level','payments'])]);}
 public function approve(MembershipTransaction $transaction){DB::transaction(function()use($transaction){$t=MembershipTransaction::with('member.level')->lockForUpdate()->findOrFail($transaction->id);if(!in_array($t->status,['Paid']))throw ValidationException::withMessages(['status'=>'Only fully paid transactions can be approved.']);if($t->payments()->sum('amount')<$t->amount_due)throw ValidationException::withMessages(['status'=>'Payment amount is insufficient.']);$m=Member::lockForUpdate()->findOrFail($t->member_id);$start=$t->type==='Renewal' && $m->expires_at && $m->expires_at->isFuture()?$m->expires_at->copy()->addDay():today();$end=$start->copy()->addMonthsNoOverflow($m->level->validity_months)->subDay();$t->update(['status'=>'Approved','approved_at'=>now(),'starts_at'=>$start,'ends_at'=>$end]);$m->update(['status'=>'Active','expires_at'=>$end]);});return back()->with('success','Membership approved.');}
 public function cancel(MembershipTransaction $transaction){if($transaction->payments()->exists() || $transaction->status!=='Pending')return back()->withErrors(['status'=>'Only unpaid pending transactions can be cancelled.']);$transaction->update(['status'=>'Cancelled']);return back()->with('success','Transaction cancelled.');}
}
