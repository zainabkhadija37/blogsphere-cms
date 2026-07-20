<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\Media;
use App\Models\Like;
use App\Models\Reply;
use App\Models\Comment;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Session;

class BlogController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        if (Auth::user()->roles == 'admin') {
            $blogs = Blog::orderBy('created_at', 'desc')->with('category', 'media')->paginate(10);
            $admin = Auth::user();
            return view('admin.blogs.index', ['blogs' => $blogs], ['admin' => $admin]);
        } else {
            return redirect('/');
        }
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        if (Auth::user()->roles == 'admin') {
            $categories = Category::all();
            $admin = Auth::user();
            return view('admin.blogs.create', ['categories' => $categories], ['admin' => $admin]);
        } else {
            return redirect('/');
        }
    }
    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        if (Auth::user()->roles == 'admin') {
            $request->validate([
                'title' => 'required',
                'content' => 'required',
                'category_id' => 'required|exists:categories,id',
                'meta_title' => 'required|string',
                'meta_keyword' => 'required|string',
                'meta_description' => 'required|string',
            ]);
            $popular = $request->input('popular', 0);
            $status = $request->input('status', 1);
            $requestData = $request->all();
            $requestData['popular'] = $popular;
            $requestData['status'] = $status;
            $requestData['slug'] = Str::slug($request->title);
            $blogs = Blog::create($requestData);
            if ($request->hasFile('media')) {
                foreach ($request->file('media') as $mediaFile) {
                    $mediaPath = Storage::disk('website')->put('blogs', $mediaFile);
                    Media::create([
                        'media_type' => $request->media_type,
                        'media' => $mediaPath,
                        'blog_id' => $blogs->id,
                    ]);
                }
            } elseif ($request->media_type == 'youtube' && $request->has('youtube')) {
                foreach ($request->youtube as $youtubeLink) {
                    Media::create([
                        'media_type' => 'youtube',
                        'media' => $youtubeLink,
                        'blog_id' => $blogs->id,
                    ]);
                }
            }
            return redirect()->route('blogs.index')->with([
                "title" => "Blog",
                "type" => "success",
                "message" => "Blog has been created"
            ]);
        } else {
            return redirect('/');
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        if (Auth::user()->roles == 'admin') {
            $blog = Blog::with(['media', 'comments' => function ($query) {
                $query->with(['replies', 'users']);
            },])->findOrFail($id);
            $categories = Category::all();
            $blog_details = Blog::with(['likes'=> function ($query) {
                $query->with([ 'user']);
            },])->findOrFail($id);
            $blog_details->likes_count = $blog_details->likesCount();
            $media = Media::all();
            $admin = Auth::user();
            return view('admin.blogs.show', compact('blog', 'admin', 'categories', 'media','blog_details'));
        } else {
            return redirect('/');
        }
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */

    public function edit($id)
    {
        if (Auth::user()->roles == 'admin') {
            $blogs = Blog::with('media')->findOrFail($id);
            $categories = Category::all();
            $media = Media::all();
            $admin = Auth::user();
            return view('admin.blogs.edit', compact('blogs', 'categories', 'admin'));
        } else {
            return redirect('/');
        }
    }

    public function update(Request $request, $id)
    {
        if (Auth::user()->roles == 'admin') {
            $request->validate([
                'title' => 'required|string|max:255',
                'category_id' => 'required|exists:categories,id',
                'media_type' => 'required',
                'meta_title' => 'required|string|max:255',
                'meta_keyword' => 'required|string|max:255',
                'meta_description' => 'required|string|max:255',
                'popular' => 'nullable',
                'status' => 'nullable',

            ]);

            $popular = $request->input('popular', 0);
            $status = $request->input('status', 1);

            $blog = Blog::with('media')->findOrFail($id);
            $previousMedia = $blog->media;
            $blog->update([
                'title' => $request->input('title'),
                'category_id' => $request->input('category_id'),
                'content' => $request->input('content'),
                'meta_title' => $request->input('meta_title'),
                'meta_keyword' => $request->input('meta_keyword'),
                'meta_description' => $request->input('meta_description'),
                'popular' => $popular,
                'status' => $status,
            ]);
            $requestData['popular'] = $popular;
            $requestData['status'] = $status;

            $remainingMediaIds = $request->input('existing_media', []);
            foreach ($previousMedia as $previousMediaItem) {
                if (!in_array($previousMediaItem->id, $remainingMediaIds)) {
                    Storage::disk('website')->delete($previousMediaItem->media);
                    $previousMediaItem->delete();
                }
            }
            if ($request->hasFile('media')) {
                foreach ($request->file('media') as $mediaFile) {
                    $mediaPath = Storage::disk('website')->put('blogs', $mediaFile);
                    Media::create([
                        'media_type' => $request->media_type,
                        'media' => $mediaPath,
                        'blog_id' => $blog->id,
                    ]);
                }
            }
            if ($request->media_type == 'youtube' && $request->has('youtube')) {
                foreach ($request->youtube as $youtubeLink) {
                    Media::create([
                        'media_type' => 'youtube',
                        'media' => $youtubeLink,
                        'blog_id' => $blog->id,
                    ]);
                }
            }
            $admin = Auth::user();
            return redirect()->route('blogs.index')->with([
                "title" => "Blog",
                "type" => "success",
                "message" => "Blog has been updated",
                'admin' => $admin,
            ]);
        } else {
            return redirect('/');
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */

    public function destroy($id)
    {
        $blog = Blog::findOrFail($id);
        $previousmedia = $blog->media;
        $blog->delete();
        if ($previousmedia && Storage::disk('website')->exists($previousmedia)) {
            Storage::disk('website')->delete($previousmedia);
        }
        return redirect()->route('blogs.index');
    }
    public function deleteMedia(Request $request, $blogId, $mediaId)
    {
        if (Auth::user()->roles == 'admin') {
            $media = Media::find($mediaId);
            if ($media) {
                Storage::disk('website')->delete($media->media);
                $media->delete();
                $remainingMedia = Blog::find($blogId)->media;
                return response()->json(['remainingMedia' => $remainingMedia]);
            }
        }
        return response()->json(['error' => 'Media not found'], 404);
    }
    public function updateStatus(Request $request)
    {
        $blog = Blog::find($request->blogId);
        $blog->status = $request->status;
        $blog->save();

        return response()->json(['success' => true]);
    }

    public function updatePopularity(Request $request)
    {
        $blog = Blog::find($request->blogId);
        $blog->popular = $request->popular;
        $blog->save();
        return response()->json(['success' => true]);
    }
    public function deleteComment($blogId, $commentId)
    {
        $comment = Comment::find($commentId);
        if (!$comment) {
            return response()->json(['error' => 'Comment not found.'], 404);
        }
        $comment->delete();
        return response()->json(['message' => 'Comment deleted successfully.']);
    }
    public function deleteReply($blogId, $commentId, $replyId)
    {
        $reply = Reply::find($replyId);
        if (!$reply) {
            return response()->json(['error' => 'Reply not found.'], 404);
        }
        $reply->delete();
        return response()->json(['message' => 'Reply deleted successfully.']);
    }
}
