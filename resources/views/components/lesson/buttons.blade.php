 <div class="flex gap-2">
     <div class="mr-auto flex gap-2">

         @if ($lesson->previous)
             <a href="{{ $lesson->previous->routeUrl }}" class="rounded-md bg-gray-100 px-4 py-2 hover:bg-gray-200">
                 <x-icon name="chevron-left" class="size-6" />
             </a>
         @endif


         @if ($lesson->next)
             <a href="{{ $lesson->next->routeUrl }}" class="rounded-md bg-gray-100 px-4 py-2 hover:bg-gray-200">
                 <x-icon name="chevron-right" class="size-6" />
             </a>
         @endif

     </div>

     <a class="rounded-md bg-gray-100 px-4 py-2 font-semibold hover:bg-gray-200"
         href="{{ $lesson->course->routeUrl }}">All Lessons</a>

     <a class="rounded-md bg-gray-100 px-4 py-2 font-semibold hover:bg-gray-200" href="{{ $lesson->commit_url }}">Source
         Code</a>
 </div>
