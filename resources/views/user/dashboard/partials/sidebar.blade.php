<!-- Sidebar -->
<div class="flex flex-col justify-between w-full h-full shadow-sm/5 bg-gray-100 border border-gray-200 rounded-2xl p-2 space-y-4" id="user-sidebar">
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
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="20" height="20" fill="currentColor">
            <path d="M15.41 16.59L10.83 12L15.41 7.41L14 6L8 12L14 18L15.41 16.59Z"></path>
        </svg>
    </div>
    <!-- Lists -->
    <div class="h-full">
        <ul class="h-full overflow-auto text-[0.8rem] font-medium space-y-3 bg-white shadow-sm/10 text-gray-500 p-2 rounded-2xl">
            <li class="relative flex flex-col gap-2">
                <a href="#" class="flex items-center gap-1 personal-information-button" id="">
                    <svg class="transition-transform personal-information-svg" id="" xmlns="http://www.w3.org/2000/svg"
                        viewBox="0 0 24 24" width="15" height="15" fill="currentColor">
                        <path d="M15.41 16.59L10.83 12L15.41 7.41L14 6L8 12L14 18L15.41 16.59Z">
                        </path>
                    </svg>
                    <span>اطلاعات شخصی</span></a>
                <ul class="hidden mr-5 space-y-2 text-xs text-gray-500 transition-all font-light personal-information"
                    id="">
                    <li>
                        <a href="#" id=""
                            class="user-information-edit-button flex items-center gap-1 transition-all hover:text-blue-500 hover:-translate-x-1">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="10" height="10"
                                fill="currentColor">
                                <path d="M19 13H5V11H19V13Z"></path>
                            </svg>
                            <span>ویرایش اطلاعات</span></a>
                    </li>
                    <li>
                        <a href="#"
                            class="flex items-center gap-1 transition-all hover:text-blue-500 hover:-translate-x-1">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="10" height="10"
                                fill="currentColor">
                                <path d="M19 13H5V11H19V13Z"></path>
                            </svg>
                            <span>تایید تلفن</span></a>
                    </li>
                    <li>
                        <a href="#"
                            class="flex items-center gap-1 transition-all hover:text-blue-500 hover:-translate-x-1">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="10" height="10"
                                fill="currentColor">
                                <path d="M19 13H5V11H19V13Z"></path>
                            </svg>
                            <span>تایید ایمیل</span></a>
                    </li>
                </ul>
            </li>
            <li class="relative flex flex-col gap-2">
                <a href="#" class="flex items-center gap-1 dashboard-addresses-button" id="">
                    <svg class="transition-transform dashboard-addresses-svg" id="" xmlns="http://www.w3.org/2000/svg"
                        viewBox="0 0 24 24" width="15" height="15" fill="currentColor">
                        <path d="M15.41 16.59L10.83 12L15.41 7.41L14 6L8 12L14 18L15.41 16.59Z">
                        </path>
                    </svg>
                    <span>آدرس‌ها</span></a>
                <ul class="hidden mr-5 space-y-2 text-xs text-gray-500 font-light dashboard-menu-addresses" id="">
                    <li>
                        <a href="#"
                            class="flex items-center gap-1 transition-all hover:text-blue-500 hover:-translate-x-1">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="10" height="10"
                                fill="currentColor">
                                <path d="M19 13H5V11H19V13Z"></path>
                            </svg>
                            <span>ثبت آدرس جدید</span></a>
                    </li>
                    <li>
                        <a href="#"
                            class="flex items-center gap-1 transition-all hover:text-blue-500 hover:-translate-x-1">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="10" height="10"
                                fill="currentColor">
                                <path d="M19 13H5V11H19V13Z"></path>
                            </svg>
                            <span>ویرایش آدرس</span></a>
                    </li>
                </ul>
            </li>
            <li class=""> <a href="#" class="flex items-center gap-1">
                    <svg class=" transition-transform" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="15"
                        height="15" fill="currentColor">
                        <path d="M15.41 16.59L10.83 12L15.41 7.41L14 6L8 12L14 18L15.41 16.59Z">
                        </path>
                    </svg>
                    <span>علاقه‌ مندی‌ها</span></a>
            </li>
            <li class="">
                <a href="#" class="flex items-center gap-1">
                    <svg class=" transition-transform" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="15"
                        height="15" fill="currentColor">
                        <path d="M15.41 16.59L10.83 12L15.41 7.41L14 6L8 12L14 18L15.41 16.59Z">
                        </path>
                    </svg>
                    <span> کتاب‌های خریداری‌ شده</span></a>
            </li>
            <li class="">
                <a href="#" class="flex items-center gap-1">
                    <svg class=" transition-transform" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="15"
                        height="15" fill="currentColor">
                        <path d="M15.41 16.59L10.83 12L15.41 7.41L14 6L8 12L14 18L15.41 16.59Z">
                        </path>
                    </svg>
                    <span>نظرات من</span>
                </a>
            </li>
            <li class="">
                <a href="#" class="flex items-center gap-1">
                    <svg class=" transition-transform" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="15"
                        height="15" fill="currentColor">
                        <path d="M15.41 16.59L10.83 12L15.41 7.41L14 6L8 12L14 18L15.41 16.59Z">
                        </path>
                    </svg>
                    <span>نشان شده</span>
                </a>
            </li>
            <li class="">
                <a href="#" class="flex items-center gap-1">
                    <svg class=" transition-transform" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="15"
                        height="15" fill="currentColor">
                        <path d="M15.41 16.59L10.83 12L15.41 7.41L14 6L8 12L14 18L15.41 16.59Z">
                        </path>
                    </svg>
                    <span>تنظیمات حساب</span>
                </a>
            </li>
            <li class="">
                <a href="#" class="flex items-center gap-1">
                    <svg class=" transition-transform" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="15"
                        height="15" fill="currentColor">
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
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="18" height="18" fill="currentColor">
                    <path
                        d="M17 7L15.59 8.41L18.17 11H8V13H18.17L15.59 15.58L17 17L22 12L17 7ZM4 5H12V3H4C2.9 3 2 3.9 2 5V19C2 20.1 2.9 21 4 21H12V19H4V5Z">
                    </path>
                </svg>
                <span>خروج از حساب کاربری</span>
            </a>
        </div>
    </div>
</div>