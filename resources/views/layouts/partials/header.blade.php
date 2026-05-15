<!-- Header -->
<header>
    <div class="w-full max-w-387.5 mx-auto relative bg-linear-to-b from-blue-500 to-white overflow-hidden z-10">
        <div class="mx-auto px-4 sm:px-6 lg:px-10 py-10 lg:py-20">
            <!-- Grid -->
            <div class="grid grid-cols-3 gap-5">
                <!-- Column -->
                <div class="col-span-3 md:col-span-3 lg:col-span-2 h-max bg-white rounded-2xl p-1 xl:p-4">
                    <div>
                        <!-- Grid -->
                        <div class="grid grid-cols-4 gap-4">
                            <!-- Column -->
                            <div class="">
                                <div class="w-full space-y-3 hidden xl:inline-block bg-white p-3 rounded-2xl">
                                    <h5 class="font-bold text-lg text-gray-700">عملیات</h5>
                                    <div class="space-y-1 divide-y divide-gray-200">
                                        <div class=" bg-whit transition-all py-2 ">
                                            <a href="#" class="flex items-center gap-2">
                                                <img src="{{ asset('assets/img/png/book.png') }}" alt=""
                                                    class="object-cover w-10" loading="lazy">
                                                <span
                                                    class=" text-gray-800 hover:text-blue-500 transition-colors">کتاب‌ها</span>
                                            </a>
                                        </div>
                                        <div class=" bg-whit transition-all py-2 ">
                                            <a href="#" class="flex items-center gap-2">
                                                <img src="{{ asset('assets/img/png/light.png') }}" alt=""
                                                    class="object-cover w-10" loading="lazy">
                                                <span class=" text-gray-800 hover:text-blue-500 transition-colors">آثار
                                                    ماندگار</span>
                                            </a>
                                        </div>
                                        <div class=" bg-whit transition-all py-2 ">
                                            <a href="#" class="flex items-center gap-2">
                                                <img src="{{ asset('assets/img/png/warning_alert.png') }}" alt=""
                                                    class="object-cover w-10" loading="lazy">
                                                <span
                                                    class=" text-gray-800 hover:text-blue-500 transition-colors">اعلامیه</span>
                                            </a>
                                        </div>
                                        <div class=" bg-whit transition-all py-2 ">
                                            <a href="#" class="flex items-center gap-2">
                                                <img src="{{ asset('assets/img/png/library.png') }}" alt=""
                                                    class="object-cover w-10" loading="lazy">
                                                <span
                                                    class=" text-gray-800 hover:text-blue-500 transition-colors">کتابخانه</span>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- Column -->
                            <div class="col-span-4 xl:col-span-3">
                                <div class="h-full rounded-2xl p-3 pt-0 space-y-4">
                                    <!-- Title -->
                                    <div class="relative flex justify-between items-center">
                                        <a class="inline-block xl:hidden bg-blue-600 transition-transform rounded-2xl text-white cursor-pointer"
                                            id="header-menu-btn">
                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="24"
                                                height="24" fill="currentColor">
                                                <path d="M12 16L18 10L16.59 8.59L12 13.17L7.41 8.59L6 10L12 16Z" />
                                            </svg>
                                        </a>
                                        <h5 class="relative text-lg font-bold text-gray-800">
                                            <span>
                                                جدیدترین آثار
                                            </span>
                                        </h5>
                                        <a href="#" class="flex items-center gap-1 text-xs sm:text-sm text-gray-500">
                                            <span>مشاهده همه</span>
                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="10"
                                                height="10" fill="currentColor">
                                                <path
                                                    d="M12 20L13.41 18.59L7.83 13H20V11H7.83L13.41 5.41L12 4L4 12L12 20Z">
                                                </path>
                                            </svg>
                                        </a>
                                        <!-- Menu Links -->
                                        <div class="absolute top-8 max-w-sm min-w-50 hidden xl:hidden"
                                            id="header-menu-links">
                                            <div class="bg-white border border-gray-200 rounded-2xl shadow-lg">
                                                <ul class="space-y-3 p-4 divide-y divide-gray-200">
                                                    <li>
                                                        <a href="#"
                                                            class="flex items-center gap-2 transition-colors hover:text-blue-600 py-1 px-2">
                                                            <img src="{{ asset('assets/img/png/book.png') }}" alt=""
                                                                class="size-8" loading="lazy">
                                                            <span>کتاب‌ها</span>
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="#"
                                                            class="flex items-center gap-2 transition-colors hover:text-blue-600 py-1 px-2">
                                                            <img src="{{ asset('assets/img/png/light.png') }}" alt=""
                                                                class="size-8" loading="lazy">
                                                            <span>آثار ماندگار</span>
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="#"
                                                            class="flex items-center gap-2 transition-colors hover:text-blue-600 py-1 px-2">
                                                            <img src="{{ asset('assets/img/png/warning_alert.png') }}"
                                                                alt="" class="size-8" loading="lazy">
                                                            <span>اعلامیه‌ها</span>
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="#"
                                                            class="flex items-center gap-2 transition-colors hover:text-blue-600 py-1 px-2">
                                                            <img src="{{ asset('assets/img/png/library.png') }}" alt=""
                                                                class="size-8" loading="lazy">
                                                            <span>کتابخانه</span>
                                                        </a>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- Grid -->
                                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-y-4 sm:gap-2">
                                        <!-- Column -->
                                        <div class="">
                                            <div class="max-w-37.5 mx-auto">
                                                <div
                                                    class="flex flex-col rounded-md overflow-hidden border border-gray-300 bg-white">
                                                    <div class="">
                                                        <a href="#">
                                                            <img src="{{ asset('assets/img/books/بلادونا.png') }}"
                                                                alt="" class="min-h-52 max-h-52 w-full" loading="lazy">
                                                        </a>
                                                    </div>
                                                    <div class="px-2 py-2 text-center">
                                                        <span
                                                            class="block text-gray-800 font-bold text-xs">بلادونا</span>
                                                        <span class="text-xs text-gray-500">
                                                            <span>نویسنده: </span>
                                                            <span>میلاد عظیمی</span>
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- Column -->
                                        <div class="">
                                            <div class="max-w-37.5 mx-auto">
                                                <div
                                                    class="flex flex-col rounded-md overflow-hidden border border-gray-300 bg-white">
                                                    <div class="">
                                                        <a href="#">
                                                            <img src="{{ asset('assets/img/books/سمفونی_مردگان.png') }}"
                                                                alt="" class="min-h-52 max-h-52 w-full" loading="lazy">
                                                        </a>
                                                    </div>
                                                    <div class="px-2 py-2 text-center">
                                                        <span class="block text-gray-800 font-bold text-xs">سمفونی
                                                            مردگان</span>
                                                        <span class="text-xs text-gray-500">
                                                            <span>نویسنده: </span>
                                                            <span>میلاد عظیمی</span>
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- Column -->
                                        <div class="">
                                            <div class="max-w-37.5 mx-auto">
                                                <div
                                                    class="flex flex-col rounded-md overflow-hidden border border-gray-300 bg-white">
                                                    <div class="">
                                                        <a href="#">
                                                            <img src="{{ asset('assets/img/books/ناطور_دشت.png') }}"
                                                                alt="" class="min-h-52 max-h-52 w-full" loading="lazy">
                                                        </a>
                                                    </div>
                                                    <div class="px-2 py-2 text-center">
                                                        <span class="block text-gray-800 font-bold text-xs">ناطور
                                                            دشت</span>
                                                        <span class="text-xs text-gray-500">
                                                            <span>نویسنده: </span>
                                                            <span>میلاد عظیمی</span>
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- Column -->
                                        <div class="">
                                            <div class="max-w-37.5 mx-auto">
                                                <div
                                                    class="flex flex-col rounded-md overflow-hidden border border-gray-300 bg-white">
                                                    <div class="">
                                                        <a href="#">
                                                            <img src="{{ asset('assets/img/books/راز_داوینچی.png') }}"
                                                                alt="" class="min-h-52 max-h-52 w-full" loading="lazy">
                                                        </a>
                                                    </div>
                                                    <div class="px-2 py-2 text-center">
                                                        <span class="block text-gray-800 font-bold text-xs">راز
                                                            داوینچی</span>
                                                        <span class="text-xs text-gray-500">
                                                            <span>نویسنده: </span>
                                                            <span>میلاد عظیمی</span>
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Column -->
                <div class="col-span-3 md:col-span-3 lg:col-span-1">
                    <div class="bg-white rounded-2xl p-4 ">
                        <div>
                            <h5 class="text-blue-600 text-lg font-bold">جستجو</h5>
                        </div>
                        <form action="" class="p-4 space-y-3">
                            <div class="flex flex-col gap-2">
                                <label for="" class="text-xs text-gray-500">کتاب</label>
                                <input type="text"
                                    class="py-2.5 px-3 text-xs border border-gray-200 rounded-lg focus:outline-1 focus:outline-blue-300 text-gray-700"
                                    placeholder="نام کتاب را وارد کنید...">
                            </div>
                            <div class="flex flex-col gap-2">
                                <label for="" class="text-xs text-gray-500">نویسنده</label>
                                <input type="text"
                                    class="py-2.5 px-3 text-xs border border-gray-200 rounded-lg focus:outline-1 focus:outline-blue-300 text-gray-700"
                                    placeholder="نام نویسنده را وارد کنید...">
                            </div>
                            <div class="flex flex-col gap-2">
                                <label for="" class="text-xs text-gray-500">تاریخ انتشار</label>
                                <input type="date"
                                    class="w-full py-2.5 px-3 text-xs border border-gray-200 rounded-lg focus:outline-1 focus:outline-blue-300 text-gray-700">
                            </div>
                            <button
                                class="mx-auto w-full rounded-lg py-1 px-2 bg-blue-600 text-blue-50 shadow-lg cursor-pointer transition-shadow duration-300 hover:shadow-lg hover:shadow-blue-600/50">ثبت</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Circles -->
        <div class="absolute -top-8 -z-10 w-15 h-15 md:w-20 md:h-20 bg-blue-50/50 rounded-full"></div>
        <div class="absolute top-10 -z-10 w-30 h-30 md:w-40 md:h-40 bg-blue-400/50 rounded-full"></div>
        <!-- <div class="absolute -bottom-10 left-0 -z-10 w-30 h-30 md:w-40 md:h-40 bg-blue-200 rounded-full"></div>
            <div class="absolute bottom-20 left-40 -z-10 w-15 h-15 md:w-20 md:h-20 bg-blue-200 rounded-full"></div> -->


    </div>
</header>