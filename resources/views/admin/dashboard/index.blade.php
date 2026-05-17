@extends('layouts.admin.app')
@section('title', 'ادمین')

@section('content')
    <!-- Main -->
    <main class="">
        <!-- Container -->
        <div class="w-full max-w-387.5 mx-auto px-2 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center gap-x-2 my-5 rounded-md">

                <div class="flex items-center gap-x-2">
                    <!-- Bars 3 -->
                    <div class="flex lg:hidden rounded-md cursor-pointer text-zinc-700" id="open-admin-menu">
                        <svg class="w-5 h-5">
                            <use href="#bars-3"></use>
                        </svg>
                    </div>
                    <div class="text-xs text-zinc-700">
                        <a href="{{ route('home') }}" class="flex items-center gap-x-1">
                            <svg class="w-4 h-4">
                                <use href="#chevron-left"></use>
                            </svg>
                            صفحه اصلی</a>
                    </div>
                </div>
                <!-- Date -->
                <div class="text-xs text-zinc-700">
                    <span>پنج‌شنبه</span>
                    <span>|</span>
                    <span>۱۴۰۴/۰۲/۲۷</span>
                </div>
                <!-- Admin Menu -->
                <div class="fixed top-0 -right-56 bottom-0 w-56 z-20 p-3 duration-300 bg-white overflow-y-auto scroll-none"
                    id="admin-menu">
                    <!-- Header -->
                    <div class="flex items-center justify-between pb-4 mb-5 border-b border-gray-200">
                        <h3>ادمین</h3>
                        <!-- X Mark -->
                        <div class="cursor-pointer" id="close-admin-menu-btn">
                            <svg class="w-5 h-5">
                                <use href="#x-mark"></use>
                            </svg>
                        </div>
                    </div>
                    <!-- Body -->
                    <div class="">
                        <!-- Menu -->
                        <ul class="space-y-2">
                            <!-- Users -->
                            <li class="py-2 px-2 bg-zinc-100 text-zinc-500 border border-zinc-300 rounded-2xl">
                                <a
                                    class="user-submenu-toggle flex items-center justify-between  text-sm font-medium cursor-pointer">
                                    <span class="flex items-center gap-x-1">
                                        <!-- Pluse -->
                                        <svg class="w-4 h-4">
                                            <use href="#user"></use>
                                        </svg>
                                        <span>کاربران</span>

                                    </span>
                                    <!-- Chevron Left -->
                                    <div>
                                        <svg class="w-5 h-5">
                                            <use href="#chevron-left"></use>
                                        </svg>
                                    </div>
                                </a>
                                <!-- User Submenu -->
                                <ul class=" user-submenu hidden my-2 space-y-2 text-xs child:pr-5">
                                    <li>
                                        <a class="flex items-center gap-x-1 cursor-pointer">
                                            <svg class="w-3 h-3">
                                                <use href="#minus"></use>
                                            </svg>
                                            <span>کاربران</span>
                                        </a>
                                    </li>
                                    <li>
                                        <a class="flex items-center gap-x-1 cursor-pointer">
                                            <svg class="w-3 h-3">
                                                <use href="#minus"></use>
                                            </svg>
                                            <span>افزودن کاربر جدید</span>
                                        </a>
                                    </li>
                                    <li>
                                        <a class="flex items-center gap-x-1 cursor-pointer">
                                            <svg class="w-3 h-3">
                                                <use href="#minus"></use>
                                            </svg>
                                            <span>نمایش کاربران</span>
                                        </a>
                                    </li>
                                </ul>
                            </li>
                            <!-- Books -->
                            <li class="py-2 px-2 bg-zinc-100 text-zinc-500 border border-zinc-300 rounded-2xl">
                                <a
                                    class="book-submenu-toggle flex items-center justify-between text-sm font-medium cursor-pointer">
                                    <span class="flex items-center gap-x-1">
                                        <!-- Pluse -->
                                        <svg class="w-4 h-4">
                                            <use href="#bookshelf"></use>
                                        </svg>
                                        <span>‌کتاب‌ها</span>

                                    </span>
                                    <!-- Chevron Left -->
                                    <svg class="w-5 h-5">
                                        <use href="#chevron-left"></use>
                                    </svg>
                                </a>
                                <!-- ‌Book Submenu -->
                                <ul class="book-submenu hidden my-2 space-y-2 text-xs child:pr-5">
                                    <li>
                                        <a class="flex items-center gap-x-1 cursor-pointer">
                                            <svg class="w-3 h-3">
                                                <use href="#minus"></use>
                                            </svg>
                                            <span>کتاب‌ها</span>
                                        </a>
                                    </li>
                                    <li>
                                        <a class="show-add-book-btn flex items-center gap-x-1 cursor-pointer">
                                            <svg class="w-3 h-3">
                                                <use href="#minus"></use>
                                            </svg>
                                            <span>افزودن کتاب جدید</span>
                                        </a>
                                    </li>
                                    <li>
                                        <a class="flex items-center gap-x-1 cursor-pointer">
                                            <svg class="w-3 h-3">
                                                <use href="#minus"></use>
                                            </svg>
                                            <span>سفارشات ثبت شده</span>
                                        </a>
                                    </li>
                                    <li>
                                        <a class="flex items-center gap-x-1 cursor-pointer">
                                            <svg class="w-3 h-3">
                                                <use href="#minus"></use>
                                            </svg>
                                            <span>سفارشات لغو شده</span>
                                        </a>
                                    </li>
                                </ul>
                            </li>
                            <!-- Comments -->
                            <li class="py-2 px-2 bg-zinc-100 text-zinc-500 border border-zinc-300 rounded-2xl">
                                <a class="flex items-center justify-between text-sm font-medium cursor-pointer"
                                    id="book-submenu-toggle">
                                    <span class="flex items-center gap-x-1">
                                        <!-- Pluse -->
                                        <svg class="w-4 h-4">
                                            <use href="#chat-bubble-left-ellipsis"></use>
                                        </svg>
                                        <span>نظرات</span>

                                    </span>
                                    <!-- Chevron Left -->
                                    <svg class="w-5 h-5">
                                        <use href="#chevron-left"></use>
                                    </svg>
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
            <!-- Grid -->
            <div class="grid grid-cols-2 lg:grid-cols-12 gap-5">
                <!-- Column -->
                <div class="hidden lg:inline-block lg:col-span-2 bg-white rounded-2xl">
                    <ul class="space-y-2">
                        <!-- Users -->
                        <li class="py-2 px-2 bg-zinc-100 text-zinc-500 border border-zinc-300 rounded-2xl">
                            <a
                                class="user-submenu-toggle flex items-center justify-between  text-sm font-medium cursor-pointer">
                                <span class="flex items-center gap-x-1">
                                    <!-- Pluse -->
                                    <svg class="w-4 h-4">
                                        <use href="#user"></use>
                                    </svg>
                                    <span>کاربران</span>

                                </span>
                                <!-- Chevron Left -->
                                <div>
                                    <svg class="w-5 h-5">
                                        <use href="#chevron-left"></use>
                                    </svg>
                                </div>
                            </a>
                            <!-- User Submenu -->
                            <ul class=" user-submenu hidden my-2 space-y-2 text-xs child:pr-5">
                                <li>
                                    <a class="flex items-center gap-x-1 cursor-pointer">
                                        <svg class="w-3 h-3">
                                            <use href="#minus"></use>
                                        </svg>
                                        <span>کاربران</span>
                                    </a>
                                </li>
                                <li>
                                    <a class="flex items-center gap-x-1 cursor-pointer">
                                        <svg class="w-3 h-3">
                                            <use href="#minus"></use>
                                        </svg>
                                        <span>افزودن کاربر جدید</span>
                                    </a>
                                </li>
                                <li>
                                    <a class="flex items-center gap-x-1 cursor-pointer">
                                        <svg class="w-3 h-3">
                                            <use href="#minus"></use>
                                        </svg>
                                        <span>نمایش کاربران</span>
                                    </a>
                                </li>
                            </ul>
                        </li>
                        <!-- Books -->
                        <li class="py-2 px-2 bg-zinc-100 text-zinc-500 border border-zinc-300 rounded-2xl">
                            <a
                                class="book-submenu-toggle flex items-center justify-between text-sm font-medium cursor-pointer">
                                <span class="flex items-center gap-x-1">
                                    <!-- Pluse -->
                                    <svg class="w-4 h-4">
                                        <use href="#bookshelf"></use>
                                    </svg>
                                    <span>‌کتاب‌ها</span>

                                </span>
                                <!-- Chevron Left -->
                                <svg class="w-5 h-5">
                                    <use href="#chevron-left"></use>
                                </svg>
                            </a>
                            <!-- ‌Book Submenu -->
                            <ul class="book-submenu hidden my-2 space-y-2 text-xs child:pr-5">
                                <li>
                                    <a class="flex items-center gap-x-1 cursor-pointer">
                                        <svg class="w-3 h-3">
                                            <use href="#minus"></use>
                                        </svg>
                                        <span>کتاب‌ها</span>
                                    </a>
                                </li>
                                <li>
                                    <a class="show-add-book-btn flex items-center gap-x-1 cursor-pointer">
                                        <svg class="w-3 h-3">
                                            <use href="#minus"></use>
                                        </svg>
                                        <span>افزودن کتاب جدید</span>
                                    </a>
                                </li>
                                <li>
                                    <a class="flex items-center gap-x-1 cursor-pointer">
                                        <svg class="w-3 h-3">
                                            <use href="#minus"></use>
                                        </svg>
                                        <span>سفارشات ثبت شده</span>
                                    </a>
                                </li>
                                <li>
                                    <a class="flex items-center gap-x-1 cursor-pointer">
                                        <svg class="w-3 h-3">
                                            <use href="#minus"></use>
                                        </svg>
                                        <span>سفارشات لغو شده</span>
                                    </a>
                                </li>
                            </ul>
                        </li>
                        <!-- Comments -->
                        <li class="py-2 px-2 bg-zinc-100 text-zinc-500 border border-zinc-300 rounded-2xl">
                            <a class="flex items-center justify-between text-sm font-medium cursor-pointer"
                                id="book-submenu-toggle">
                                <span class="flex items-center gap-x-1">
                                    <!-- Pluse -->
                                    <svg class="w-4 h-4">
                                        <use href="#chat-bubble-left-ellipsis"></use>
                                    </svg>
                                    <span>نظرات</span>

                                </span>
                                <!-- Chevron Left -->
                                <svg class="w-5 h-5">
                                    <use href="#chevron-left"></use>
                                </svg>
                            </a>
                        </li>
                    </ul>
                </div>
                <!-- Column -->
                <div class="col-span-10 space-y-4">
                    <div
                        class="grid grid-cols-2 md:grid-cols-4 gap-2 md:gap-5 child:p-5 child:rounded-md child:flex child:flex-col child:items-center child:justify-center">
                        <div class="text-blue-500 bg-blue-50 border border-blue-300">
                            <span class="font-bold text-lg md:text-2xl lg:text-3xl">{{$users ?? "۰"}}</span>
                            <span class="font-light text-xs">کاربران ثبت‌نام شده</span>
                        </div>
                        <div class="text-purple-500 bg-purple-50 border border-purple-300">
                            <span class="font-bold text-lg md:text-2xl lg:text-3xl">{{ $books ?? "۰" }}</span>
                            <span class="font-light text-xs">کتاب‌های ثبت شده</span>
                        </div>
                        <div class="text-emerald-500 bg-emerald-50 border border-emerald-300">
                            <span class="font-bold text-lg md:text-2xl lg:text-3xl">{{ $orders ?? "۰" }}</span>
                            <span class="font-light text-xs">سفارش‌های ثبت شده</span>
                        </div>
                        <div class="text-amber-500 bg-amber-50 border border-amber-300">
                            <span class="font-bold text-lg md:text-2xl lg:text-3xl">{{ $comments ?? "۰" }}</span>
                            <span class="font-light text-xs">دیدگاه‌های ثبت شده</span>
                        </div>
                    </div>

                </div>
            </div>
        </div>

        <!-- Add Book Card -->
        <div class="add-book-card add-book-card--visible" id="add-book-card">
            <div class="relative w-full h-max max-w-200 p-4 md:p-5 mx-4 space-y-5 overflow-y-auto scroll-none shadow rounded-2xl bg-white dark:bg-zinc-700"
                id="add-book-card--box">
                <!-- Heading -->
                <div class="flex justify-between items-center text-zinc-700 dark:text-white">
                    <h2 class="text-lg font-bold">افزودن کتاب</h2>
                    <div class="rounded-md bg-zinc-100 dark:bg-zinc-500" id="close-book-card-btn" title="بستن">
                        <svg class="w-5 h-5">
                            <use href="#x-mark"></use>
                        </svg>
                    </div>
                </div>
                <!-- Body -->
                <div class="space-y-4">
                    <ul class="mr-4 md:mr-5 space-y-0.5 text-zinc-500 text-xs font-light list-disc">
                        <li>از نوشتن کلمات انگیسی خودداری کنید.</li>
                        <li>تمام اطلاعات را به درستی وارد کنید.</li>
                        <li>حجم تصاویر نباید بیشتر از ۳ مگابایت باشند.</li>
                    </ul>
                    <!-- Form -->
                    <form action="{{ route('admin.book.store') }}" method="post" enctype="multipart/form-data">
                        @csrf
                        <!-- Grid -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 md:gap-5 grow">
                            <!-- Title -->
                            <div class="flex flex-col gap-y-1 text-xs text-zinc-500 font-light">
                                <label for="title">عنوان کتاب</label>
                                <input type="text" name="title" id="title"
                                    class="h-8 px-3 focus:outline-1 focus:outline-blue-500  border border-zinc-200 rounded-md"
                                    required>
                            </div>
                            <!-- Author -->
                            <div class="flex flex-col gap-y-1 text-xs text-zinc-500 font-light">
                                <label for="author">نویسنده</label>
                                <input type="text" name="author" id="author"
                                    class="h-8 px-3 focus:outline-1 focus:outline-blue-500  border border-zinc-200 rounded-md"
                                    required>
                            </div>
                            <!-- ISBN -->
                            <div class="flex flex-col gap-y-1 text-xs text-zinc-500 font-light">
                                <label for="isbn">شابک</label>
                                <input type="text" name="isbn" id="isbn"
                                    class="h-8 px-3 focus:outline-1 focus:outline-blue-500  border border-zinc-200 rounded-md"
                                    required>
                            </div>
                            <!-- Price -->
                            <div class="flex flex-col gap-y-1 text-xs text-zinc-500 font-light">
                                <label for="price">قیمت</label>
                                <input type="number" name="price" id="price"
                                    class="h-8 px-3 focus:outline-1 focus:outline-blue-500  border border-zinc-200 rounded-md"
                                    required>
                            </div>
                            <!-- Stock -->
                            <div class="flex flex-col gap-y-1 text-xs text-zinc-500 font-light">
                                <label for="stock">تعداد موجودی</label>
                                <input type="number" name="stock" id="stock"
                                    class="h-8 px-3 focus:outline-1 focus:outline-blue-500  border border-zinc-200 rounded-md"
                                    required>
                            </div>
                            <!-- Description -->
                            <div class="flex flex-col gap-y-1 text-xs text-zinc-500 font-light">
                                <label for="price">توضیحات</label>
                                <textarea name="description" id="description"
                                    class="h-8 py-2 px-3 focus:outline-1 focus:outline-blue-500  border border-zinc-200 rounded-md"
                                    required></textarea>
                            </div>
                        </div>

                        <div class="flex items-center justify-between gap-x-3 mt-4">
                            <!-- Pictuer -->
                            <div class="flex items-center">
                                <label for="picture"
                                    class="flex items-center gap-x-1 py-2 px-2 rounded-md cursor-pointer text-zinc-700 border border-zinc-200 text-xs">
                                    <svg class="w-5 h-5">
                                        <use href="#photo"></use>
                                    </svg>
                                    بارگذاری تصویر</label>
                                <input type="file" name="picture" id="picture" class="hidden" required>
                            </div>
                            <!-- Submit -->
                            <button type="submit"
                                class="rounded-md py-2 px-2 cursor-pointer bg-blue-500 text-white text-sm">
                                ثبت اطلاعات
                            </button>

                        </div>
                    </form>
                </div>

                <!-- Error Box -->
                <div class="error-box">
                    <div class="flex items-center justify-center w-full h-full p-4">
                        <div class="w-full max-w-150 py-4 px-5 space-y-4  rounded-2xl bg-white ">
                            <!-- Title -->
                            <div class="flex items-center justify-between">
                                <h3 class="flex items-center gap-x-2 font-bold text-sm md:text-lg">
                                    <span class="text-amber-500">
                                        <svg class="w-5 h-5">
                                            <use href="#exclamation-triangle"></use>
                                        </svg>
                                    </span>
                                    <span class="text-zinc-700"> عملیات با خطا مواجه شد</span>
                                </h3>
                                <!-- Return -->
                                <div class="flex text-xs cursor-pointer">
                                    <span>بازگشت</span>
                                    <svg class="w-4 h-4">
                                        <use href="#chevron-left"></use>
                                    </svg>
                                </div>
                            </div>
                            <!--Error List -->
                            <ul
                                class="p-3 space-y-1 text-xs rounded-2xl text-red-400 bg-red-50 border border-red-300">
                                <li class="flex items-center gap-x-1 ">
                                    <svg class="w-3 h-3">
                                        <use href="#information-circle"></use>
                                    </svg>
                                    <span> عنوان کتاب نمی تواند خالی باشد</span>
                                </li>
                                 <li class="flex items-center gap-x-1 ">
                                    <svg class="w-3 h-3">
                                        <use href="#information-circle"></use>
                                    </svg>
                                    <span> عنوان کتاب نمی تواند خالی باشد</span>
                                </li>
                            </ul>
                        </div>

                    </div>
                </div>
            </div>
        </div>
        <!-- Overlay -->
        <div class="overlay overlay--visible"></div>
    </main>
@endsection