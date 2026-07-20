<?php
namespace App\Http\Controllers;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
class CategoryController extends Controller
{
    public function index()
    {
        if (Auth::user()->roles == 'admin') {
            $categories = Category::orderBy('created_at', 'desc')->paginate(10);
            $admin = Auth::user();

            return view('admin.category.list', compact('categories') , ['admin' => $admin]);
        } else {
            return redirect('/');
        }
    }
    public function create()
    {
        if (Auth::user()->roles == 'admin') {
            $admin = Auth::user();
        return view('admin.category.index' , ['admin' => $admin]);
    } else {
        return redirect('/');
    }
}
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'description' => 'required|string',
        ]);
        $popular = $request->input('popular', 0);
        $status = $request->input('status', 1);
        $name = $request->input('name');
        if ($request->hasFile('image')) {
            $image = Storage::disk('website')->put('categories', $request->file('image'));
        }
        $slug = Str::slug($name);
        $requestData['popular'] = $popular;
        $requestData['status'] = $status;
        $category = Category::create([
            'name' => $name,
            'image' => $image,
            'slug' => $slug,
            'description' => $request->input('description'),
            'popular' => $popular,
            'status' => $status,
        ]);
        return redirect()->route('categories.index', compact('category'))->with(["title" => "Category", "type" => "success", "message" => "Category has been created"]);
    }
    public function show($id)
    {
        if (Auth::user()->roles == 'admin') {
        $category = Category::findOrFail($id);
        $admin = Auth::user();
        return view('admin.category.show', compact('category', 'admin'));
    
    }

    else {
       return redirect('/');
   }}
    public function edit($id)
    {
        if (Auth::user()->roles == 'admin') {
        $category = Category::findOrFail($id);
        $admin = Auth::user();
        return view('admin.category.edit', compact('category', 'admin'));
    }
    else {
       return redirect('/');
   }
    }
    public function update(Request $request, $id)
    {
        if (Auth::user()->roles == 'admin') {
        $request->validate([
            'name' => 'required',
            'description' => 'required',
        ]);
        $popular = $request->input('popular', 0);
        $status = $request->input('status', 1);

        extract($request->all());
        $category = Category::findOrFail($id);
        $previousImage = $category->image;
            if ($request->hasFile('image')) {
                $image = Storage::disk('website')->put('categories', $request->file('image'));
                    if ($previousImage && Storage::disk('website')->exists($previousImage)) {
                    Storage::disk('website')->delete($previousImage);
                }
            } else {
                $image = $previousImage;
            }
        $category->update([
            'name' => $name,
            'description' => $description,
            'image' => $image,
            'popular' => $popular, 
            'status' => $status,
        ]);
        $requestData['popular'] = $popular;
        $requestData['status'] = $status;

        $admin = Auth::user();
        return redirect()->route('categories.index',['admin' => $admin] )->with(["title" => "Category", "type" => "success", "message" => "Category has been updated"]);
    }
    else {
        return redirect('/');
    }
     }
    public function destroy($id)
    {
        $category = Category::findOrFail($id);
        $previousImage = $category->image;
        $category->delete();
        if ($previousImage && Storage::disk('website')->exists($previousImage)) {
            Storage::disk('website')->delete($previousImage);
        }
        return redirect()->route('categories.index');
    }
    // ...

public function getCategoryBlogGraphData()
{
    $categories = Category::withCount('blogs')->get();
    $nodes = [];
    $links = [];

    foreach ($categories as $category) {
        $nodes[] = ['id' => $category->id, 'group' => 'category', 'label' => $category->name];
        $links[] = ['source' => $category->id, 'target' => 0, 'value' => $category->blogs_count];
    }

    return ['nodes' => $nodes, 'links' => $links];
}
public function updateStatus(Request $request)
{
    $category= Category::find($request->categoryId);
    $category->status = $request->status;
    $category->save();
    return response()->json(['success' => true]);
}

public function updatePopularity(Request $request)
{
    $category = Category::find($request->categoryId);
    $category->popular = $request->popular;
    $category->save();
    return response()->json(['success' => true]);
} 
}
