@extends('layouts.app')
@section('title', 'ثبت‌نام')
@section('content')
    <main>
        <div class="h-[87vh] lg:h-[89vh] flex items-center justify-center px-5">
            <div class="relative w-full md:w-3xl z-10">
                <div class="z-10 rounded-2xl bg-white shadow-2xl/15">
                    <div class="space-y-7 py-5 px-5 pb-8">
                        <!-- Title -->
                        <h3 class="text-3xl font-bold text-blue-500">ثبت‌نام</h3>
                        <!-- Form -->
                        <form id="registerForm" class="space-y-4">
                            @csrf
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
                                            class="py-2 px-2 rounded-sm text-xs w-full transition-all outline-0"
                                            placeholder="علی" value="{{ old('first_name') }}">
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
                                            class="py-2 px-2 rounded-sm text-xs w-full transition-all outline-0"
                                            placeholder="منصوری" value="{{ old('last_name') }}">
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
                                            class="py-2 px-2 rounded-sm text-xs w-full transition-all outline-0"
                                            placeholder="example@gmail.com" value="{{ old('email') }}">
                                    </div>
                                    <span class="text-xs text-red-400">
                                        @error('email')
                                            {{ $message }}
                                        @enderror
                                    </span>
                                </div>
                                <!-- Password -->
                                <div class="flex flex-col gap-2">
                                    <label for="password" class="text-xs text-gray-500">رمزعبور</label>
                                    <div class="flex items-center border border-gray-200 rounded-md px-2 py-1 @error('password')
                                        border-red-400
                                    @enderror">
                                        <svg class="text-gray-200" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                            width="20" height="20" fill="currentColor">
                                            <path
                                                d="M12.65 10C11.83 7.67 9.61 6 7 6C3.69 6 1 8.69 1 12C1 15.31 3.69 18 7 18C9.61 18 11.83 16.33 12.65 14H17V18H21V14H23V10H12.65ZM7 14C5.9 14 5 13.1 5 12C5 10.9 5.9 10 7 10C8.1 10 9 10.9 9 12C9 13.1 8.1 14 7 14Z" />
                                        </svg>
                                        <input type="password" name="password" id="password"
                                            class="py-2 px-2 rounded-sm text-xs w-full transition-all outline-0"
                                            placeholder="۱۲۳۴۵۶۷۸" value="{{ old(key: 'password') }}">
                                    </div>
                                    <span class="text-xs text-red-400">
                                        @error('password')
                                            {{ $message }}
                                        @enderror
                                    </span>
                                </div>
                            </div>

                            <button type="submit"
                                class="w-full mt-4 rounded-md bg-blue-600 text-white px-2 py-2 cursor-pointer">ثبت‌نام</button>
                            <div class="text-xs text-blue-500 list-disc list-item mr-4">
                                <span class="text-gray-400">قبلاً ثبت‌نام کرده ام!</span>
                                <a href="{{ route('login') }}" class="text-blue-600 ">ورود</a>
                            </div>
                        </form>
                    </div>
                </div>
                <!-- <div class="absolute -z-10 -top-8 left-1/4 mx-auto w-1/2 h-30 rounded-3xl bg-blue-600"></div> -->

                <!-- Loading/Hidden -->
                <div class="hidden absolute top-0 left-0 w-full h-full rounded-2xl bg-gray-900/10 loading-container">
                    <div class=" w-full h-full flex items-center justify-center ">
                        <div class=" p-10 rounded-2xl shadow-lg bg-white loading-box">
                            <h3 class="text-md top-50 flex items-center gap-2">
                                <svg class="text-blue-500 animate-spin" xmlns="http://www.w3.org/2000/svg"
                                    viewBox="0 0 24 24" width="20" height="20" fill="currentColor">
                                    <circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="2" fill="none"
                                        opacity="0.3"></circle>
                                    <path d="M12 2C17.52 2 22 6.48 22 12" stroke="currentColor" stroke-width="2" fill="none"
                                        stroke-linecap="round"></path>
                                </svg>
                                <span class="text-blue-500 font-light">در حال ارسال اطلاعات</span>
                            </h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
    <script src="{{ asset('assets/js/register.js') }}"></script>

@endsection