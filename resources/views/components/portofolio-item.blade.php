<div x-data="{ category: {{ json_encode($category) }} }"

     :class="selectedTab === 'all' || category.includes(selectedTab) ? 'block' : 'hidden' "
     class="w-full md:w-1/2 xl:w-1/3 px-4 ">

    <div class="relative mb-10">

        <a href="{{ $repos }}" target="_blank">
            <div class="rounded-lg overflow-hidden ease-in duration-100 hover:scale-105">
<!--                <img
                    src="{{--{{ $image }}--}}"
                    alt="portofolio"
                    class="w-full h-[260px] object-cover"
                />-->
            </div>
        </a>
        <div
            class="flex flex-col justify-center  content-center
                text-center
                bg-white
                dark:bg-slate-900
                relative
                z-10 py-9
                px-3
                rounded-lg
                shadow-lg
                mx-7
                -mt-4
                h-[260px]"

        >
                <span class="text-sm text-primary font-semibold block mb-2">

                     {{ implode(",", $category) }}
               </span>

            <h3 class="font-bold text-lg text-dark dark:text-gray-300 mb-4">
                {{ $title }}
            </h3>

            <x-button-link href="{{ $repos }}" variant="primmary" class="rounded-lg w-40 mx-auto">
                github
            </x-button-link>

        </div>
    </div>
</div>

