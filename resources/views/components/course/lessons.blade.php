<div class="flex w-1/2 flex-col gap-4">
    <h3 class="text-right text-lg font-semibold">{{ $course->lessons->count() }} lessons &middot;
        {{ $course->formatedLength }}
    </h3>

    <div class="flex flex-col gap-4">

        @foreach ($course->lessons as $lesson)
            <x-lesson.card :$lesson />
        @endforeach

    </div>
</div>
