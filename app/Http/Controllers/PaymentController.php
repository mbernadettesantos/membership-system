<?php
namespace App\Http\Controllers;
use App\Models\{MembershipTransaction,Payment};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
class PaymentController extends Controller {
 public function index(){return view('payments.index',['payments'=>Payment::with('transaction.member')->latest()->paginate(15)]);}
 public function create(MembershipTransaction $transaction){return view('payments.form',['transaction'=>$transaction->load('member')]);}
 public function store(Request $r,MembershipTransaction $transaction){$data=$r->validate(['amount'=>'required|numeric|gt:0','method'=>'required|in:Cash,GCash,Bank Transfer,Card','payment_date'=>'required|date|before_or_equal:today','notes'=>'nullable|string|max:1000']);DB::transaction(function()use($transaction,$data){$t=MembershipTransaction::lockForUpdate()->findOrFail($transaction->id);if(!in_array($t->status,['Pending','Paid']))throw ValidationException::withMessages(['amount'=>'Cannot pay this transaction.']);$remaining=round((float)$t->amount_due-(float)$t->payments()->sum('amount'),2);if(round((float)$data['amount'],2)>$remaining || $remaining<=0)throw ValidationException::withMessages(['amount'=>'Amount exceeds the remaining balance.']);$t->payments()->create($data+['receipt_number'=>'RCT-'.strtoupper(Str::random(14))]);if(round((float)$t->payments()->sum('amount'),2)>=round((float)$t->amount_due,2))$t->update(['status'=>'Paid']);});return redirect()->route('transactions.show',$transaction)->with('success','Payment recorded.');}
 public function receipt(Payment $payment){return view('payments.receipt',['payment'=>$payment->load('transaction.member')]);}
}
