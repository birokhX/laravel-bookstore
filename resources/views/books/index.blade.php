@extends('layouts.app')
@section('title', 'کتاب')
@section('content')
    <main>
        <!-- container -->
        <div class="w-full max-w-387.5 px-4 sm:px-6 lg:px-10 mx-auto">
            <div class="mb-10">
                <div class="grid grid-cols-1 md:grid-cols-13 lg:grid-cols-20 gap-5 mt-10">
                    <div class=""></div>
                    <div
                        class="col-span-1 md:col-span-6 lg:col-span-5 shadow-2xl/5 h-max px-5 rounded-md bg-white border border-gray-200 divide-y divide-gray-100 dark:divide-white/10 child:py-3">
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
                                class=" w-full h-12 rounded-md shadow cursor-pointer transition-colors hover:bg-teal-700 bg-teal-600 text-white">
                                افزودن به سبد خرید
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
@endsection