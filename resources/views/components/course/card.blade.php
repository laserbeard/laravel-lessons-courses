 <a href="{{ $course->routeUrl }}" class="rounded-md bg-gray-100 hover:bg-gray-200">

     <article class="flex h-full flex-col p-4">

         <header>

             <div class="mb-2 flex gap-1">

                 @foreach ($course->tags as $tag)
                     <span class="rounded-md bg-gray-500 px-2 py-0.5 text-xs font-medium text-white">
                         {{ $tag->name }}
                     </span>
                 @endforeach
             </div>


             <h3 class="text-xl font-semibold">
                 {{ $course->title }}
             </h3>

         </header>

         <p class="mb-8 mt-1 font-normal">
             {{ $course->description }}
         </p>

         <footer class="mt-auto flex justify-between gap-2">

             <div class="flex items-center gap-2">

                 <x-icon name="film" class="size-4"></x-icon>

                 <span class="text-sm font-semibold">
                     {{ $course->lessons()->count() }}
                 </span>

             </div>

             <div class="flex items-center gap-2">

                 <x-icon name="clock" class="size-4"></x-icon>

                 <span class="text-sm font-semibold">

                     {{ $course->formatedLength }}

                 </span>

             </div>

         </footer>

     </article>

 </a>
