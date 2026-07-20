<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\SeoContent;


class SeoController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        if (Auth::user()->roles == 'admin') {
            $seo = SeoContent::all();
            $admin = Auth::user();
            return view('admin.seo.list', compact('seo'), ['admin' => $admin]);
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
            $admin = Auth::user();
        return view('admin.seo.index' , ['admin' => $admin]);
    } else {
        return redirect('/');
    }    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $request->validate([
            'meta_title' => 'required|string|max:255',
            'meta_keyword' => 'required|string|max:255',
            'meta_description' => 'required|string|max:255',
        ]);
        $seo = SeoContent::create([
            'meta_title' => $request->input('meta_title'),
            'meta_keyword' => $request->input('meta_keyword'),
            'meta_description' => $request->input('meta_description'),

        ]);
        return redirect()->route('seo.index', compact('seo'))->with(["title" => "SEO", "type" => "success", "message" => "SEO Content has been created"]);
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
            $seo = SeoContent::findOrFail($id);
            $admin = Auth::user();
            return view('admin.seo.show', compact('seo', 'admin'));  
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
            $seo = SeoContent::findOrFail($id);
            $admin = Auth::user();
            return view('admin.seo.edit', compact('seo', 'admin'));
        }
    
        else {
           return redirect('/');
       }
    }

    /**
     * Update the specified resource in storage.oe
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
   
        public function update(Request $request, $id)
        {
            if (Auth::user()->roles == 'admin') {
            $request->validate([
                'meta_title' => 'required',
                'meta_keyword' => 'required',
                'meta_description' => 'required'
            ]);
            extract($request->all());
            $seo = SeoContent::findOrFail($id);
            $seo->update([
                'meta_title' => $meta_title,
                'meta_keyword' => $meta_keyword,
                'meta_description' => $meta_description
            ]);
            $admin = Auth::user();
            return redirect()->route('seo.index',['admin' => $admin] )->with(["title" => "SEO", "type" => "success", "message" => "SEO Content has been updated"]);
        }
        else {
            return redirect('/');
        }
         }    

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $seo = SeoContent::findOrFail($id);
        $seo->delete();
        return redirect()->route('seo.index');
    }
}
