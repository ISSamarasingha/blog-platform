   @extends('layouts.app')
   @section('title', 'Laravel Blog')
   @section('meta_description', 'Laravel Blog')
   @section('meta_keyword', 'Laravel Blog')
   @section('content')

       <div class="bg-danger py-5">
           <div class="container">
               <div class="row">
                   <div class="col-md-12">

                       <div class="owl-carousel .owl-carousel owl-theme">
                           @foreach ($all_categories as $all_cate_item)
                               <div class="item">
                                   <a href="{{ 'tutorial/' . $all_cate_item->slug }}" class="text-decoration-none">
                                       <div class="card">
                                           <img src="{{ asset('uploads/category/' . $all_cate_item->image) }}"
                                               alt="Image">
                                           <div class="card body text-center">
                                               <h5 text-dark>{{ $all_cate_item->name }}</h5>
                                           </div>
                                       </div>
                                   </a>
                               </div>
                           @endforeach
                       </div>
                   </div>
               </div>
           </div>
       </div>

       <div class="py-5">
           <div class="container">
               <div class="row">
                   <div class="col-md-12">
                       <h4>Laravel Blog</h4>
                       <div class="underline"></div>
                       <p>

                           Welcome to our blog, a platform built with Laravel and crafted for sharing knowledge, ideas, and
                           practical experiences in web development. This space is dedicated to publishing articles,
                           tutorials, and insights that help developers build clean, scalable, and maintainable
                           applications.

                           Using Laravel as the foundation allows us to focus on clarity, performance, and modern
                           development practices. Whether you’re exploring new tools, learning best practices, or looking
                           for solutions to real-world problems, this blog aims to provide useful and approachable content
                           for developers at every stage.
                       </p>
                   </div>
               </div>
           </div>
       </div>


       <div class="py-5 bg-gray">
           <div class="container">
               <div class="row">
                   <div class="col-md-12">
                       <h4>All Categories List</h4>
                       <div class="underline"></div>

                   </div>

                   @foreach ($all_categories as $all_cateitem)
                       <div class="col-md-3">
                           <div class="card card-body mb-3">
                               <a href="{{ url('tutorial/' . $all_cateitem->slug) }}" class="text-decoration-none">
                                   <h5 class="text-dark">{{ $all_cateitem->name }}</h5>
                               </a>
                           </div>
                       </div>
                   @endforeach

               </div>
           </div>
       </div>


       <div class="py-5 bg-white">
           <div class="container">
               <div class="row">
                   <div class="col-md-12">
                       <h4>Latest Posts</h4>
                       <div class="underline"></div>
                   </div>

                   <div class="col-md-8">
                       @foreach ($latest_posts as $latest_post_item)
                           <div class="card card-body mb-3">
                               <a href="{{ url('tutorial/' . $latest_post_item->category->slug . '/' . $latest_post_item->slug) }}"
                                   class="text-decoration-none">
                                   <h5 class="text-dark">{{ $latest_post_item->name }}</h5>
                               </a>
                           </div>
                       @endforeach
                   </div>

       
               </div>
           </div>
       </div>

   @endsection
