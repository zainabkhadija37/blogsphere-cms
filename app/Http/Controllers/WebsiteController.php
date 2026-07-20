<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\Category;
use App\Models\ImageBlog;
use App\Models\Comment;
use App\Models\Like;
use App\Models\User;
use Illuminate\Http\Request;
use App\Models\Reply;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use View;


class WebsiteController extends Controller
{

    public $cat_initialize;
    public $blog_initialize;

    public function __construct()
    {
        $this->cat_initialize =  new Category;
        $this->blog_initialize = new Blog;
        $categoriesDescending = $this->cat_initialize->where('status', 1)->orderBy('created_at', 'desc')->limit(9)->get();
        $categoriesAscending = $this->cat_initialize->where('status', 1)->orderBy('created_at', 'asc')->limit(9)->get();
        $categoriesfooter = $this->cat_initialize->where('status', 1)->orderBy('created_at', 'asc')->limit(3)->get();
        $recentBlogs = $this->blog_initialize->where('status', 1)->orderBy('created_at', 'desc')->with('category', 'media')->limit(3)->get();
        $popular = request('popular');
        $popBlogs = $this->blog_initialize->where('popular', 1)->where('status', 1)->orderBy('created_at', 'desc')->with('category', 'media')->paginate(10);
        $popCategories = $this->cat_initialize->where('popular', 1)->where('status', 1)->orderBy('created_at', 'desc')->limit(5)->get();
        $blogsCount = $this->blog_initialize->count();

        \View::share([
            "categoriesDescending" => $categoriesDescending,
            "categoriesAscending" => $categoriesAscending,
            "categoriesfooter" => $categoriesfooter,
            'recentBlogs' => $recentBlogs,
            "popular" => $popular,
            "popBlogs" => $popBlogs,
            'popCategories' => $popCategories,
            'blogsCount' => $blogsCount,

        ]);
    }

    public function index()
    {
        $blogs = Blog::where('status', 1)->orderBy('created_at', 'desc')->with('category', 'media')->limit(3)->get();
        return view('website.index', [
            'blogs' => $blogs

        ]);
    }
    public function category()
    {
        $blogs = $this->blog_initialize->where('status', 1)->orderBy('created_at', 'desc')->with('category', 'media')->limit(3)->get();
        $categories = $this->cat_initialize->where('status', 1)->orderBy('created_at', 'desc')->paginate(3);
        $blogsCount = $this->blog_initialize->count();
        $popBlogs = $this->blog_initialize->where('popular', 1)->where('status', 1)->orderBy('created_at', 'desc')->with('category', 'media')->paginate(10);

        return view('website.category', [
            'categories' => $categories,
            'blogsCount' => $blogsCount,
            'blogs' => $blogs,
            'popBlogs' => $popBlogs,
        ]);
    }

    public function blogsByCategory($category_id)
    {
        $blogs = $this->blog_initialize->whereHas('category', function ($query) use ($category_id) {
            $query->where('id', $category_id);
        })->orderBy('created_at', 'desc')
            ->with(['category', 'media', 'comments' => function ($query) {
                $query->with(['users', 'replies.users'])->orderBy('created_at', 'desc');
            }])
            ->paginate(3);
        $selectedCategory = Category::find($category_id);
        return view('website.blogs_by_category', [
            'blogs' => $blogs,
            'selectedCategory' => $selectedCategory,
        ]);
    }
    public function contact()
    {
        return view('website.contact');
    }
    public function contactSubmit(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email',
            'subject' => 'required',
            'message' => 'required',
        ]);

        // Create a new contact record
        \App\Models\Contact::create([
            'name' => $request->input('name'),
            'email' => $request->input('email'),
            'phone' => $request->input('phone'),
            'subject' => $request->input('subject'),
            'message' => $request->input('message'),
        ]);

        return redirect()->back()->with(["title" => "Contact", "type" => "success", "message" => "Your message has been sent successfully!"]);
    }
    public function blogDetail($id = null, $slug)
    {
        $blog_details = $this->blog_initialize->with('category:id,name', 'likes', 'media')->findOrFail($id);
        $comments = Comment::where('blogs_id', $id)->with('replies')->get();
        $blog_details->likes_count = $blog_details->likesCount();
        $blogs = $this->blog_initialize->where('status', 1)->orderBy('created_at', 'desc')->with('category', 'media')->paginate(3);
        return view('website.blog_details', compact('blog_details', 'comments'), [
            'blogs' => $blogs,
        ]);
    }
    public function blog()
    {
        $blogs = $this->blog_initialize->where('status', 1)->orderBy('created_at', 'desc')->with('category', 'media')->paginate(3);
        return view('website.blog', [
            'blogs' => $blogs,
        ]);
    }
    public function storeComment(Request $request, $blogId)
    {
        $request->validate([
            'comments' => 'required',
        ]);
        Comment::create([
            'users_id' => auth()->id(),
            'blogs_id' => $blogId,
            'comments' => $request->input('comments'),
        ]);
        return redirect()->back()->with(["title" => "Comment", "type" => "success", "message" => "Comment added successfully"]);
    }
    public function storeReply(Request $request, $blogId, $commentId)
    {
        $request->validate([
            'reply' => 'required',
        ]);
        Reply::create([
            'users_id' => auth()->id(),
            'comments_id' => $commentId,
            'reply' => $request->input('reply'),
        ]);
        return redirect()->back()->with(["title" => "Reply", "type" => "success", "message" => "You replied to a comment successfully"]);
    }
    public function like($blogId)
    {
        $user = auth()->user();
        if (!$user) {
            if (request()->ajax() || request()->wantsJson()) {
                return response()->json(['error' => 'Unauthorized'], 401);
            }
            return redirect()->back();
        }

        $like = Like::where('user_id', $user->id)
            ->where('blog_id', $blogId)
            ->first();

        $liked = false;
        if ($like) {
            $like->delete();
        } else {
            Like::create([
                'user_id' => $user->id,
                'blog_id' => $blogId,
            ]);
            $liked = true;
        }

        if (request()->ajax() || request()->wantsJson()) {
            return response()->json([
                'liked' => $liked,
                'blog_id' => $blogId,
            ]);
        }

        return redirect()->back();
    }
    public function mediaFilter($mediaType)
    {
        $filteredBlogs = $this->blog_initialize->whereHas('media', function ($query) use ($mediaType) {
            $query->where('media_type', $mediaType);
        })->paginate(3);
        $blogs = $this->blog_initialize->orderBy('created_at', 'desc')->with('category', 'media')->paginate(3);
        return view('website.media_filter', compact('filteredBlogs'), [
            'blogs' => $blogs,
        ]);
    }
    public function popCategories()
    {
        $popularCategories = Category::where('popular', 1)->where('status', 1)->orderBy('created_at', 'desc')->paginate(3);
        return view('website.popCategories', [
            'popularCategories' => $popularCategories,
        ]);
    }
    public function deleteLike(Like $like)
    {
        $like->delete();

        return redirect()->back();
    }
}