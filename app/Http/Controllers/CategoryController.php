<?php
namespace App\Http\Controllers;
use App\Models\MembershipCategory;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
class CategoryController extends Controller {
 
public function index()
{
    $categories = MembershipCategory::orderBy('name')->get();

    return view('categories.index', compact('categories'));
}

 public function create(){return view('categories.form',['item'=>new MembershipCategory]);}
 public function edit(MembershipCategory $category){return view('categories.form',['item'=>$category]);}
 private function rules(?MembershipCategory $item=null):array{return ['name'=>['required','string','max:100',Rule::unique('membership_categories','name')->ignore($item?->id)],'description'=>'nullable|string|max:2000'];}
 public function store(Request $r){MembershipCategory::create($r->validate($this->rules()));return redirect()->route('categories.index')->with('success','Created successfully.');}
 public function update(Request $r,MembershipCategory $category){$category->update($r->validate($this->rules($category)));return redirect()->route('categories.index')->with('success','Updated successfully.');}
 public function destroy(MembershipCategory $category){if($category->members()->exists())return back()->withErrors(['delete'=>'Cannot delete while assigned to members.']);$category->delete();return back()->with('success','Deleted.');}
}
