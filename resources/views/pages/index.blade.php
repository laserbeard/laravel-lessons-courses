<x-layout>

    <x-hero></x-hero>


    <section class="w-full">

        <div class="container flex flex-col gap-8 px-4 pb-24">

            <h2 class="text-center text-4xl font-bold">Topics</h2>

            <div class="grid w-full grid-cols-4 gap-4">

                @foreach ($tags as $tag)
                    <x-tag :$tag />
                @endforeach

            </div>

        </div>

    </section>



    <section>

        <div class="container flex flex-col gap-8 px-4 pb-24">

            <h2 class="text-center text-4xl font-bold">Latese courses</h2>

            <div class="grid grid-cols-2 gap-4">

                @foreach ($courses as $course)
                    <x-course.card :$course></x-course>
                @endforeach

            </div>

        </div>

    </section>

</x-layout>
