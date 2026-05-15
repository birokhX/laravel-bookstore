@extends('layouts.app')
@section('title', 'ورود')
@section('content')
    <main>
        <div class="h-[87vh] lg:h-[89vh] flex items-center justify-center px-5">
            <div class="w-full md:w-lg relative z-10">
                <div class="z-10 rounded-2xl bg-white shadow-2xl/15">
                    <div class="space-y-7 py-5 px-5 pb-8">
                        <!-- Title -->
                        <h3 class="text-3xl font-bold text-blue-500">ورود</h3>
                        <!-- Form -->
                        <form action="{{ route('login') }}" method="post" class="space-y-4">
                            @csrf
                            <!-- Email -->
                            <div class="flex flex-col gap-2">
                                <label for="email" class="text-xs text-gray-500">ایمیل</label>
                                <div class="flex items-center border border-gray-200 rounded-md px-2 py-1">
                                    <svg class="text-gray-200" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                        width="20" height="20" fill="currentColor">
                                        <path
                                            d="M20 4H4C2.9 4 2 4.9 2 6V18C2 19.1 2.9 20 4 20H20C21.1 20 22 19.1 22 18V6C22 4.9 21.1 4 20 4ZM20 8L12 13L4 8V6L12 11L20 6V8Z" />
                                    </svg>
                                    <input type="email" name="email" id="email"
                                        class="py-2 px-2 rounded-sm text-xs w-full transition-all outline-0"
                                        placeholder="example@gmail.com">
                                </div>
                            </div>
                            <!-- Password -->
                            <div class="flex flex-col gap-2">
                                <label for="password" class="text-xs text-gray-500">رمزعبور</label>
                                <div class="flex items-center border border-gray-200 rounded-md px-2 py-1">
                                    <svg class="text-gray-200" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                        width="20" height="20" fill="currentColor">
                                        <path
                                            d="M12.65 10C11.83 7.67 9.61 6 7 6C3.69 6 1 8.69 1 12C1 15.31 3.69 18 7 18C9.61 18 11.83 16.33 12.65 14H17V18H21V14H23V10H12.65ZM7 14C5.9 14 5 13.1 5 12C5 10.9 5.9 10 7 10C8.1 10 9 10.9 9 12C9 13.1 8.1 14 7 14Z" />
                                    </svg>
                                    <input type="password" name="password" id="password"
                                        class="py-2 px-2 rounded-sm text-xs w-full transition-all outline-0"
                                        placeholder="۱۲۳۴۵۶۷۸">
                                </div>
                            </div>
                            <!-- Remember -->
                            <div class="flex items-center gap-1">
                                <input type="checkbox" name="" id="remember" class="size-4 cursor-pointer">
                                <label for="remember" class="text-xs text-gray-500 cursor-pointer">مرا بخاطر بسپار</label>
                            </div>
                            <button type="submit"
                                class="w-full mt-4 rounded-md bg-blue-600 text-white px-2 py-2 cursor-pointer">ورود</button>
                            <div class="text-xs text-blue-500 list-disc list-item mr-4">
                                <span class="text-gray-400">هنوز ثبت‌نام نکرده ام!</span>
                                <a href="{{ route('register') }}" class="text-blue-600 ">ثبت‌نام</a>
                            </div>
                        </form>
                    </div>
                </div>
                <div class="absolute -z-10 -top-8 left-1/4 mx-auto w-1/2 h-30 rounded-3xl bg-blue-600"></div>
            </div>
        </div>
    </main>
@endsection