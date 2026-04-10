<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Admin\PostController;
use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\post;


class FrontEndController extends Controller

{
    public function index()
    {
        $all_categories = Category::where('status', '0')->get();
        $latest_posts = post::where('status', '0')->orderBy('created_at', 'DESC')->get()->take(5);

        return view('frontend.index', compact('all_categories', 'latest_posts'));
    }



    public function viewCategoryPost($category_slug)

    {
        $category = Category::where('slug', $category_slug)->where('status', '0')->first();

        if ($category) {
            $post = post::where('category_id', $category->id)->where('status', '0')->paginate(1);

            return view('frontend.post.index', compact('post', 'category'));
        } else {
            return redirect('/');
        }
    }



    public function viewPost($category_slug, $post_slug)
    {

        $category = Category::where('slug', $category_slug)->where('status', '0')->first();
        if ($category) {
            $post = Post::where('category_id', $category->id)->where('slug', $post_slug)->where('status', '0')->first();

            $latest_posts = Post::where('category_id', $category->id)->where('status', '0')->orderBy('created_at', 'DESC')->get()->take(1); //take(1) this shows how many posts in thelatest post section.change the number preferably

    
            return view('frontend.post.view', compact('post', 'latest_posts'));
        } else {
            return redirect('/');
        }
    }
}
