<x-layout>

    <section class="px-10 pt-32">

        <div class="container flex flex-col gap-8 pb-24">

            <h1 class="text-center text-5xl font-extrabold">Courses</h1>


            <div class="flex items-start gap-8">

                <div class="sticky top-24 w-1/4">


                    <form action="{{ route('courses.index') }}" class="flex flex-col gap-6">

                        <x-course.search />

                        <x-course.filter :$tags />


                        <div class="flex gap-2">
                            <a href="{{ route('courses.index') }}"
                                class="grow whitespace-nowrap rounded-md bg-gray-100 px-4 py-2 text-center font-semibold hover:bg-gray-200">
                                Reset
                            </a>
                            <button
                                class="grow cursor-pointer whitespace-nowrap rounded-md bg-violet-500 px-4 py-2 text-center font-semibold text-white hover:bg-violet-600">
                                Search
                            </button>
                        </div>


                    </form>

                </div>

                <div class="flex w-3/4 flex-col gap-4">



                    <div class="grid grid-cols-2 gap-4">

                        @forelse ($courses as $course)
                            <x-course.card :$course></x-course>
                            @empty
                                <p>
                                    No courses found,
                                    <a href="{{ route('courses.index') }}"
                                        class="font-semibold text-violet-600">reset</a>

                                </p>
                        @endforelse

                    </div>

                    {{ $courses->links() }}

                </div>

            </div>


        </div>

    </section>


</x-layout>
