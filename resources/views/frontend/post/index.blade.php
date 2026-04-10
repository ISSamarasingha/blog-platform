   @extends('layouts.app')

     @section('title',"$category->meta_title")
      @section('meta_title',"$category->meta_title")
         @section('meta_description',"$category->meta_description")
              @section('meta_keyword',"$category->meta_keyword")

   @section('content')
       <div class="py-4">
           <div class="container">
               <div class="row">
                   <div class="col-md-9">

                       <div class="category-heading">
                           <h4>{{ $category->name }}</h4>
                       </div>

                       @forelse ($post as $postitem)
                           <div class="card card-shadow mt-4">
                               <div class="card-body">
                                   <a href="{{ $category->slug . '/' . $postitem->slug }}" class="text-decoration-none">
                                       <h2 class="post-heading">{{ $postitem->name }}</h2>
                                   </a>
                                   <h6>Posted On: {{ $postitem->created_at->format('Y-m-d') }}
                                       <span class="ms-3">Posted By: {{ $postitem->user->name }}</span>
                                   </h6>
                               </div>
                           </div>

                       @empty

                           <div class="card card-shadow mt-4">
                               <div class="card-body">
                                   <h2>No Post Available</h2>
                               </div>
                           </div>
                       @endforelse

                       <!-- Pagination -->
                       <div class="mt-4">
                           {{ $post->links('pagination::bootstrap-5') }}
                       </div>

                   </div>


               </div>
           </div>
       </div>
   @endsection
