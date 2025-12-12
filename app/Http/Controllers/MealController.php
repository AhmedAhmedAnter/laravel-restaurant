<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Storage;

use App\Models\Meal;
use App\Models\Category;
use Illuminate\Http\Request;

class MealController extends Controller
{
    
    public function index()
    {
        $meals = Meal::with('category')->latest()->get();
        return view('Meals.index', compact('meals'));
       
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::all();
        return view('Meals.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
'name' => 'required',
'description' => 'required',
'price' => 'required|numeric',
'category_id' => 'required|exists:categories,id',
'image' => 'image|mimes:jpg,png,jpeg|max:2048',
]);
$image = $request->file('image')?->store('meals', 'public');


Meal::create(array_merge($request->all(),["image"=>$image]));



return redirect()->route('meals.index');
    }

    public function show(Meal $meal)
    {
        
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $meal=Meal::findorfail($id);
        $categories=Category::all();
        return view("Meals.edit",compact("meal","categories"));
    }

   
    public function update(Request $request,$id )
    {
        $meal=Meal::findorfail($id);
         $request->validate([
            "name"=>"required",
            "description"=>"required",
            "price"=>"required | numeric",
            'category_id' => 'required|exists:categories,id',
             'image' => 'image|mimes:jpg,png,jpeg|max:2048'
         ]);
         if ($request->hasFile('image')) {
            if ($meal->image){
                Storage::disk('public')->delete($meal->image);
            }              
              $meal->image=$request->file('image')->store('meals', 'public');

         }
         $meal->update(array_merge($request->all(),[
            "image"=>$meal->image
         ]));
         return redirect()->route("meals.index");

    }

    
    public function destroy($id)
    {
        $meal=Meal::findorfail($id);
        $meal->delete();
        return redirect()->route("meals.index");


    }
}
