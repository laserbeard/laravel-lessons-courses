 <a href="{{ $lesson->routeUrl }}" class="flex flex-col gap-2 rounded-md bg-gray-100 p-4 hover:bg-gray-200">
     <div class="flex justify-between gap-2 font-mono">
         <span class="text-sm">{{ $lesson->number }}</span>
         <span class="text-sm text-gray-600">{{ $lesson->formatedLength }}</span>
     </div>
     <h3 class="font-semibold">{{ $lesson->title }}</h3>
 </a>
