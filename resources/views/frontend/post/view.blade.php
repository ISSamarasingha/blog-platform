   @extends('layouts.app')

   @section('title', "$post->meta_title")
   @section('meta_title', "$post->meta_title")
   @section('meta_description', "$post->meta_description")

   @section('content')
       <div class="py-4">
           <div class="container">
               <div class="row">
                   <div class="col-md-8">

                       <div class="category-heading">
                           <h4 class="mb-0">{!! $post->name !!}</h4>
                       </div>
                       <div class="mt-3">
                           <h6>
                               {{ $post->category->name . ' / ' . $post->name }}
                           </h6>
                       </div>

                       <div class="card card-shadow mt-4">
                           <div class="card-body">
                               <div class="mb-3">
                                   <h4> {!! $post->name !!}</h4>
                               </div>
                               {!! $post->description !!}
                           </div>
                       </div>
                   </div>

                   <div class="col-md-4">
                       <div class="card mt-3">
                           <div class="card-header">
                               <h4>Latest Posts</h4>
                           </div>

                           <div class="card-body">
                               @foreach ($latest_posts as $latest_post_item)
                                    <a href="{{ url('tutorial/' . $latest_post_item->category->slug . '/' . $latest_post_item->slug) }}"
                                   class="text-decoration-none">
                                       <h6>{{ $latest_post_item->name }}</h6>
                                   </a>
                               @endforeach
                           </div>

                       </div>
                   </div>
               </div>
           </div>
       </div>
   @endsection
