<?php
namespace App\Http\Controllers;
use App\Models\MembershipLevel;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
class LevelController extends Controller {
 
public function index()
{
    $levels = \App\Models\MembershipLevel::orderBy('name')->get();

    return view('levels.index', compact('levels'));
}

 public function create(){return view('levels.form',['item'=>new MembershipLevel]);}
 public function edit(MembershipLevel $level){return view('levels.form',['item'=>$level]);}
 private function rules(?MembershipLevel $item=null):array{return ['name'=>['required','string','max:100',Rule::unique('membership_levels','name')->ignore($item?->id)],'fee'=>'required|numeric|min:0|max:99999999','validity_months'=>'required|integer|min:1|max:600','benefits'=>'nullable|string|max:2000'];}
 public function store(Request $r){MembershipLevel::create($r->validate($this->rules()));return redirect()->route('levels.index')->with('success','Created successfully.');}
 public function update(Request $r,MembershipLevel $level){$level->update($r->validate($this->rules($level)));return redirect()->route('levels.index')->with('success','Updated successfully.');}
 public function destroy(MembershipLevel $level){if($level->members()->exists())return back()->withErrors(['delete'=>'Cannot delete while assigned to members.']);$level->delete();return back()->with('success','Deleted.');}
}
