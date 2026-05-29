<div class="w-1/2">
    <article class="sticky top-24 flex grow flex-col gap-4">
        <header>

            <h2 class="text-lg font-semibold">
                Last updated: {{ $course->updated_at->format('M d, Y') }}
            </h2>


        </header>

        <p>{{ $course->description }}</p>

        <footer class="flex gap-2">

            <a href="{{ $course->firstLesson->routeUrl }}"
                class="whitespacing-nowrap grow rounded-md bg-violet-500 px-4 py-2 text-center font-semibold text-white hover:bg-violet-600">Start
                watching</a>

            <a href="{{ $course->repository_url }}" target="_blank"
                class="whitespacing-nowrap grow rounded-md bg-gray-100 px-4 py-2 text-center font-semibold hover:bg-gray-200">Source
                code</a>

        </footer>
    </article>
</div>
