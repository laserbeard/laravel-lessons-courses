<x-layout>

    <section class="px-10 pt-32">

        <div class="container flex flex-col gap-8 pb-24">

            <h1 class="text-center text-5xl font-extrabold">{{ $lesson->title }}</h1>

            <x-lesson.player :$lesson />

            <x-lesson.buttons :$lesson />

        </div>

    </section>

</x-layout>
