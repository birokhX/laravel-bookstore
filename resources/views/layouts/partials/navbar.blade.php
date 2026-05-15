<!-- Navbar -->
<nav>
    <div class="w-full max-w-387.5 mx-auto px-2 sm:px-6 lg:px-8 bg-white">
        <div class="relative flex justify-between items-center py-4 space-x-2 lg:space-x-0">
            <!-- Logo and Hamberger -->
            <div class="flex items-center lg:hidden space-x-2">
                <!-- Hamberger Button -->
                <a href="#" class="lg:hidden flex text-blue-500" id="mobile-menu-button">
                    <svg class="w-5 h-5">
                        <use href="#bars-3"></use>
                    </svg>
                </a>
                <!-- Brand -->

            </div>
            <div class="">
                <a href="{{ route('home') }}"
                    class="text-xl sm:text-xl md:text-2xl text-gray-800 font-bold text-nowrap">
                    بوکاپ</a>
            </div>
            <!-- Center Links -->
            <div class="hidden lg:flex space-x-4 py-1 px-1">
                <a href="{{ route('home') }}"
                    class="flex items-center gap-2 px-4 py-2 text-sm text-gray-600 dark:text-gray-200 transition-all duration-300 rounded-full hover:shadow-lg hover:shadow-blue-500/30 hover:bg-blue-600 hover:text-blue-50 hover:outline-1 hover:outline-blue-500 hover:outline-offset-2 font-light hover:-translate-y-1">
                    <svg class="w-4 h-4">
                        <use href="#home"></use>
                    </svg>
                    <span>خانه</span>
                </a>
                <a href="#"
                    class="flex items-center gap-2 px-4 py-2 text-sm text-gray-600 dark:text-gray-200 transition-all duration-300 rounded-full hover:shadow-lg hover:shadow-blue-500/30 hover:bg-blue-600 hover:text-blue-50 hover:outline-1 hover:outline-blue-500 hover:outline-offset-2 font-light hover:-translate-y-1">
                    <svg class="w-4 h-4">
                        <use href="#user"></use>
                    </svg>
                    <span>درباره‌ما</span></a>
                <a href="#"
                    class="flex items-center gap-2 px-4 py-2 text-sm text-gray-600 dark:text-gray-200 transition-all duration-300 rounded-full hover:shadow-lg hover:shadow-blue-500/30 hover:bg-blue-600 hover:text-blue-50 hover:outline-1 hover:outline-blue-500 hover:outline-offset-2 font-light hover:-translate-y-1">
                    <svg class="w-4 h-4">
                        <use href="#chart-bar"></use>
                    </svg>
                    <span>وبلاگ</span>
                </a>
                <a href="#"
                    class="flex items-center gap-2 px-4 py-2 text-sm text-gray-600 dark:text-gray-200 transition-all duration-300 rounded-full hover:shadow-lg hover:shadow-blue-500/30 hover:bg-blue-600 hover:text-blue-50 hover:outline-1 hover:outline-blue-500 hover:outline-offset-2 font-light hover:-translate-y-1">
                    <svg class="w-4 h-4">
                        <use href="#envelope"></use>
                    </svg>
                    <span>تماس باما</span>
                </a>
            </div>
            <div class="flex items-center gap-2">

                <!-- Signup-Login Buttons -->
                @auth
                    <div class="relative bg-white p-1 shadow rounded-full divide-blue-100">
                        <div class="flex items-center divide-x divide-blue-100">
                            <!-- User -->
                            <a class="cursor-pointer text-blue-500 py-1 px-3" id="show-auth-menu">
                                <svg class="w-5 h-5">
                                    <use href="#user-circle"></use>
                                </svg>
                            </a>
                            <!-- Store Icon -->
                            <a class="cursor-pointer py-1 px-3 text-blue-500" id="shopping-cart-menu-button">
                                <svg class="w-5 h-5">
                                    <use href="#shopping-cart"></use>
                                </svg>
                            </a>
                        </div>
                        <!-- Auth Menu -->
                        <div class="hidden absolute left-0 top-12 z-20 w-70 bg-white rounded-2xl shadow" id="auth-menu">
                            <ul class="p-4 divide-y divide-gray-200 space-y-3">
                                <li class="flex items-center pb-3">
                                    <a href="{{ route('dashboard') }}"
                                        class="w-full flex justify-between text-sm text-zinc-600">
                                        <span class="font-bold">حساب کاربری</span>
                                        <!-- Svg -->
                                        <svg class="w-4 h-4">
                                            <use href="#chevron-left"></use>
                                        </svg>
                                    </a>
                                </li>
                                <li class="flex items-center pb-3">
                                    <a href="#" class="flex gap-4 w-full text-sm text-gray-500">
                                        <!-- Svg -->
                                        <svg class="w-4 h-4">
                                            <use href="#shopping-bag"></use>
                                        </svg> <span>سفارش‌ها</span>
                                    </a>
                                </li>
                            </ul>
                        </div>
                        <!-- Store Menu -->
                        <div class="hidden absolute left-0 top-12 z-20 w-80 p-4 bg-white divide-y divide-gray-200 rounded-2xl shadow"
                            id="cart-menu">
                            <div class="">
                                <!-- Heading -->
                                <div class="flex justify-between items-center">
                                    <span class="text-xs text-gray-400"><span>۲</span> مورد</span>
                                    <a href="#" class="flex items-center text-xs text-amber-300">
                                        <span>مشاهده سبد خرید</span>
                                        <!-- Svg -->
                                        <svg class="w-4 h-4">
                                            <use href="#chevron-left"></use>
                                        </svg>
                                    </a>
                                </div>
                                <!-- Body -->
                                <div class=" divide-y divide-gray-200">
                                    <!-- Product -->
                                    <div class="flex gap-4 py-5">
                                        <!-- Picture -->
                                        <div class="w-1/3 max-w-32 h-32 rounded-xl overflow-hidden shadow-lg">
                                            <a href="#">
                                                <img src="{{ asset('assets/img/books/ماهی_سیاه_کوچولو.png') }}" alt=""
                                                    class="w-full h-full">
                                            </a>
                                        </div>
                                        <div class="space-y-6">
                                            <!-- Heding -->
                                            <div class="flex flex-col">
                                                <h1 class="text-md font-light">ماهی سیاه کوچولو</h1>
                                                <span class="text-xs text-gray-400 font-light">نویسنده: نیما
                                                    ملادی</span>
                                            </div>

                                            <!-- Price -->
                                            <div>
                                                <div class="text-xs text-teal-600">
                                                    <span>۱۴۰,۰۰۰</span>
                                                    <span>تومان تخفیف</span>
                                                </div>
                                                <div class="text-zinc-700">
                                                    <span class="font-bold text-lg">
                                                        ۱۷۵,۰۰۰
                                                    </span>
                                                    <span class="font-light text-sm">تومان</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- Product -->
                                    <div class="flex gap-4 py-5">
                                        <!-- Picture -->
                                        <div class="w-1/3 max-w-32 h-32 rounded-xl overflow-hidden shadow-lg">
                                            <a href="#">
                                                <img src="{{ asset('assets/img/books/ناطور_دشت.png') }}" alt=""
                                                    class="w-full h-full">
                                            </a>
                                        </div>
                                        <div class="space-y-6">
                                            <!-- Heding -->
                                            <div class="flex flex-col">
                                                <h1 class="text-md font-light">ناطور دشت</h1>
                                                <span class="text-xs text-gray-400 font-light">نویسنده: نیما
                                                    ملادی</span>
                                            </div>

                                            <!-- Price -->
                                            <div>
                                                <div class="text-xs text-teal-600">
                                                    <span>۱۴۰,۰۰۰</span>
                                                    <span>تومان تخفیف</span>
                                                </div>
                                                <div class="text-zinc-700">
                                                    <span class="font-bold text-lg">
                                                        ۱۷۵,۰۰۰
                                                    </span>
                                                    <span class="font-light text-sm">تومان</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- Footer -->
                                    <div class="flex items-center justify-between mt-4">
                                        <div>
                                            <span class="text-xs text-gray-300 font-light">مبلغ قابل پرداخت</span>
                                            <div>
                                                <span class="text-lg font-bold text-zinc-700">۳۵۰,۰۰۰</span>
                                                <span class="text-sm text-zinc-500 font-light">تومان</span>
                                            </div>
                                        </div>
                                        <div>
                                            <a href="#" class=" bg-teal-600 text-white py-2 px-3 font-light rounded-lg">ثبت
                                                سفارش</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @else
                    <div class="hidden lg:flex">
                        <a href="{{ route('login') }}" class="flex items-center gap-2 text-sm px-4 py-2 text-blue-500">
                            <!-- Svg -->
                            <svg class="w-5 h-5">
                                <use href="#arrow-right-start-on-rectangle"></use>
                            </svg>
                            <span>ورود</span></a>
                        <a href="{{ route('register') }}"
                            class="flex items-center gap-2 text-sm px-4 py-2 rounded-full bg-blue-500 text-blue-50">
                            <!-- Svg -->
                            <svg class="w-5 h-5">
                                <use href="#user-pluse"></use>
                            </svg>
                            <span>ثبت‌نام</span></a>
                    </div>
                @endauth
                <!-- Mode -->
                <!-- <a href="#" class="bg-gray-900 rounded-full p-1 text-gray-100" id="theme-change-button">
                    <svg class="w-3 h-3">
                        <use href="#sun"></use>
                    </svg>
                    <svg class="w-3 h-3">
                        <use href="#moon"></use>
                    </svg>
                </a> -->

            </div>
            <!-- Mobile -->
            <div class="hidden lg:hidden absolute top-16 right-0 w-2/3 sm:w-2/5 p-4 z-50 shadow-lg shadow-blue-200/35 bg-white dark:bg-gray-900 dark:border-gray-600 dark:shadow-gray-700/35 border border-blue-100 overflow-hidden rounded-2xl space-y-3"
                id="menu-mobile">
                <!-- <div>
                        <a href="#" class="text-xl sm:text-xl md:text-2xl text-blue-500 font-bold text-nowrap">برند
                            سایت</a>

                    </div> -->
                <div class="space-y-3">
                    <a href="{{ route('home') }}"
                        class="flex items-center gap-2 px-4 py-2 text-sm text-gray-600 dark:text-gray-200 transition-all duration-300 rounded-full hover:shadow-lg hover:shadow-blue-500/30 hover:bg-blue-600 hover:text-blue-50 hover:outline-1 hover:outline-blue-500 hover:outline-offset-2 font-light hover:-translate-y-1">
                        <!-- Svg -->
                        <svg class="w-4 h-4">
                            <use href="#home"></use>
                        </svg>
                        <span>خانه</span>
                    </a>
                    <a href="#"
                        class="flex items-center gap-2 px-4 py-2 text-sm text-gray-600 dark:text-gray-200 transition-all duration-300 rounded-full hover:shadow-lg hover:shadow-blue-500/30 hover:bg-blue-600 hover:text-blue-50 hover:outline-1 hover:outline-blue-500 hover:outline-offset-2 font-light hover:-translate-y-1">
                        <svg class="w-4 h-4">
                            <use href="#user"></use>
                        </svg>
                        <span>درباره‌ما</span></a>
                    <a href="#"
                        class="flex items-center gap-2 px-4 py-2 text-sm text-gray-600 dark:text-gray-200 transition-all duration-300 rounded-full hover:shadow-lg hover:shadow-blue-500/30 hover:bg-blue-600 hover:text-blue-50 hover:outline-1 hover:outline-blue-500 hover:outline-offset-2 font-light hover:-translate-y-1">
                        <svg class="w-4 h-4">
                            <use href="#chart-bar"></use>
                        </svg>
                        <span>وبلاگ</span>
                    </a>
                    <a href="#"
                        class="flex items-center gap-2 px-4 py-2 text-sm text-gray-600 dark:text-gray-200 transition-all duration-300 rounded-full hover:shadow-lg hover:shadow-blue-500/30 hover:bg-blue-600 hover:text-blue-50 hover:outline-1 hover:outline-blue-500 hover:outline-offset-2 font-light hover:-translate-y-1">
                        <svg class="w-4 h-4">
                            <use href="#envelope"></use>
                        </svg>
                        <span>تماس باما</span>
                    </a>
                </div>

                <div class="space-x-3 bg-blue-50 p-1 rounded-2xl">
                    <a href="{{ route('login') }}" class="flex items-center gap-2 text-sm px-4 py-2 text-blue-500">
                        <svg class="w-4 h-4">
                            <use href="#arrow-right-start-on-rectangle"></use>
                        </svg>
                        <span>ورود</span></a>
                    <a href="{{ route('register') }}"
                        class="flex items-center gap-2 text-sm px-4 py-2 rounded-2xl bg-blue-500 text-blue-50">
                        <svg class="w-4 h-4">
                            <use href="#user-pluse"></use>
                        </svg>
                        <span>ثبت‌نام</span></a>
                </div>
            </div>
        </div>
    </div>
</nav>