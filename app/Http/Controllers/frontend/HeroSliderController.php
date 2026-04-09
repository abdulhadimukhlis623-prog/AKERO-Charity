<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\HeroSlider;
class HeroSliderController extends Controller
{
      public function index()
    {
        $sliders = HeroSlider::latest()->get();
        return view('admin.hero.index', compact('sliders'));
    }


    public function create()
    {
        return view('admin.hero.create');
    }


    public function store(Request $request)
    {

        $request->validate([
            'title'=>'required',
            'image'=>'required|image'
        ]);

        $imagePath = null;

        if($request->hasFile('image')){
            $imagePath = $request->file('image')->store('hero','public');
        }

        HeroSlider::create([
            'title'=>$request->title,
            'subtitle'=>$request->subtitle,
            'description'=>$request->description,
            'button_text'=>$request->button_text,
            'button_link'=>$request->button_link,
            'image'=>$imagePath,
            'status'=>$request->status ?? 1,
        ]);

        return redirect()->route('hero.index')->with('success','Hero Slider Created Successfully');
    }



    public function edit($id)
    {
        $slider = HeroSlider::findOrFail($id);
        return view('admin.hero.edit',compact('slider'));
    }



    public function update(Request $request,$id)
    {

        $slider = HeroSlider::findOrFail($id);

        $imagePath = $slider->image;

        if($request->hasFile('image')){
            $imagePath = $request->file('image')->store('hero','public');
        }

        $slider->update([
            'title'=>$request->title,
            'subtitle'=>$request->subtitle,
            'description'=>$request->description,
            'button_text'=>$request->button_text,
            'button_link'=>$request->button_link,
            'image'=>$imagePath,
            'status'=>$request->status ?? 1,
        ]);

        return redirect()->route('hero.index')->with('success','Hero Updated Successfully');
    }



    public function destroy($id)
    {
        HeroSlider::findOrFail($id)->delete();

        return redirect()->back()->with('success','Slider Deleted');
    }

}
