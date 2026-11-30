<?php
namespace App\Http\Controllers;
use App\Models\{Member,MembershipTransaction,Payment};
class DashboardController extends Controller {public function index(){return view('dashboard',['totalMembers'=>Member::count(),'activeMembers'=>Member::where('status','Active')->whereDate('expires_at','>=',today())->count(),'pending'=>MembershipTransaction::where('status','Pending')->count(),'collected'=>Payment::sum('amount'),'recent'=>MembershipTransaction::with('member')->latest()->take(8)->get()]);}}
