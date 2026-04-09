<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Http\Controllers\Controller;
use App\Models\AboutUs;
use App\Models\Principle;
use App\Models\Achievement;
class AboutUsController extends Controller
{
    public function edit()
    {
        $about = AboutUs::with(['principles','achievements'])->first();

        if(!$about){
            $about = AboutUs::create([
                'title' => '',
                'description' => ''
            ]);
        }

        return view('admin.about_us.edit', compact('about'));
    }

  public function update(Request $request)
{
    $about = AboutUs::first();

    $request->validate([
        'title' => 'required|string|max:255',
        'description' => 'required|string',

        'video' => 'nullable|mimes:mp4,mov,avi|max:20480',

        'vision_title' => 'nullable|string|max:255',
        'vision_description' => 'nullable|string',
        'vision_image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',

        'mission_title' => 'nullable|string|max:255',
        'mission_description' => 'nullable|string',
        'mission_image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',

        'goal_title' => 'nullable|string|max:255',
        'goal_description' => 'nullable|string',
        'goal_image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
    ]);

    // VIDEO
    $videoPath = $about->video;
    if ($request->hasFile('video')) {
        $videoName = time().'_video.'.$request->video->extension();
        $request->video->move(public_path('uploads/about'), $videoName);
        $videoPath = $videoName;
    }

    // VISION IMAGE
    $visionImage = $about->vision_image;
    if ($request->hasFile('vision_image')) {
        $file = time().'_vision.'.$request->vision_image->extension();
        $request->vision_image->move(public_path('uploads/about'), $file);
        $visionImage = $file;
    }

    // MISSION IMAGE
    $missionImage = $about->mission_image;
    if ($request->hasFile('mission_image')) {
        $file = time().'_mission.'.$request->mission_image->extension();
        $request->mission_image->move(public_path('uploads/about'), $file);
        $missionImage = $file;
    }

    // GOAL IMAGE
    $goalImage = $about->goal_image;
    if ($request->hasFile('goal_image')) {
        $file = time().'_goal.'.$request->goal_image->extension();
        $request->goal_image->move(public_path('uploads/about'), $file);
        $goalImage = $file;
    }

    $about->update([
        'title' => $request->title,
        'description' => $request->description,
        'video' => $videoPath,

        'vision_title' => $request->vision_title,
        'vision_description' => $request->vision_description,
        'vision_image' => $visionImage,

        'mission_title' => $request->mission_title,
        'mission_description' => $request->mission_description,
        'mission_image' => $missionImage,

        'goal_title' => $request->goal_title,
        'goal_description' => $request->goal_description,
        'goal_image' => $goalImage,
    ]);

    return back()->with('success','About Us Updated Successfully');
}

    // Add Principle
   public function storePrinciple(Request $request)
{
    $request->validate([
        'name' => 'required|string|max:255',
        'description' => 'required|string|max:500',
    ]);

    $about = AboutUs::first();

    Principle::create([
        'about_us_id'=>$about->id,
        'name'=>$request->name,
        'description'=>$request->description
    ]);

    return back()->with('success','Principle Added Successfully');
}

    // Add Achievement
   public function storeAchievement(Request $request)
{
    $request->validate([
        'year' => 'required|integer|min:2000|max:' . date('Y'),
        'title' => 'required|string|max:255',
        'description' => 'required|string|max:500',
    ]);

    $about = AboutUs::first();

    Achievement::create([
        'about_us_id'=>$about->id,
        'year'=>$request->year,
        'title'=>$request->title,
        'description'=>$request->description
    ]);

    return back()->with('success','Achievement Added Successfully');
}
    public function deleteAchievement($id)
{
    Achievement::destroy($id);
    return back()->with('success','Achievement deleted successfully');
}

    public function deletePrinciple($id)
{
    Principle::destroy($id);
    return back()->with('success','Principle deleted successfully');
}

}
