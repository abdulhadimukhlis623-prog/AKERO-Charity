<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\AboutUs;
use App\Models\Blog;
use App\Models\Category;
use App\Models\DirectorMessage;
use App\Models\DonationSetting;
use App\Models\Donor;
use App\Models\Gallery;
use App\Models\HeroSlider;
use Carbon\Carbon;
use App\Models\LeadershipGroup;
use App\Models\Leader;
use App\Models\Policy;
use App\Models\Procurement;
use App\Models\Project;
use App\Models\Province;
use App\Models\Report;
use App\Models\SiteSetting;
use App\Models\WhoWeAre;
use Illuminate\Support\Facades\Auth;
class FrontendController extends Controller
{

    public function index()
{
    $categories = Category::where('status',1)->latest()->get();
    $reports = Report::with('user')->latest()->take(3)->get();
    $donors = Donor::where('status', 1)->latest()->get(); 
    $recentBlogs = Blog::latest('published_at')->take(3)->get();
    
    // Calculate total beneficiaries from both selection types
    $totalBeneficiaries = \App\Models\Project::selectRaw('
        SUM(
            CASE 
                WHEN beneficiary_selection_type = "number" THEN COALESCE(expected_beneficiary_count, 0)
                ELSE COALESCE(
                    (SELECT COUNT(DISTINCT beneficiary_id) FROM beneficiary_project 
                     WHERE beneficiary_project.project_id = projects.id), 0
                )
            END
        ) as total
    ')->value('total') ?? 0;
    
    // Load all galleries with category and project
    $galleries = Gallery::with(['category', 'project'])
                    ->where('status',1)
                    ->latest()
                    ->get();

    $whoWeAre = WhoWeAre::first();
    
    return view('frontend.index', compact('categories', 'reports', 'donors', 'recentBlogs', 'totalBeneficiaries', 'galleries', 'whoWeAre'));
}


     public function AboutUsPage()
    {
        $about = AboutUs::with(['achievements', 'principles'])
            ->where('status', 1)
            ->latest()
            ->firstOrFail();

        $currentYear = Carbon::now()->year;

        $achievements = $about->achievements()
            ->where('year', $currentYear)
            ->get();

            $totalBeneficiaries = \App\Models\Project::selectRaw('
    SUM(
        CASE 
            WHEN beneficiary_selection_type = "number" THEN COALESCE(expected_beneficiary_count, 0)
            ELSE COALESCE(
                (SELECT COUNT(DISTINCT beneficiary_id) 
                 FROM beneficiary_project 
                 WHERE beneficiary_project.project_id = projects.id), 0
            )
        END
    ) as total
')->value('total') ?? 0;


        return view('frontend.about.index', compact(
            'about',
            'achievements',
            'currentYear',
            'totalBeneficiaries'
        ));
    }


     public function LeaderShips()
    {
        $groups = LeadershipGroup::where('status',1)
            ->with(['leaders' => function($q){
                $q->where('status',1);
            }])
            ->get();

        return view('frontend.leadership.index', compact('groups'));
    }

    public function LeaderShipShow(Leader $leader)
    {
        $leader->load('group');

        return view('frontend.leadership.show', compact('leader'));
    }



  

      public function DirectorMessage()
    {
        // latest message with leader
        $message = DirectorMessage::with('leader')
                    ->latest()
                    ->first();

        return view('frontend.director-message.index', compact('message'));
    }




     public function Policyindex()
    {
        $policies = Policy::where(function ($q) {
            $q->where('status', 'Public');

            if (Auth::check()) {
                $q->orWhere('status', 'Protected');
            }
        })->latest()->get();

        $types = Policy::select('type')->distinct()->pluck('type');

        return view('frontend.policies.index', compact('policies', 'types'));
    }

    public function Policyfilter(Request $request)
    {
        $query = Policy::where(function ($q) {
            $q->where('status', 'Public');

            if (Auth::check()) {
                $q->orWhere('status', 'Protected');
            }
        });

        if ($request->search) {
            $query->where('title', 'like', "%{$request->search}%");
        }

        if ($request->type) {
            $query->where('type', $request->type);
        }

        return response()->json($query->latest()->get());
    }


    public function header()
{
    $categories = Category::where('status', 1)->get();
    return view('frontend.body.header', compact('categories'));
}




public function categoryProjects($slug)
    {
        $category = Category::where('slug',$slug)->firstOrFail();

        $projects = $category->projects()
            ->with('donor')
            ->latest()
            ->get();

        $totalProjects = Project::count();
        $categoryProjectsCount = $projects->count();
     $totalBeneficiaries = 0;
foreach ($projects as $project) {
    if ($project->beneficiary_selection_type == 'number') {
        $totalBeneficiaries += $project->expected_beneficiary_count ?? 0;
    } else {
        $totalBeneficiaries += $project->beneficiaryAssignments()
            ->distinct('beneficiary_id')
            ->count('beneficiary_id');
    }
}

        return view('frontend.projects.category', compact(
            'category',
            'projects',
            'totalProjects',
            'categoryProjectsCount',
            'totalBeneficiaries'
        ));
    }

    public function searchProjects(Request $request, $slug)
    {
        $category = Category::where('slug',$slug)->firstOrFail();

        $query = $category->projects()->with('donor');

        if($request->search){
            $query->where('title','like','%'.$request->search.'%');
        }

        if($request->status && $request->status != 'all'){
            $query->where('status',$request->status);
        }

        return response()->json(
            $query->latest()->get()
        );
    }

  

   public function projectDetails($slug)
{
    $project = Project::with(['donor', 'provinces', 'category', 'gallery'])
        ->withCount(['beneficiaries as unique_beneficiaries' => function($query) {
            $query->select(\DB::raw('COUNT(DISTINCT beneficiary_id)'));
        }])
        ->where('slug', $slug)
        ->firstOrFail();

    $relatedProjects = Project::where('category_id', $project->category_id)
        ->where('id', '!=', $project->id)
        ->with(['gallery'])
        ->withCount(['beneficiaries as unique_beneficiaries' => function($query) {
            $query->select(\DB::raw('COUNT(DISTINCT beneficiary_id)'));
        }])
        ->latest()
        ->get();

    return view('frontend.projects.details', compact('project', 'relatedProjects'));
}


     public function DonersIndex()
    {
        $donors = Donor::where('status',1)->latest()->get();

        $categories = Category::all();
        $provinces = Province::all();

        return view('frontend.donors.index',compact(
            'donors',
            'categories',
            'provinces'
        ));
    }


    public function PrcurmentsFrontEndIndex(Request $request)
{

    $query = Procurement::query();

    // search
    if($request->search){
        $query->where(function($q) use ($request){
            $q->where('title','like','%'.$request->search.'%')
              ->orWhere('reference','like','%'.$request->search.'%');
        });
    }

    // filter type
    if($request->type){
        $query->where('type',$request->type);
    }

    $procurements = $query->latest()->paginate(10);

    // statistics
    $stats = [
        'total' => Procurement::count(),
        'RFP' => Procurement::where('type','RFP')->count(),
        'RFQ' => Procurement::where('type','RFQ')->count(),
        'ITB' => Procurement::where('type','ITB')->count(),
        'EOI' => Procurement::where('type','EOI')->count(),
        'OTHER' => Procurement::where('type','OTHER')->count(),
    ];

    $types = Procurement::select('type')
        ->selectRaw('count(*) as total')
        ->groupBy('type')
        ->pluck('total','type');

    return view('frontend.procurements.index',compact(
        'procurements',
        'stats',
        'types'
    ));
}


public function ProcurementSearch(Request $request)
{

    $query = Procurement::query();

    if($request->search){
        $query->where(function($q) use ($request){
            $q->where('title','like','%'.$request->search.'%')
              ->orWhere('reference','like','%'.$request->search.'%');
        });
    }

    if($request->type){
        $query->where('type',$request->type);
    }

    $procurements = $query->latest()->get();

    return response()->json($procurements);
}
public function BlogFrontEndIndex()
{
    $blogs = Blog::with('user')
        
        ->latest('published_at') // ✅ correct recent logic
        ->get();

    // Latest blog
    $latestBlog = $blogs->first();

    // Second blog
    $secondBlog = $blogs->skip(1)->first();

    // Other blogs
    $otherBlogs = $blogs->skip(2);

    return view('frontend.blog.index', compact(
        'latestBlog',
        'secondBlog',
        'otherBlogs'
    ));
}


    public function BlogFrontendShow($slug)
    {

        $blog = Blog::with('user')
            ->where('slug',$slug)
            ->firstOrFail();

        return view('frontend.blog.show',compact('blog'));
    }



 public function ReportIndex()
{
    $reports = Report::with('user')
        ->where('status', 'published')
        ->orderBy('published_at', 'desc')  // Most recent published date first
        ->get();

    $featured = $reports->first();
    $others = $reports->slice(1);

    return view('frontend.reports.index', compact('featured', 'others'));
}



public function ReportShow($id)
{

$report = Report::with('user')->findOrFail($id);

$report->increment('views');

return view('frontend.reports.show',compact('report'));

}



public function ReportDownload($id)
{

$report = Report::findOrFail($id);

$report->increment('downloads');

return response()->download(public_path('storage/'.$report->document));

}


public function logout(Request $request)
{
    Auth::logout();

    $request->session()->invalidate();
    $request->session()->regenerateToken();

   return redirect()->route('login');
}



public function FrontEndGallery(Request $request)
    {
        // Advanced query: only active galleries, latest first
        // Eager load category + project for performance
        $galleries = Gallery::with(['category','project'])
                            ->where('status',1)
                            ->latest()
                            ->get(); // Pagination: 12 images per page

        return view('frontend.gallery.gallerypage', compact('galleries'));
    }

   
 public function Donationindex()
    {
        // Fetch donation settings
        $donationSettings = DonationSetting::first();
        
        // Fetch site settings
        $siteSettings = [];
        
        // If you have a SiteSetting model
        if (class_exists('\App\Models\SiteSetting')) {
            $siteSettingModel = \App\Models\SiteSetting::first();
            if ($siteSettingModel) {
                $siteSettings['email'] = $siteSettingModel->email;
                $siteSettings['phone'] = $siteSettingModel->phone;
                $siteSettings['address'] = $siteSettingModel->address;
            }
        }
        
        return view('frontend.donation', compact('donationSettings', 'siteSettings'));
    }
    
    


}
