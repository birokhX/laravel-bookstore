@extends('layouts.app')

@section('title', 'صفحه پیدا نشد')
@section('content')
    <main>
        <div class="flex items-center justify-center container mx-auto h-[88vh] px-4 sm:px-6 lg:px-8">
            <div class="mx-auto w-full">
                <div
                    class="flex justify-center items-center flex-col gap-10 w-ful lg:max-w-1/2 mx-auto px-2 py-10 border border-red-300 bg-red-50 shadow-2xl shadow-red-100 rounded-2xl overflow-hidden">
                    <div class="flex items-center justify-center size-28 sm:size-30 rounded-full bg-red-400">
                        <!-- <img src="{{ asset('assets/img/png/404/iconfinder_word_18_2875628.ico') }}" alt="" class=" max-w-35"> -->
                        <h1 class="text-5xl sm:text-6xl text-white font-bold animate-pulse">۴۰۴</h1>
                    </div>
                    <div class="text-center space-y-1">
                        <h3 class=" text-xl sm:text-2xl font-bold text-red-400">مسیری که دنبال آن بودید پیدا نشد!</h3>
                        <span class="text-sm text-red-300 ">می‍توانید از مسیر های زیر استفاده کنید</span>
                        <div class="mt-4 space-x-4">
                            <a href="{{ route('home') }}" class="inline-flex items-center gap-1 text-xs sm:text-sm text-gray-600 transition-colors hover:text-gray-400">
                                <span>صفحه اصلی</span>
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="15" height="15"
                                    fill="currentColor">
                                    <path d="M12 20L13.41 18.59L7.83 13H20V11H7.83L13.41 5.41L12 4L4 12L12 20Z" />
                                </svg>
                                </a>
                            <a href="#" class="inline-flex items-center gap-1 text-xs sm:text-sm text-gray-600 transition-colors hover:text-gray-400">
                                <span>کتابخانه</span>
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="15" height="15"
                                    fill="currentColor">
                                    <path d="M12 20L13.41 18.59L7.83 13H20V11H7.83L13.41 5.41L12 4L4 12L12 20Z" />
                                </svg>
                            </a>
                            <a href="#" class="inline-flex items-center gap-1 text-xs sm:text-sm text-gray-600 transition-colors hover:text-gray-400">
                                <span>مشاهده تخفیفات</span>
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="15" height="15"
                                    fill="currentColor">
                                    <path d="M12 20L13.41 18.59L7.83 13H20V11H7.83L13.41 5.41L12 4L4 12L12 20Z" />
                                </svg>
                            </a>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </main>
@endsection