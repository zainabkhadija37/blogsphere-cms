<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Blog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Redirect;
use App\Models\Like;
use App\Models\Comment;
use Illuminate\Support\Facades\Session;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AdminController extends Controller
{
    public function dashboard()
    {
        if (Auth::check() && Auth::user()->roles == 'admin') {
            $admin = Auth::user();
            $totalLikes = Like::count();
            $userCounts = User::count();
            $categoryCount = Category::count();
            $blogsCount = Blog::count();
            $chartData = $this->getChartData();
            $categories = Category::withCount('blogs')->get();
            $categoryNames = $categories->pluck('name');
            $blogCounts = $categories->pluck('blogs_count');
            $categoryBlogData = $this->getCategoryBlogRelationshipData();
            return view('admin.dashboard', ['admin' => $admin, 
            'totalLikes' => $totalLikes, 
            'userCounts' => $userCounts, 
            'categoryCount' => $categoryCount, 
            'chartData' => $chartData, 
            'categoryBlogData' => $categoryBlogData,
            'categoryNames' => $categoryNames,
            'blogCounts' => $blogCounts,
            'blogsCount' => $blogsCount]);
        } else {
            return redirect('login');
        }
    }
    public function getChartData()
    {
        $likesCount = Like::count();
        $commentsCount = Comment::count();
        $blogsCount = Blog::count();

        return [$likesCount, $commentsCount, $blogsCount];
    }
    public function getCategoryBlogRelationshipData()
    {
        $categories = Category::withCount('blogs')->get();
        $categoryNames = $categories->pluck('name');
        $blogCounts = $categories->pluck('blogs_count');

        return [$categoryNames, $blogCounts];
    }
    public function userProfile()
    {
        if (Auth::user()->roles == 'admin') {
            $admin = Auth::user();
            return view('admin.userProfile', ['admin' => $admin]);
        } else {
            return redirect('/');
        }
    }
    public function updateRegistration(Request $request, $userId)
    {
        if (Auth::user()->roles != 'admin') {
            return redirect('/');
        }
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users,email,' . $userId,
            'image' => 'image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'password' => 'nullable|min:6',
        ]);
        $user = User::find($userId);
        if (!$user) {
            return redirect()->back()->withErrors(['User not found']);
        }
        $user->name = $request->input('name');
        $user->email = $request->input('email');
        if ($request->has('password')) {
            $user->password = Hash::make($request->input('password'));
        }
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $image = Storage::disk('website')->put('users', $image);
            $user->image = $image;
            $user->save();
            return redirect()->back()->with(["title" => "Updated", "type" => "success", "message" => "Admin Updated Successfully",]);
        }
    }
    public function showDashboard()
{
    $chartData = $this->getChartData();
    $categoryBlogData = $this->getCategoryBlogRelationshipData();

    return view('admin.dashboard', compact('chartData', 'categoryBlogData'));
}

}
