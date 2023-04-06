
<section
    id="portofolio"
    x-data="
     {
     selectedTab:'all',
     activeClasses: 'primary text-white',
     inactiveClasses: 'text-body-color hover:bg-primary hover:text-white',
     }"
    class="pt-10 lg:pt-[0px] pb-12 lg:pb-[90px]"
>
 <div class="container">
    <div class="flex flex-wrap mx-4">
     <div class="w-full px-4">

         <div class="mx-auto mb-[60px] max-w-[510px] text-center">
             <h2
                 class=" uppercase whitespace-nowrap font-bold text-3xl sm:text-4xl dark:text-gray-200 mb-8  font-bold text-[#D0915C]"
             >
                 Meine bisherigen Projekte
             </h2>
             <p class="text-body-color text-base">
              Werfen Sie einen Blick auf meine bisherigen Projekte.
             </p>
         </div>

     </div>

    </div>

     <div class="-mx-4 flex flex-wrap justify-center">
         <div class="w-full px-4">
             <ul class="mb-12 flex flex-wrap justify-center space-x-1">
                 <li class="mb-1">
                     <button
                         @click="showCards = 'all' "
                         :class="showCards == 'all' ? activeClasses : inactiveClasses "
                         class="inline-block rounded-lg py-2 px-5 text-center text-base font-semibold transition md:py-3 lg:px-8"
                     >
                         All Projects
                     </button>
                 </li>

                 @foreach($tabs as $tab)

                     <li class="mb-1">
                         <button
                             @click="selectedTab = '{{ $tab }}' "
                             :class="selectedTab == '{{ $tab }}' ? activeClasses : inactiveClasses "
                             class="inline-block rounded-lg py-2 px-5 text-center text-base font-semibold transition md:py-3 lg:px-8"
                         >
                            {{ $tab }}
                         </button>
                     </li>
                 @endforeach
             </ul>
         </div>
     </div>

     <div class="flex flex-wrap -mx-4">

         @foreach($items as $item)

             <x-portofolio-item
             :title="$item['title']"
             :category="$item['category']"
             :repos="$item['github']">
             </x-portofolio-item>
         @endforeach
     </div>
 </div>

</section>
