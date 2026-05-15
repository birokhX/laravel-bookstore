
@extends('layouts.app')
@section('title', 'صفحه اصلی')

@section('content')
  <!-- Header -->
  @include('layouts.partials.header')
  <!-- Main -->
  <main class="my-10 md:my-20 font-vazir">
    <!-- Container -->
    <div class="w-full max-w-387.5 px-4 sm:px-6 lg:px-10 mx-auto">

      <div class="space-y-10">
        <!-- Heading -->
        <div class="flex justify-between items-center">
          <div class="">
            <h5 class="flex items-center gap-2  text-md sm:text-lg md:text-2xl font-bold text-blue-500">
              <span> کتاب‌های پرفروش هفته</span>
            </h5>
            <span class="text-[0.7rem] md:text-xs text-gray-400">کتاب‌های پرفروش را در این قسمت دنبال کنید.</span>
          </div>
          <div>
            <a href="#" class="flex items-center gap-1 text-xs sm:text-sm text-gray-500">
              <span>مشاهده همه</span>
              <svg class="w-3 h-3">
                <use href="#arrow-left"></use>
              </svg>
            </a>
          </div>
        </div>
        <!-- Body -->
        <div class="">
          <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 divide-y sm:divide-x divide-gray-200">

            @for ($i = 0; $i < count($images); $i++)
              <!-- Column -->
              <div class="">
                <div
                  class="relative flex sm:flex-col gap-2 sm:gap-4 sm:space-y-4 p-2 sm:hover:shadow-lg transition-all hover:z-10 bg-white dark:bg-zinc-800 book-card">
                  <!-- Btn Dots -->
                  <div class="opacity-0 invisible btn-dots-container">
                    <div class="absolute flex top-1 right-1 w-max mx-auto bg-white rounded-t-full rounded-b-full">
                      <button class="text-gray-500 cursor-pointer btn-dots">
                        <!-- Svg -->
                        <svg class="w-5 h-5 sm:w-6 sm:h-6">
                          <use href="#ellipsis-vertical"></use>
                        </svg>
                      </button>
                    </div>
                  </div>
                  <!-- Actions/By & Save & Info -->
                  <div
                    class="action-menu hidden absolute top-3 right-6 s sm:top-4 bg-white shadow-lg  rounded-t-full rounded-b-full p-1 ">
                    <div class="space-y-1 md:space-y-1.5">
                      <!-- By Btn -->
                      <a
                        class="relative group flex bg-green-50 border transition-all border-green-500 text-green-700 cursor-pointer rounded-full p-1">
                        <!-- Title/Hidden -->
                        <span
                          class="hidden absolute right-7 px-1.5 py-0.5 md:px-2 md:py-1 text-[0.6rem] md:text-xs font-light group-hover:block bg-gray-900 text-gray-100  rounded-full ">سفارش</span>
                        <!-- SVG/Pluse -->
                        <svg class="w-4 h-4">
                          <use href="#pluse"></use>
                        </svg>
                      </a>
                      <!-- Save Btn -->
                      <a
                        class="relative group flex bg-amber-50 border border-amber-500 text-amber-700 cursor-pointer rounded-full p-1">
                        <!-- Title/Hidden -->
                        <span
                          class="hidden absolute right-7 px-1.5 py-0.5 md:px-2 md:py-1 text-[0.6rem] md:text-xs font-light group-hover:block bg-gray-900 text-gray-100  rounded-full ">ذخیره</span>
                        <!-- SVG/Bookmark -->
                        <svg class="w-4 h-4">
                          <use href="#bookmark"></use>
                        </svg>
                      </a>
                      <!-- Info Btn -->
                      <a
                        class="relative group flex bg-blue-50 border border-blue-500 text-blue-700 cursor-pointer rounded-full p-1">
                        <!-- Title/Hidden -->
                        <span
                          class="hidden absolute right-7 px-1.5 py-0.5 md:px-2 md:py-1 text-[0.6rem] md:text-xs font-light group-hover:block bg-gray-900 text-gray-100  rounded-full ">جزئیات</span>
                        <!-- SVG/Info -->
                        <svg class="w-4 h-4">
                          <use href="#information-circle"></use>
                        </svg>
                      </a>
                    </div>
                  </div>
                  <!-- Book/Picture -->
                  <div class="flex justify-center mt-0 sm:mt-2 w-40 h-40 sm:h-56 sm:w-max mx-auto overflow-hidden">
                    <a href="#">
                      <img src="{{ asset('assets/img/books') . "/" . $images[$i] }}" alt="{{ $images[$i] }}" loading="lazy"
                        class="w-full h-full">
                    </a>
                  </div>

                  <!-- Body -->
                  <div class="flex flex-col justify-between gap-3 w-full max-h-full">
                    <!-- Heading -->
                    <div class="px-3 py-1">
                      <h5 class="text-center text-xs md:text-sm font-bold text-gray-600 dark:text-gray-200 line-clamp-2">
                        {{$bookNames[$i]}}
                      </h5>
                    </div>
                    <!-- Footer -->
                    <div
                      class=" px-3 divide-y divide-gray-200 bg-gray-50 border border-gray-100 child:py-1.5 sm:childe:py-3">
                      <div class="flex justify-between text-xs text-gray-500">
                        <span class="">نویسنده: </span>
                        <span class="font-light">{{ $writers[$i] }}</span>
                      </div>
                      <div class="flex justify-between text-xs text-gray-500">
                        <span class="">انتشارات: </span>
                        <span class="font-light">نوین</span>
                      </div>
                      <div class="flex justify-between items-center">
                        <!-- Discount -->
                        <span class="bg-red-500 border border-red-200 text-red-50 px-1 text-xs font-light rounded-2xl ">
                          ۱۰٪
                        </span>
                        <!-- Price -->
                        <div class="flex flex-col">
                          <div>
                            <span
                              class="text-sm  md:text-base font-bold text-gray-800 dark:text-gray-200">{{ $prices[$i] }}</span>
                            <span class="text-xs font-light text-gray-700 dark:text-gray-300">تومان</span>
                          </div>
                          <span
                            class="text-xs md:text-sm  font-light text-gray-500 dark:text-gray-300 line-through mx-auto">۳۰۰,۰۰۰</span>
                        </div>
                      </div>
                    </div>
                  </div>

                </div>
              </div>
            @endfor
          </div>
        </div>
      </div>
    </div>
  </main>
@endsection