<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\BlogPost;
use App\Support\BlogPublisherLimits;
use Illuminate\Contracts\Cache\LockTimeoutException;
use Illuminate\Support\Facades\Cache;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class BlogController extends Controller
{
    private function storageUnavailable()
    {
        return response()->view('admin.blog.storage-unavailable', [], 503)
            ->header('Cache-Control', 'private, no-store');
    }

    public function index(Request $request)
    {
        if (!BlogPost::storageReady()) {
            return $this->storageUnavailable();
        }

        $q = BlogPost::query();
        $rawSearch = $request->query('q', '');
        $search = is_string($rawSearch) ? trim(mb_substr($rawSearch, 0, 180)) : '';
        $rawStatus = $request->query('status');
        $statusFilter = in_array($rawStatus, ['published', 'scheduled', 'draft', 'archived'], true) ? $rawStatus : '';
        $rawCategory = $request->query('category');
        $categoryFilter = is_string($rawCategory) ? trim(mb_substr($rawCategory, 0, 100)) : '';

        if ($search !== '') {
            $q->where(fn ($b) => $b->where('title', 'like', '%'.$search.'%')
                ->orWhere('slug', 'like', '%'.$search.'%')
                ->orWhere('focus_keyword', 'like', '%'.$search.'%'));
        }
        if ($statusFilter === 'scheduled') {
            $q->where('status', 'published')->where('published_at', '>', now());
        } elseif ($statusFilter === 'published') {
            $q->published();
        } elseif (in_array($statusFilter, ['draft', 'archived'], true)) {
            $q->where('status', $statusFilter);
        }
        if ($categoryFilter !== '') {
            $q->where('category_slug', $categoryFilter);
        }

        $posts = $q->latest('updated_at')->latest('id')->paginate(20)->appends(array_filter([
            'q' => $search, 'status' => $statusFilter, 'category' => $categoryFilter,
        ], fn ($value) => $value !== ''));
        $counts = [
            'Published' => BlogPost::published()->count(),
            'Scheduled' => BlogPost::where('status', 'published')->where('published_at', '>', now())->count(),
            'Drafts' => BlogPost::where('status', 'draft')->count(),
            'Archived' => BlogPost::where('status', 'archived')->count(),
        ];
        $categories = BlogPost::select('category_slug', 'category')->distinct()->orderBy('category')->get();
        $legacy = config('patrozen-seo.blogs', []);
        $legacy = array_diff_key($legacy, array_flip(BlogPost::whereIn('slug', array_keys($legacy))->pluck('slug')->all()));

        $publisherQuota = BlogPublisherLimits::quota(now('Asia/Kolkata')->toDateString());
        $publisherSettingsReady = BlogPublisherLimits::storageReady();

        return view('admin.blog.index', compact(
            'posts', 'counts', 'categories', 'legacy', 'search', 'statusFilter', 'categoryFilter', 'publisherQuota', 'publisherSettingsReady'
        ));
    }

    public function updatePublishingLimits(Request $request)
    {
        if (!BlogPost::storageReady() || !BlogPublisherLimits::storageReady()) {
            return back()->withErrors(['manual_limit' => 'Publishing settings storage is not ready. Apply the blog publisher settings migration.']);
        }

        $data = $request->validate([
            'manual_limit' => ['required', 'integer', 'min:0', 'max:'.BlogPublisherLimits::MAX_PER_KIND],
            'automatic_limit' => ['required', 'integer', 'min:0', 'max:'.BlogPublisherLimits::MAX_PER_KIND],
        ]);

        try {
            Cache::lock(BlogPublisherLimits::LOCK, 60)->block(5, function () use ($data) {
                BlogPublisherLimits::save((int) $data['manual_limit'], (int) $data['automatic_limit']);
            });
        } catch (LockTimeoutException) {
            return back()->withErrors(['manual_limit' => 'Publishing is busy. Try saving your settings again.']);
        }

        return redirect()->route('admin.blog.index')->with('success', 'MCP publishing limits saved.');
    }

    public function create()
    {
        if (!BlogPost::storageReady()) {
            return $this->storageUnavailable();
        }

        return view('admin.blog.form', ['post' => new BlogPost(['status' => 'draft', 'category' => 'Development'])]);
    }
    public function uploadImage(Request $request)
    {
        if (!BlogPost::storageReady()) {
            return response()->json(['message' => 'Blog storage is not ready.'], 503);
        }

        $request->validate(['image' => 'required|image|mimes:jpg,jpeg,png,webp|max:4096']);
        $path = $request->file('image')->store('blog/inline', 'public');
        if (!$path) {
            throw ValidationException::withMessages(['image' => 'Upload failed. Please try again.']);
        }

        return response()->json(['url' => asset('storage/'.$path)], 201);
    }

    public function edit(BlogPost $blog) { return view('admin.blog.form',['post'=>$blog]); }
    private function save(Request $request, BlogPost $post)
    {
        $data=$request->validate([
            'title'=>'required|string|max:180','slug'=>['nullable','string','max:180','regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/',Rule::unique('blog_posts','slug')->ignore($post->id)],
            'excerpt'=>'required|string|max:500','content'=>'required|string|max:100000','category'=>'required|string|max:100','tags'=>'nullable|string|max:600',
            'meta_title'=>'nullable|string|max:100','meta_description'=>'nullable|string|max:200','focus_keyword'=>'nullable|string|max:150',
            'status'=>['required',Rule::in(['draft','published','archived'])], 'published_at'=>'nullable|date_format:Y-m-d\TH:i',
            'noindex'=>'nullable|boolean','image'=>'nullable|image|mimes:jpg,jpeg,png,webp|max:4096','image_alt'=>'nullable|string|max:180',
        ]);
        $slug=$post->exists?$post->slug:($data['slug']??Str::slug($data['title']));
        if (!$post->exists && (blank($slug)||strlen($slug)>180||array_key_exists($slug,config('patrozen-seo.blogs',[]))||BlogPost::where('slug',$slug)->exists()||in_array($slug,['category','tag'],true))) throw ValidationException::withMessages(['slug'=>'Choose a unique URL slug. Existing resource slugs are reserved.']);
        $categorySlug=Str::slug($data['category']);
        if (blank($categorySlug)||strlen($categorySlug)>100) throw ValidationException::withMessages(['category'=>'Choose a category name that makes a valid URL.']);
        $tags=array_values(array_unique(array_filter(array_map(fn($tag)=>Str::slug(trim($tag)),explode(',',$data['tags']??'')))));
        if(count($tags)>20) throw ValidationException::withMessages(['tags'=>'Use no more than 20 relevant tags.']);
        $date=filled($data['published_at']??null)?Carbon::createFromFormat('Y-m-d\TH:i',$data['published_at'],'Asia/Kolkata')->utc():($post->published_at??null);
        if($data['status']==='published'&&!$date) $date=now();
        if(($request->hasFile('image')||$post->featured_image)&&blank($data['image_alt']??null)) throw ValidationException::withMessages(['image_alt'=>'Please describe the featured image for accessibility.']);
        unset($data['image'],$data['slug']);
        $data['slug']=$slug; $data['tags']=$tags; $data['category_slug']=$categorySlug; $data['published_at']=$date; $data['noindex']=$request->boolean('noindex');
        if($request->hasFile('image')) {
            $path=$request->file('image')->store('blog','public');
            if(!$path) throw ValidationException::withMessages(['image'=>'Upload failed. Please try again.']);
            $data['featured_image']='storage/'.$path;
        }
        $post->fill($data);
        if(!$post->exists) $post->author_id=$request->user()->id;
        $post->save();
        return redirect()->route('admin.blog.edit',$post)->with('success','Article saved.');
    }
    public function store(Request $request)
    {
        if (!BlogPost::storageReady()) {
            return $this->storageUnavailable();
        }

        return $this->save($request, new BlogPost());
    }
    public function update(Request $request,BlogPost $blog) { return $this->save($request,$blog); }
    public function archive(BlogPost $blog) {
        $blog->update(['status'=>'archived']);
        return back()->with('success','Article archived. Its URL is no longer public.');
    }
    public function preview(BlogPost $blog) {
        return response()->view('admin.blog.preview',['post'=>$blog])->header('Cache-Control','private, no-store')->header('X-Robots-Tag','noindex, nofollow');
    }
    public function import(Request $request,string $slug)
    {
        if (!BlogPost::storageReady()) {
            return $this->storageUnavailable();
        }

        $entry=config('patrozen-seo.blogs',[])[$slug]??null;
        abort_unless($entry,404);
        if($post=BlogPost::where('slug',$slug)->first()) return redirect()->route('admin.blog.edit',$post);
        $guidePath=resource_path('seo-guides/'.$slug.'.json');
        $guide=is_file($guidePath)?json_decode(file_get_contents($guidePath),true):null;
        $parts=['## Practical steps'."\n\n".implode("\n\n",explode('|',$entry[2]))];
        if(!empty($guide['flow'])) {
            $flow=['## How the work connects',(string)($guide['scenario']??'')];
            foreach($guide['flow'] as $step) {
                $flow[]='### '.$step['name']."\n\n".ucfirst($step['action']).".\n\nOutput: ".$step['output'].(!empty($step['check'])?"\n\nCheck: ".$step['check']:'');
            }
            $parts[]=implode("\n\n",$flow);
        }
        foreach(($guide['sections']??[]) as $section) {
            $parts[]='## '.$section['title']."\n\n".implode("\n\n",$section['paragraphs']);
        }
        $group=$guide['group']??'marketing';
        if(!in_array($group,['development','automation','commerce','marketing'],true)) $group='marketing';
        $post=BlogPost::create(['slug'=>$slug,'title'=>$entry[0],'excerpt'=>$entry[1],'content'=>$parts?implode("\n\n",$parts):str_replace('|',"\n\n",$entry[2]),'category'=>Str::headline($entry[3]),'category_slug'=>$entry[3],'tags'=>[],'featured_image'=>'images/seo/'.$group.'.webp','image_alt'=>'Patrozen '.$group.' editorial illustration','status'=>'published','published_at'=>now(),'author_id'=>$request->user()->id]);
        return redirect()->route('admin.blog.edit',$post)->with('success','Existing article imported; its public URL is preserved.');
    }
}
