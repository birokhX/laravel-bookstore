@extends('layouts.app')
@section('title', 'کتاب')
@section('content')
    <main>
        <!-- container -->
        <div class="w-full max-w-387.5 px-4 sm:px-6 lg:px-10 mx-auto">
            <div class="mb-10">
                <div class="grid grid-cols-1 md:grid-cols-13 lg:grid-cols-20 gap-5 mt-10">
                    <div class="col-span-5 lg:col-span-5 hidden lg:inline-block p-2 bg-zinc-100 border border-zinc-200 rounded-2xl">
                        <div class="lg:h-full max-h-110">
                            <img src="{{ asset('assets/img/books/شب_های_روشن.png') }}" alt="شب های روشن" loading="lazy"
                                class="w-full h-full rounded-2xl">
                        </div>
                    </div>
                    <div class="col-span-1 md:col-span-13 lg:hidden">
                        <div class="grid grid-cols-4 gap-x-5 p-1 bg-zinc-100 border border-zinc-200 rounded-md md:rounded-2xl">
                            <div class="w-full h-full">
                                <a href="#"><img src="{{ asset('assets/img/books/شب_های_روشن.png') }}" alt="شب های روشن"
                                        class="rounded-md md:rounded-2xl"></a>
                            </div>
                            <div class="w-full h-full">
                                <a href="#"><img src="{{ asset('assets/img/books/شب_های_روشن.png') }}" alt="شب های روشن"
                                        class="rounded-md md:rounded-2xl"></a>
                            </div>
                            <div class="w-full h-full">
                                <img src="{{ asset('assets/img/books/شب_های_روشن.png') }}" alt="شب های روشن"
                                    class="rounded-md md:rounded-2xl">
                            </div>
                            <div class="w-full h-full">
                                <a href="#"><img src="{{ asset('assets/img/books/شب_های_روشن.png') }}" alt="شب های روشن"
                                        class="rounded-md md:rounded-2xl"></a>
                            </div>
                        </div>

                    </div>
                    <div
                        class="col-span-1 md:col-span-7 lg:col-span-9 w-full h-max px-5 py-3 space-y-5 shadow-2xl/5 border border-gray-200 bg-white dark:bg-zinc-700 rounded-2xl">
                        <!-- Heading -->
                        <h1 class="text-lg lg:text-2xl font-bold text-zinc-700">
                            <span>کتاب</span>
                            <span> شب های روشن</span>
                        </h1>
                        <!-- Body -->
                        <div
                            class="px-3 bg-zinc-100 text-zinc-700 text-sm md:text-base border border-zinc-200 divide-y divide-zinc-200 rounded-2xl child:py-2.5">
                            <div>
                                <span class="font-bold">نویسنده: </span>
                                <span>فیودور داستایفسکی</span>
                            </div>
                            <div class="">
                                <span class="font-bold">مترجم:</span>
                                <span class="text-sm">سروش حبیبی</span>
                            </div>
                            <div class="">
                                <span class="font-bold">دسته بندی: </span>
                                <a href="#" class="text-sm text-blue-600">روانشناسی</a>
                            </div>
                            <div class="">
                                <span class="font-bold">جلد:</span>
                                <span class="text-sm">پنجم</span>
                            </div>
                            <div class="">
                                <span class="font-bold">تاریخ چاپ:</span>
                                <span class="text-sm">۱۳۹۵</span>
                            </div>
                        </div>
                        <!-- Footer -->
                        <div class="">
                            <div class="">
                                <span></span>
                            </div>
                        </div>
                    </div>
                    <div
                        class="col-span-1 md:col-span-6 lg:col-span-6 shadow-2xl/5 h-max px-5 rounded-2xl bg-white border border-gray-200 divide-y divide-gray-100 dark:divide-white/10 child:py-3">
                        <div class="space-y-2 text-zinc-700">
                            <h5 class="font-bold">فروشنده</h5>
                            <div class="">
                                <a href="#"
                                    class="flex items-center justify-between py-2 px-2 rounded-md text-zinc-500 transition-colors hover:text-zinc-600 text-sm bg-zinc-100 border border-zinc-200">
                                    <span>تهران کتاب</span>
                                    <svg class="w-5 h-5">
                                        <use href="#chevron-left"></use>
                                    </svg>
                                </a>
                            </div>
                        </div>
                        <div class="flex justify-between items-center text-zinc-700 dark:text-white">
                            <span class="font-light text-sm">قیمت:</span>
                            <div>
                                <span class="font-bold">۳۰۰,۰۰۰</span>
                                <span class="font-light text-xs">تومان</span>

                            </div>
                        </div>
                        <div class="flex justify-between items-center text-zinc-700 dark:text-white">
                            <span class="font-light text-sm">تخفیف:</span>
                            <div class="flex flex-col items-center">
                                <span class="font-bold bg-red-100 text-red-500 text-sm p-1 rounded-md">۱۰٪</span>
                                <span class="font-light text-xs text-red-500">
                                    ۲۰,۰۰۰۰
                                    <span>-</span>
                                </span>

                            </div>
                        </div>
                        <div class="">
                            <button
                                class=" w-full h-12 rounded-md shadow cursor-pointer transition-colors hover:bg-teal-700 bg-teal-600 text-white font-light">
                                افزودن به سبد خرید
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
@endsection