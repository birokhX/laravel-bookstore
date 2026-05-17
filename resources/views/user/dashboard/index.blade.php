@extends('layouts.app')
@section('title', 'داشبورد')
@section('content')
    <main class="overflow-hidden">
        <div class="w-full max-w-387.5 mx-auto px-2 mt-5">
            <!-- Grid -->
            <div class="grid grid-cols-20 gap-5">
                <!-- Column/Right -->
                <div class="xl:col-span-4">
                    <div class="w-full hidden xl:inline-block">
                        <div class="flex flex-col justify-between w-full h-full shadow-sm/5 bg-gray-100 border border-gray-200 rounded-2xl p-2 space-y-4"
                            id="user-sidebar">
                            <!-- Header -->
                            <div
                                class="flex justify-between p-4 rounded-2xl items-center transition-colors cursor-pointer bg-white shadow-sm/10">
                                <div class="flex items-center gap-3">
                                    <!-- Avatar -->
                                    <div class="size-10 rounded-full bg-blue-100 overflow-hidden">
                                        <img src="{{ asset('assets/img/png/user.png') }}" alt="آواتار">
                                    </div>
                                    <div class="flex flex-col gap-1">
                                        <span class="text-sm font-light">{{ auth()->user()->fullname }}</span>
                                        <span class="text-xs text-gray-300 font-light">{{ auth()->user()->email }}</span>
                                    </div>
                                </div>
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="20" height="20"
                                    fill="currentColor">
                                    <path d="M15.41 16.59L10.83 12L15.41 7.41L14 6L8 12L14 18L15.41 16.59Z"></path>
                                </svg>
                            </div>
                            <!-- Lists -->
                            <div class="h-full">
                                <ul
                                    class="h-full overflow-auto text-[0.8rem] font-medium space-y-3 bg-white shadow-sm/10 text-gray-500 p-2 rounded-2xl">
                                    <li class="relative flex flex-col gap-2">
                                        <a href="#" class="flex items-center gap-1 personal-information-button" id="">
                                            <svg class="transition-transform personal-information-svg" id=""
                                                xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="15"
                                                height="15" fill="currentColor">
                                                <path d="M15.41 16.59L10.83 12L15.41 7.41L14 6L8 12L14 18L15.41 16.59Z">
                                                </path>
                                            </svg>
                                            <span>اطلاعات شخصی</span></a>
                                        <ul class="hidden mr-5 space-y-2 text-xs text-gray-500 transition-all font-light personal-information"
                                            id="">
                                            <li class="animate-in fade-in slide-in-from-top-6 duration-300 delay-0">
                                                <a href="#" id=""
                                                    class="user-information-edit-button flex items-center gap-1 transition-all hover:text-blue-500 hover:-translate-x-1">
                                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="10"
                                                        height="10" fill="currentColor">
                                                        <path d="M19 13H5V11H19V13Z"></path>
                                                    </svg>
                                                    <span>ویرایش اطلاعات</span></a>
                                            </li>
                                            <li class="animate-in fade-in slide-in-from-top-6 duration-300 delay-100">
                                                <a href="#"
                                                    class="flex items-center gap-1 transition-all hover:text-blue-500 hover:-translate-x-1">
                                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="10"
                                                        height="10" fill="currentColor">
                                                        <path d="M19 13H5V11H19V13Z"></path>
                                                    </svg>
                                                    <span>تایید تلفن</span></a>
                                            </li>
                                            <li class="animate-in fade-in slide-in-from-top-6 duration-300 delay-200">
                                                <a href="#"
                                                    class="flex items-center gap-1 transition-all hover:text-blue-500 hover:-translate-x-1">
                                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="10"
                                                        height="10" fill="currentColor">
                                                        <path d="M19 13H5V11H19V13Z"></path>
                                                    </svg>
                                                    <span>تایید ایمیل</span></a>
                                            </li>
                                        </ul>
                                    </li>
                                    <li class="relative flex flex-col gap-2">
                                        <a href="#" class="flex items-center gap-1 dashboard-addresses-button" id="">
                                            <svg class="transition-transform dashboard-addresses-svg" id=""
                                                xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="15"
                                                height="15" fill="currentColor">
                                                <path d="M15.41 16.59L10.83 12L15.41 7.41L14 6L8 12L14 18L15.41 16.59Z">
                                                </path>
                                            </svg>
                                            <span>آدرس‌ها</span></a>
                                        <ul class="hidden mr-5 space-y-2 text-xs text-gray-500 font-light dashboard-menu-addresses"
                                            id="">
                                            <li class="animate-in fade-in slide-in-from-top-6 duration-300 delay-0">
                                                <a href="#"
                                                    class="flex items-center gap-1 transition-all hover:text-blue-500 hover:-translate-x-1">
                                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="10"
                                                        height="10" fill="currentColor">
                                                        <path d="M19 13H5V11H19V13Z"></path>
                                                    </svg>
                                                    <span>ثبت آدرس جدید</span></a>
                                            </li>
                                            <li class="animate-in fade-in slide-in-from-top-6 duration-300 delay-100">
                                                <a href="#"
                                                    class="flex items-center gap-1 transition-all hover:text-blue-500 hover:-translate-x-1">
                                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="10"
                                                        height="10" fill="currentColor">
                                                        <path d="M19 13H5V11H19V13Z"></path>
                                                    </svg>
                                                    <span>ویرایش آدرس</span></a>
                                            </li>
                                        </ul>
                                    </li>
                                    <li class="">
                                        <a href="#" class="flex items-center gap-1">
                                            <svg class=" transition-transform" xmlns="http://www.w3.org/2000/svg"
                                                viewBox="0 0 24 24" width="15" height="15" fill="currentColor">
                                                <path d="M15.41 16.59L10.83 12L15.41 7.41L14 6L8 12L14 18L15.41 16.59Z">
                                                </path>
                                            </svg>
                                            <span>علاقه‌ مندی‌ها</span></a>
                                    </li>
                                    <li class="">
                                        <a href="#" class="flex items-center gap-1">
                                            <svg class=" transition-transform" xmlns="http://www.w3.org/2000/svg"
                                                viewBox="0 0 24 24" width="15" height="15" fill="currentColor">
                                                <path d="M15.41 16.59L10.83 12L15.41 7.41L14 6L8 12L14 18L15.41 16.59Z">
                                                </path>
                                            </svg>
                                            <span> کتاب‌های خریداری‌ شده</span></a>
                                    </li>
                                    <li class="">
                                        <a href="#" class="flex items-center gap-1">
                                            <svg class=" transition-transform" xmlns="http://www.w3.org/2000/svg"
                                                viewBox="0 0 24 24" width="15" height="15" fill="currentColor">
                                                <path d="M15.41 16.59L10.83 12L15.41 7.41L14 6L8 12L14 18L15.41 16.59Z">
                                                </path>
                                            </svg>
                                            <span>نظرات من</span>
                                        </a>
                                    </li>
                                    <li class="">
                                        <a href="#" class="flex items-center gap-1">
                                            <svg class=" transition-transform" xmlns="http://www.w3.org/2000/svg"
                                                viewBox="0 0 24 24" width="15" height="15" fill="currentColor">
                                                <path d="M15.41 16.59L10.83 12L15.41 7.41L14 6L8 12L14 18L15.41 16.59Z">
                                                </path>
                                            </svg>
                                            <span>نشان شده</span>
                                        </a>
                                    </li>
                                    <li class="">
                                        <a href="#" class="flex items-center gap-1">
                                            <svg class=" transition-transform" xmlns="http://www.w3.org/2000/svg"
                                                viewBox="0 0 24 24" width="15" height="15" fill="currentColor">
                                                <path d="M15.41 16.59L10.83 12L15.41 7.41L14 6L8 12L14 18L15.41 16.59Z">
                                                </path>
                                            </svg>
                                            <span>تنظیمات حساب</span>
                                        </a>
                                    </li>
                                    <li class="">
                                        <a href="#" class="flex items-center gap-1">
                                            <svg class=" transition-transform" xmlns="http://www.w3.org/2000/svg"
                                                viewBox="0 0 24 24" width="15" height="15" fill="currentColor">
                                                <path d="M15.41 16.59L10.83 12L15.41 7.41L14 6L8 12L14 18L15.41 16.59Z">
                                                </path>
                                            </svg>
                                            <span>دستگاه‌های فعال</span>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                            <div>
                                <div>
                                    <a href="{{ route('logout') }}"
                                        class="flex items-center gap-1 bg-red-100 border border-red-200 text-red-400 rounded-2xl py-2 px-3 text-[0.8rem]">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="18" height="18"
                                            fill="currentColor">
                                            <path
                                                d="M17 7L15.59 8.41L18.17 11H8V13H18.17L15.59 15.58L17 17L22 12L17 7ZM4 5H12V3H4C2.9 3 2 3.9 2 5V19C2 20.1 2.9 21 4 21H12V19H4V5Z">
                                            </path>
                                        </svg>
                                        <span>خروج از حساب کاربری</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Column/Left -->
                <div class="col-span-20 xl:col-span-16">
                    
                    <!-- Cards -->
                    <div class="mt-5 px-2">
                        <!-- Grid -->
                        <div class="grid grid-cols-20 gap-5 justify-center">
                            <!-- Column -->
                            <div class="hidden xl:block xl:col-span-3">
                                <div class="flex flex-col items-center gap-4 bg-white shadow rounded-2xl p-4">
                                    <button class="rounded-2xl w-max">
                                        <svg class=" fill-amber-500" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                            width="50" height="50" fill="currentColor">
                                            <path
                                                d="M12 22C13.1 22 14 21.1 14 20H10C10 21.1 10.9 22 12 22ZM18 16V11C18 7.93 16.36 5.36 13.5 4.68V4C13.5 3.17 12.83 2.5 12 2.5C11.17 2.5 10.5 3.17 10.5 4V4.68C7.63 5.36 6 7.92 6 11V16L4 18V19H20V18L18 16Z">
                                            </path>
                                        </svg>
                                    </button>
                                    <a href="#" class="flex items-center  justify-end text-xs gap-1 text-gray-500">
                                        <span>اعلانات</span>
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="13" height="13"
                                            fill="currentColor">
                                            <path d="M12 20L13.41 18.59L7.83 13H20V11H7.83L13.41 5.41L12 4L4 12L12 20Z">
                                            </path>
                                        </svg></a>
                                </div>
                            </div>
                            <!-- Column -->
                            <div class="hidden xl:block xl:col-span-3">
                                <div class="flex flex-col items-center gap-4 bg-white shadow rounded-2xl p-4">
                                    <button class="rounded-2xl w-max">
                                        <svg class="fill-green-500" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                            width="50" height="50" fill="currentColor">
                                            <path
                                                d="M18 6h-2c0-2.2-1.8-4-4-4S8 3.8 8 6H6c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h12c1.1 0 2-.9 2-2V8c0-1.1-.9-2-2-2ZM12 4c1.1 0 2 .9 2 2h-4c0-1.1.9-2 2-2Z">
                                            </path>
                                            <circle cx="12" cy="14" r="3" fill="white" opacity="0.8"></circle>
                                        </svg>
                                    </button>
                                    <a href="#" class="flex items-center justify-end text-xs gap-1 text-gray-500">
                                        <span>سفارشات</span>
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="13" height="13"
                                            fill="currentColor">
                                            <path d="M12 20L13.41 18.59L7.83 13H20V11H7.83L13.41 5.41L12 4L4 12L12 20Z">
                                            </path>
                                        </svg></a>
                                </div>
                            </div>
                            <!-- Column -->
                            <div class="hidden xl:block xl:col-span-3">
                                <div class="flex flex-col items-center gap-4 bg-white shadow rounded-2xl p-4">
                                    <button class="rounded-2xl w-max">
                                        <svg class="fill-blue-500" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                            width="50" height="50" fill="currentColor">
                                            <path
                                                d="M20 2H4C2.9 2 2 2.9 2 4V22L6 18H20C21.1 18 22 17.1 22 16V4C22 2.9 21.1 2 20 2Z">
                                            </path>
                                            <rect x="6" y="8" width="12" height="1.5" fill="white" opacity="0.7"></rect>
                                            <rect x="6" y="11.5" width="9" height="1.5" fill="white" opacity="0.7"></rect>
                                            <rect x="6" y="15" width="7" height="1.5" fill="white" opacity="0.7"></rect>
                                        </svg>
                                    </button>
                                    <a href="#" class="flex items-center  justify-end text-xs gap-1 text-gray-500">
                                        <span>پرسش و پاسخ</span>
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="13" height="13"
                                            fill="currentColor">
                                            <path d="M12 20L13.41 18.59L7.83 13H20V11H7.83L13.41 5.41L12 4L4 12L12 20Z">
                                            </path>
                                        </svg></a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- User Information Editing Container -->
        <div class="hidden absolute top-0 right-0 w-full h-full px-2 bg-gray-950/50 user-information-editing-container"
            id="">
            <div class="overflow-hidden flex items-center justify-center w-full h-full">
                <div class="w-full md:w-3/4 lg:w-1/2 max-w-175 rounded-2xl space-y-7 p-3 px-3 shadow-lg bg-white border border-gray-200"
                    id="user-information-editing-card">
                    <!-- Heading -->
                    <div class="flex justify-between items-center">
                        <h1
                            class="flex items-center gap-1 text-xl font-bold bg-blue-50 text-blue-500 rounded-full py-1 px-2">
                            <svg class="text-blue-400 bg-blue-200 rounded-full p-1" xmlns="http://www.w3.org/2000/svg"
                                viewBox="0 0 24 24" width="20" height="20" fill="currentColor">
                                <path
                                    d="M3 17.25V21H6.75L17.81 9.94L14.06 6.19L3 17.25ZM20.71 7.04C21.1 6.65 21.1 6.02 20.71 5.63L18.37 3.29C17.98 2.9 17.35 2.9 16.96 3.29L15.13 5.12L18.88 8.87L20.71 7.04Z">
                                </path>
                            </svg>
                            <span>ویرایش</span>
                        </h1>
                        <!-- Back -->
                        <a class="group flex items-center gap-1 cursor-pointer text-gray-500 text-sm close-edit-user-form-btn"
                            id="">
                            <span>بازگشت</span>
                            <svg class="transition-transform group-hover:-translate-x-1" xmlns="http://www.w3.org/2000/svg"
                                viewBox="0 0 24 24" width="12" height="12" fill="currentColor">
                                <path d="M12 20L13.41 18.59L7.83 13H20V11H7.83L13.41 5.41L12 4L4 12L12 20Z"></path>
                            </svg>
                        </a>
                    </div>
                    <!-- Body -->
                    <div class="">
                        <!-- Grid -->
                        <form action="#" method="post" class="space-y-4">
                            @csrf
                            <!-- Avatar -->
                            <div class="w-1/2">
                                <div class="relative border border-gray-200 w-max rounded-full">
                                    <img src="{{ asset('assets/img/png/user.png') }}" alt="آواتار"
                                        class="size-20 object-cover rounded-full">
                                    <!-- Input -->
                                    <div
                                        class="absolute top-15 right-14 rounded-full bg-blue-500 border border-blue-100 text-blue-50 ">
                                        <label for="avatar" class="cursor-pointer">
                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="20"
                                                height="20" fill="currentColor">
                                                <path d="M19 13H13V19H11V13H5V11H11V5H13V11H19V13Z"></path>
                                            </svg> </label>
                                        <input type="file" name="avatar" id="avatar" class="hidden">
                                    </div>
                                </div>
                            </div>
                            <!-- Grid -->
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <!-- Name -->
                                <div class="flex flex-col gap-2">
                                    <label for="first_name" class="text-xs text-gray-500">نام</label>
                                    <div class="flex items-center border border-gray-200 rounded-md px-2 py-1 @error('first_name')
                                        border-red-400
                                    @enderror">
                                        <svg class="text-gray-200" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                            width="20" height="20" fill="currentColor">
                                            <path
                                                d="M12 12C14.21 12 16 10.21 16 8C16 5.79 14.21 4 12 4C9.79 4 8 5.79 8 8C8 10.21 9.79 12 12 12ZM12 14C9.33 14 4 15.34 4 18V20H20V18C20 15.34 14.67 14 12 14Z" />
                                        </svg>
                                        <input type="text" name="first_name" id="first_name"
                                            class="py-2 px-2 rounded-sm text-xs w-full transition-all outline-0 text-gray-500"
                                            placeholder="علی" value="{{ auth()->user()->first_name }}">
                                    </div>
                                    <span class="text-xs text-red-400">
                                        @error('first_name')
                                            {{ $message }}
                                        @enderror
                                    </span>
                                </div>
                                <!-- Family -->
                                <div class="flex flex-col gap-2">
                                    <label for="last_name" class="text-xs text-gray-500">نام‌خانوادگی</label>
                                    <div class="flex items-center border border-gray-200 rounded-md px-2 py-1 @error('last_name')
                                        border-red-400
                                    @enderror">
                                        <svg class="text-gray-200" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                            width="20" height="20" fill="currentColor">
                                            <path
                                                d="M12 12C14.21 12 16 10.21 16 8C16 5.79 14.21 4 12 4C9.79 4 8 5.79 8 8C8 10.21 9.79 12 12 12ZM12 14C9.33 14 4 15.34 4 18V20H20V18C20 15.34 14.67 14 12 14Z" />
                                        </svg>
                                        <input type="text" name="last_name" id="last_name"
                                            class="py-2 px-2 rounded-sm text-xs w-full transition-all outline-0 text-gray-500"
                                            placeholder="منصوری" value="{{ auth()->user()->last_name }}">
                                    </div>
                                    <span class="text-xs text-red-400">
                                        @error('last_name')
                                            {{ $message }}
                                        @enderror
                                    </span>
                                </div>
                                <!-- Email -->
                                <div class="flex flex-col gap-2">
                                    <label for="email" class="text-xs text-gray-500">ایمیل</label>
                                    <div class="flex items-center border border-gray-200 rounded-md px-2 py-1 @error('email')
                                        border-red-400
                                    @enderror">
                                        <svg class="text-gray-200" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                            width="20" height="20" fill="currentColor">
                                            <path
                                                d="M20 4H4C2.9 4 2 4.9 2 6V18C2 19.1 2.9 20 4 20H20C21.1 20 22 19.1 22 18V6C22 4.9 21.1 4 20 4ZM20 8L12 13L4 8V6L12 11L20 6V8Z" />
                                        </svg>
                                        <input type="email" name="email" id="email"
                                            class="py-2 px-2 rounded-sm text-xs w-full transition-all outline-0 text-gray-500"
                                            placeholder="example@gmail.com" value="{{ auth()->user()->email }}">
                                    </div>
                                    <span class="text-xs text-red-400">
                                        @error('email')
                                            {{ $message }}
                                        @enderror
                                    </span>
                                </div>
                                <!-- Mobile -->
                                <div class="flex flex-col gap-2">
                                    <label for="mobile" class="text-xs text-gray-500">شماره تلفن</label>
                                    <div class="flex items-center border border-gray-200 rounded-md px-2 py-1 @error('mobile')
                                        border-red-400
                                    @enderror">
                                        <svg class="text-gray-200" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                            width="20" height="20" fill="currentColor">
                                            <path
                                                d="M6.62 10.79C8.06 13.62 10.38 15.94 13.21 17.38L15.41 15.18C15.68 14.91 16.08 14.82 16.43 14.94C17.55 15.31 18.76 15.51 20 15.51C20.55 15.51 21 15.96 21 16.51V20C21 20.55 20.55 21 20 21C10.61 21 3 13.39 3 4C3 3.45 3.45 3 4 3H7.5C8.05 3 8.5 3.45 8.5 4C8.5 5.25 8.7 6.45 9.07 7.57C9.18 7.92 9.1 8.31 8.82 8.59L6.62 10.79Z" />
                                        </svg>
                                        <input type="number" name="mobile" id="mobile"
                                            class="py-2 px-2 rounded-sm text-xs w-full transition-all outline-0 text-gray-500"
                                            placeholder="09123456789" value="{{ auth()->user()->mobile }}">
                                    </div>
                                    <span class="text-xs text-red-400">
                                        @error('mobile')
                                            {{ $message }}
                                        @enderror
                                    </span>
                                </div>
                            </div>

                            <button type="submit"
                                class="w-full mt-4 rounded-2xl border bg-blue-500 text-white px-2 py-2 cursor-pointer">ویرایش</button>
                        </form>

                    </div>
                </div>
            </div>

        </div>
        <!--  -->

        <!-- Bottom Menu -->
        <div class="mobile-bottom-nav fixed -bottom-16 xl:hidden w-full transition-transform duration-1000">
            <!-- Arrow Top -->
            <div class=" flex justify-center items-centerh-5 w-30 mx-auto rounded-t-full bg-light shadow bg-blue-500">
                <a
                    class="mobile-bottom-nav-btn flex justify-center items-center w-full h-full cursor-pointer text-blue-50 transition-transform">
                    <svg class="mobile-bottom-nav-svg -rotate-90 transition-transform duration-1000 rotat"
                        xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="20" height="20" fill="currentColor">
                        <path d="M8.59 16.59L13.17 12L8.59 7.41L10 6L16 12L10 18L8.59 16.59Z"></path>
                    </svg>
                </a>
            </div>
            <!-- Icons -->
            <div
                class="min-w-50 max-w-70 rounded-full bg-gray-100 shadow-sm p-1 border mx-auto border-gray-200 overflow-hidden">
                <div class="flex justify-between">
                    <!-- Column -->
                    <div class="w-max">
                        <button
                            class="flex items-center justify-center w-max transition-transform rounded-full p-4 bg-white shadow-sm/10 text-gray-600 mx-auto cursor-pointer"
                            id="user-sidebar-trigger">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="20" height="20"
                                fill="currentColor">
                                <path
                                    d="M12 12C14.21 12 16 10.21 16 8C16 5.79 14.21 4 12 4C9.79 4 8 5.79 8 8C8 10.21 9.79 12 12 12ZM12 14C9.33 14 4 15.34 4 18V20H20V18C20 15.34 14.67 14 12 14Z">
                                </path>
                            </svg>
                        </button>
                    </div>
                    <!-- Column -->
                    <div class="w-max">
                        <a href=""
                            class="flex items-center justify-center w-max transition-transform rounded-full p-4 bg-white shadow-sm/10 text-gray-600 mx-auto">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="20" height="20"
                                fill="currentColor">
                                <path
                                    d="M12 22C13.1 22 14 21.1 14 20H10C10 21.1 10.9 22 12 22ZM18 16V11C18 7.93 16.36 5.36 13.5 4.68V4C13.5 3.17 12.83 2.5 12 2.5C11.17 2.5 10.5 3.17 10.5 4V4.68C7.63 5.36 6 7.92 6 11V16L4 18V19H20V18L18 16Z">
                                </path>
                            </svg>
                        </a>
                    </div>
                    <!-- Column -->
                    <div class="w-max">
                        <a href=""
                            class="flex items-center justify-center w-max transition-transform rounded-full p-4 bg-white shadow-sm/10 text-gray-600 mx-auto">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="20" height="20"
                                fill="currentColor">
                                <path
                                    d="M18 6h-2c0-2.2-1.8-4-4-4S8 3.8 8 6H6c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h12c1.1 0 2-.9 2-2V8c0-1.1-.9-2-2-2ZM12 4c1.1 0 2 .9 2 2h-4c0-1.1.9-2 2-2Z">
                                </path>
                                <circle cx="12" cy="14" r="3" fill="white" opacity="0.8"></circle>
                            </svg>
                        </a>
                    </div>
                    <!-- Column -->
                    <div class="w-max">
                        <a href=""
                            class="flex items-center justify-center w-max transition-transform rounded-full p-4 bg-white shadow-sm/10 text-gray-600 mx-auto">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="20" height="20"
                                fill="currentColor">
                                <path d="M20 2H4C2.9 2 2 2.9 2 4V22L6 18H20C21.1 18 22 17.1 22 16V4C22 2.9 21.1 2 20 2Z">
                                </path>
                                <rect x="6" y="8" width="12" height="1.5" fill="white" opacity="0.7"></rect>
                                <rect x="6" y="11.5" width="9" height="1.5" fill="white" opacity="0.7"></rect>
                                <rect x="6" y="15" width="7" height="1.5" fill="white" opacity="0.7"></rect>
                            </svg>
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <!-- User Sidebar -->
        <div
            class="hidden xl:hidden fixed top-0 right-0 user-sidebar-container h-full z-50 w-full bg-gray-900/30 overflow-hidden">
            <div class=" max-w-64 h-full flex">
                <!-- Sidebar -->
                <div class="user-sidebar relative z-50 flex flex-col justify-between w-full transition-transform duration-700 translate-x-100 shadow-sm/5 bg-gray-100 border border-gray-200 rounded-l-2xl p-2 space-y-4"
                    id="user-sidebar">
                    <div class="absolute top-5 -left-6 flex w-max overflow-hidden p-1 bg-gray-100 rounded-l-full ">
                        <button class="user-sidebar-close-btn rounded-full text-red-100 bg-red-500 cursor-pointer"><svg
                                xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="20" height="20"
                                fill="currentColor">
                                <path
                                    d="M19 6.41L17.59 5L12 10.59L6.41 5L5 6.41L10.59 12L5 17.59L6.41 19L12 13.41L17.59 19L19 17.59L13.41 12L19 6.41Z">
                                </path>
                            </svg></button>
                    </div>
                    <!-- Header -->
                    <div
                        class="flex justify-between p-4 rounded-2xl items-center transition-colors cursor-pointer bg-white shadow-sm/10">
                        <div class="flex items-center gap-3">
                            <!-- Avatar -->
                            <div class="size-10 rounded-full bg-blue-100 overflow-hidden">
                                <img src="{{ asset('assets/img/png/user.png') }}" alt="آواتار">
                            </div>
                            <div class="flex flex-col gap-1">
                                <span class="text-sm font-light">{{ auth()->user()->fullname }}</span>
                                <span class="text-xs text-gray-300 font-light">{{ auth()->user()->email }}</span>
                            </div>
                        </div>
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="20" height="20"
                            fill="currentColor">
                            <path d="M15.41 16.59L10.83 12L15.41 7.41L14 6L8 12L14 18L15.41 16.59Z"></path>
                        </svg>
                    </div>
                    <!-- Lists -->
                    <div class="h-full">
                        <ul
                            class="h-full overflow-auto text-[0.8rem] font-medium space-y-3 bg-white shadow-sm/10 text-gray-500 p-2 rounded-2xl">
                            <li class="relative flex flex-col gap-2">
                                <a href="#" class="flex items-center gap-1 personal-information-button" id="">
                                    <svg class="transition-transform personal-information-svg" id=""
                                        xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="15" height="15"
                                        fill="currentColor">
                                        <path d="M15.41 16.59L10.83 12L15.41 7.41L14 6L8 12L14 18L15.41 16.59Z">
                                        </path>
                                    </svg>
                                    <span>اطلاعات شخصی</span></a>
                                <ul class="hidden mr-5 space-y-2 text-xs text-gray-500 transition-all font-light personal-information"
                                    id="">
                                    <li>
                                        <a href="#" id=""
                                            class="user-information-edit-button flex items-center gap-1 transition-all hover:text-blue-500 hover:-translate-x-1">
                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="10"
                                                height="10" fill="currentColor">
                                                <path d="M19 13H5V11H19V13Z"></path>
                                            </svg>
                                            <span>ویرایش اطلاعات</span></a>
                                    </li>
                                    <li>
                                        <a href="#"
                                            class="flex items-center gap-1 transition-all hover:text-blue-500 hover:-translate-x-1">
                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="10"
                                                height="10" fill="currentColor">
                                                <path d="M19 13H5V11H19V13Z"></path>
                                            </svg>
                                            <span>تایید تلفن</span></a>
                                    </li>
                                    <li>
                                        <a href="#"
                                            class="flex items-center gap-1 transition-all hover:text-blue-500 hover:-translate-x-1">
                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="10"
                                                height="10" fill="currentColor">
                                                <path d="M19 13H5V11H19V13Z"></path>
                                            </svg>
                                            <span>تایید ایمیل</span></a>
                                    </li>
                                </ul>
                            </li>
                            <li class="relative flex flex-col gap-2">
                                <a href="#" class="flex items-center gap-1 dashboard-addresses-button" id="">
                                    <svg class="transition-transform dashboard-addresses-svg" id=""
                                        xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="15" height="15"
                                        fill="currentColor">
                                        <path d="M15.41 16.59L10.83 12L15.41 7.41L14 6L8 12L14 18L15.41 16.59Z">
                                        </path>
                                    </svg>
                                    <span>آدرس‌ها</span></a>
                                <ul class="hidden mr-5 space-y-2 text-xs text-gray-500 font-light dashboard-menu-addresses"
                                    id="">
                                    <li>
                                        <a href="#"
                                            class="flex items-center gap-1 transition-all hover:text-blue-500 hover:-translate-x-1">
                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="10"
                                                height="10" fill="currentColor">
                                                <path d="M19 13H5V11H19V13Z"></path>
                                            </svg>
                                            <span>ثبت آدرس جدید</span></a>
                                    </li>
                                    <li>
                                        <a href="#"
                                            class="flex items-center gap-1 transition-all hover:text-blue-500 hover:-translate-x-1">
                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="10"
                                                height="10" fill="currentColor">
                                                <path d="M19 13H5V11H19V13Z"></path>
                                            </svg>
                                            <span>ویرایش آدرس</span></a>
                                    </li>
                                </ul>
                            </li>
                            <li class=""> <a href="#" class="flex items-center gap-1">
                                    <svg class=" transition-transform" xmlns="http://www.w3.org/2000/svg"
                                        viewBox="0 0 24 24" width="15" height="15" fill="currentColor">
                                        <path d="M15.41 16.59L10.83 12L15.41 7.41L14 6L8 12L14 18L15.41 16.59Z">
                                        </path>
                                    </svg>
                                    <span>علاقه‌ مندی‌ها</span></a>
                            </li>
                            <li class="">
                                <a href="#" class="flex items-center gap-1">
                                    <svg class=" transition-transform" xmlns="http://www.w3.org/2000/svg"
                                        viewBox="0 0 24 24" width="15" height="15" fill="currentColor">
                                        <path d="M15.41 16.59L10.83 12L15.41 7.41L14 6L8 12L14 18L15.41 16.59Z">
                                        </path>
                                    </svg>
                                    <span> کتاب‌های خریداری‌ شده</span></a>
                            </li>
                            <li class="">
                                <a href="#" class="flex items-center gap-1">
                                    <svg class=" transition-transform" xmlns="http://www.w3.org/2000/svg"
                                        viewBox="0 0 24 24" width="15" height="15" fill="currentColor">
                                        <path d="M15.41 16.59L10.83 12L15.41 7.41L14 6L8 12L14 18L15.41 16.59Z">
                                        </path>
                                    </svg>
                                    <span>نظرات من</span>
                                </a>
                            </li>
                            <li class="">
                                <a href="#" class="flex items-center gap-1">
                                    <svg class=" transition-transform" xmlns="http://www.w3.org/2000/svg"
                                        viewBox="0 0 24 24" width="15" height="15" fill="currentColor">
                                        <path d="M15.41 16.59L10.83 12L15.41 7.41L14 6L8 12L14 18L15.41 16.59Z">
                                        </path>
                                    </svg>
                                    <span>نشان شده</span>
                                </a>
                            </li>
                            <li class="">
                                <a href="#" class="flex items-center gap-1">
                                    <svg class=" transition-transform" xmlns="http://www.w3.org/2000/svg"
                                        viewBox="0 0 24 24" width="15" height="15" fill="currentColor">
                                        <path d="M15.41 16.59L10.83 12L15.41 7.41L14 6L8 12L14 18L15.41 16.59Z">
                                        </path>
                                    </svg>
                                    <span>تنظیمات حساب</span>
                                </a>
                            </li>
                            <li class="">
                                <a href="#" class="flex items-center gap-1">
                                    <svg class=" transition-transform" xmlns="http://www.w3.org/2000/svg"
                                        viewBox="0 0 24 24" width="15" height="15" fill="currentColor">
                                        <path d="M15.41 16.59L10.83 12L15.41 7.41L14 6L8 12L14 18L15.41 16.59Z">
                                        </path>
                                    </svg>
                                    <span>دستگاه‌های فعال</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                    <div>
                        <div>
                            <a href="{{ route('logout') }}"
                                class="flex items-center gap-1 bg-red-100 border border-red-200 text-red-400 rounded-2xl py-2 px-3 text-[0.8rem]">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="18" height="18"
                                    fill="currentColor">
                                    <path
                                        d="M17 7L15.59 8.41L18.17 11H8V13H18.17L15.59 15.58L17 17L22 12L17 7ZM4 5H12V3H4C2.9 3 2 3.9 2 5V19C2 20.1 2.9 21 4 21H12V19H4V5Z">
                                    </path>
                                </svg>
                                <span>خروج از حساب کاربری</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <div class="overlay fixed w-full h-full inset-0 opacity-0 invisible bg-black/40 "></div>
@endsection