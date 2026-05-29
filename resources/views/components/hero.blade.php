<section>

    <div class="container mx-auto flex min-h-screen flex-col items-center justify-center gap-2 px-4 py-40">

        <h1 class="text-5xl font-extrabold">
            Learn web development
        </h1>

        <p class="text-xl font-medium">
            Lorem ipsum, dolor sit amet consectetur adipisicing elit.
        </p>

        <div class="mt-6 flex gap-2">
            <a href="{{ route('register') }}"
                class="whitespace-nowrap rounded-md bg-violet-500 px-4 py-2 font-semibold text-white hover:bg-violet-600">Register</a>
            <a href="{{ route('courses.index') }}"
                class="whitespace-nowrap rounded-md bg-gray-100 px-4 py-2 font-semibold hover:bg-gray-200">Explre
                Courses</a>
        </div>

    </div>

</section>
