<x-layout>

    <section class="px-10 pt-32">

        <div class="container flex flex-col gap-8 pb-24">

            <h1 class="text-center text-5xl font-extrabold">{{ $course->title }}</h1>

            <div class="flex gap-6">





                <x-course.info :$course />


                <x-course.lessons :$course />





            </div>



        </div>

    </section>

</x-layout>
