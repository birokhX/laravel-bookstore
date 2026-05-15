<!DOCTYPE html>
<html lang="fa" dir="rtl" class="scroll-thumb-blue-500 scroll-thin scroll-track-blue-50">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Laravel')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class=" font-vazir dark:bg-gray-800">
    <svg class="hidden">
        <!-- Home -->
        <symbol id="home" xmlns="http://www.w3.org/2000/symbol" viewBox="0 0 24 24" fill="currentColor">
            <path d="M12 2L2 10L3 11.2L5 9.5V19H9V13H15V19H19V9.5L21 11.2L22 10L12 2Z" />
        </symbol>
        <!-- User -->
        <symbol id="user" xmlns="http://www.w3.org/2000/symbol" viewBox="0 0 24 24" fill="currentColor">
            <path
                d="M12 12C14.21 12 16 10.21 16 8C16 5.79 14.21 4 12 4C9.79 4 8 5.79 8 8C8 10.21 9.79 12 12 12ZM12 14C9.33 14 4 15.34 4 18V20H20V18C20 15.34 14.67 14 12 14Z" />
        </symbol>
        <!-- Chart Bar -->
        <symbol id="chart-bar" xmlns="http://www.w3.org/2000/symbol" viewBox="0 0 24 24" fill="currentColor">
            <path
                d="M19 3H5C3.9 3 3 3.9 3 5V19C3 20.1 3.9 21 5 21H19C20.1 21 21 20.1 21 19V5C21 3.9 20.1 3 19 3ZM9 17H7V12H9V17ZM13 17H11V7H13V17ZM17 17H15V10H17V17Z" />
        </symbol>
        <!-- Envelope -->
        <symbol id="envelope" xmlns="http://www.w3.org/2000/symbol" viewBox="0 0 24 24" fill="currentColor">
            <path
                d="M20 4H4C2.9 4 2 4.9 2 6V18C2 19.1 2.9 20 4 20H20C21.1 20 22 19.1 22 18V6C22 4.9 21.1 4 20 4ZM20 8L12 13L4 8V6L12 11L20 6V8Z" />
        </symbol>
        <!-- Arrow Right Start On Rectangle -->
        <symbol id="arrow-right-start-on-rectangle" xmlns="http://www.w3.org/2000/symbol" viewBox="0 0 24 24"
            fill="currentColor">
            <path
                d="M11 7L9.6 8.4L12.2 11H2V13H12.2L9.6 15.6L11 17L16 12L11 7ZM20 19H12V21H20C21.1 21 22 20.1 22 19V5C22 3.9 21.1 3 20 3H12V5H20V19Z" />
        </symbol>
        <!-- User Pluse -->
        <symbol id="user-pluse" xmlns="http://www.w3.org/2000/symbol" viewBox="0 0 24 24" fill="currentColor">
            <path
                d="M15 14C17.67 14 23 15.34 23 18V20H7V18C7 15.34 12.33 14 15 14ZM15 12C12.79 12 11 10.21 11 8C11 5.79 12.79 4 15 4C17.21 4 19 5.79 19 8C19 10.21 17.21 12 15 12ZM6 10V7H4V10H1V12H4V15H6V12H9V10H6Z" />
        </symbol>
        <!-- Bars-3 -->
        <symbol id="bars-3" xmlns="http://www.w3.org/2000/symbol" viewBox="0 0 24 24" fill="none" stroke="currentColor"
            stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <line x1="3" y1="6" x2="21" y2="6"></line>
            <line x1="3" y1="12" x2="21" y2="12"></line>
            <line x1="3" y1="18" x2="21" y2="18"></line>
        </symbol>
        <!-- User Circle -->
        <symbol id="user-circle" xmlns="http://www.w3.org/2000/symbol" viewBox="0 0 24 24" fill="currentColor">
            <path
                d="M12 2C6.48 2 2 6.48 2 12C2 17.52 6.48 22 12 22C17.52 22 22 17.52 22 12C22 6.48 17.52 2 12 2ZM12 6C13.66 6 15 7.34 15 9C15 10.66 13.66 12 12 12C10.34 12 9 10.66 9 9C9 7.34 10.34 6 12 6ZM12 19.2C9.5 19.2 7.29 17.92 6 15.98C6.03 13.99 10 12.9 12 12.9C14 12.9 17.97 13.99 18 15.98C16.71 17.92 14.5 19.2 12 19.2Z" />
        </symbol>
        <!-- Shopping Cart -->
        <symbol id="shopping-cart" xmlns="http://www.w3.org/2000/symbol" viewBox="0 0 24 24" fill="currentColor">
            <path
                d="M7 18C5.9 18 5.01 18.9 5.01 20C5.01 21.1 5.9 22 7 22C8.1 22 9 21.1 9 20C9 18.9 8.1 18 7 18ZM17 18C15.9 18 15.01 18.9 15.01 20C15.01 21.1 15.9 22 17 22C18.1 22 19 21.1 19 20C19 18.9 18.1 18 17 18ZM7.17 14.75L7.2 14.63L8.1 13H15.55C16.3 13 16.96 12.59 17.3 11.97L20.88 5.48C21.02 5.22 21.05 4.91 20.96 4.64C20.87 4.36 20.63 4.16 20.34 4.09L5.54 3.01L5.26 2H1V4H4.27L6.21 10.26L5 13.04C4.69 13.6 4.95 14.29 5.52 14.59C5.69 14.68 5.87 14.75 6.05 14.75H18.01V13H7.53L7.17 14.75Z" />
        </symbol>
        <!-- Chevron Left -->
        <symbol id="chevron-left" xmlns="http://www.w3.org/2000/symbol" viewBox="0 0 24 24" fill="currentColor">
            <path d="M15.41 16.59L10.83 12L15.41 7.41L14 6L8 12L14 18L15.41 16.59Z" />
        </symbol>
        <!-- Shopping Bag -->
        <symbol id="shopping-bag" xmlns="http://www.w3.org/2000/symbol" viewBox="0 0 24 24" fill="currentColor">
            <path
                d="M18 6h-2c0-2.2-1.8-4-4-4S8 3.8 8 6H6c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h12c1.1 0 2-.9 2-2V8c0-1.1-.9-2-2-2ZM12 4c1.1 0 2 .9 2 2h-4c0-1.1.9-2 2-2Z">
            </path>
            <circle cx="12" cy="14" r="3" fill="white" opacity="0.8"></circle>
        </symbol>
        <!-- Sun -->
        <symbol id="sun" xmlns="http://www.w3.org/2000/symbol" viewBox="0 0 24 24" fill="currentColor"
            id="light-mode-icon">
            <path
                d="M12 7C9.24 7 7 9.24 7 12C7 14.76 9.24 17 12 17C14.76 17 17 14.76 17 12C17 9.24 14.76 7 12 7ZM12 15C10.34 15 9 13.66 9 12C9 10.34 10.34 9 12 9C13.66 9 15 10.34 15 12C15 13.66 13.66 15 12 15ZM12 4V2M12 22V20M20 12H22M2 12H4M17.66 6.34L19.07 4.93M4.93 19.07L6.34 17.66M6.34 6.34L4.93 4.93M19.07 19.07L17.66 17.66"
                stroke="currentColor" stroke-width="1.5" />
        </symbol>
        <!-- Moon -->
        <symbol id="moon" xmlns="http://www.w3.org/2000/symbol" viewBox="0 0 24 24" fill="currentColor"
            id="dark-mode-icon">
            <path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79Z" stroke="currentColor" stroke-width="1.5"
                stroke-linecap="round" stroke-linejoin="round" />
        </symbol>
        <!-- ellipsis-vertical -->
        <symbol id="ellipsis-vertical" xmlns="http://www.w3.org/2000/symbol" viewBox="0 0 24 24" fill="currentColor">
            <circle cx="12" cy="6" r="2"></circle>
            <circle cx="12" cy="12" r="2"></circle>
            <circle cx="12" cy="18" r="2"></circle>
        </symbol>
        <!-- Arrow Left -->
        <symbol id="arrow-left" xmlns="http://www.w3.org/2000/symbol" viewBox="0 0 24 24" fill="currentColor">
            <path d="M12 20L13.41 18.59L7.83 13H20V11H7.83L13.41 5.41L12 4L4 12L12 20Z"></path>
        </symbol>
        <!-- Pluse -->
        <symbol id="pluse" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
            <path d="M19 13H13V19H11V13H5V11H11V5H13V11H19V13Z"></path>
        </symbol>
        <!-- Bookmark -->
        <symbol id="bookmark" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
            <path d="M17 3H7C5.9 3 5 3.9 5 5V21L12 18L19 21V5C19 3.9 18.1 3 17 3Z"></path>
        </symbol>
        <!-- Information Circle -->
        <symbol id="information-circle" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
            <path
                d="M12 2C6.48 2 2 6.48 2 12C2 17.52 6.48 22 12 22C17.52 22 22 17.52 22 12C22 6.48 17.52 2 12 2ZM13 17H11V11H13V17ZM13 9H11V7H13V9Z">
            </path>
        </symbol>
        <!-- dollar circle -->
        <symbol id="dollar-circle" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
            <circle cx="12" cy="12" r="10" />
            <text x="12" y="16" font-size="10" fill="white" font-weight="bold" text-anchor="middle"
                font-family="Arial">$</text>
        </symbol>
        <!-- Chevron Top -->
        <symbol id="chevron-top" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
            <path d="M7.41 15.41L12 10.83L16.59 15.41L18 14L12 8L6 14L7.41 15.41Z" />
        </symbol>
        <!-- Chevron Bottom -->
        <symbol id="chevron-bottom" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
            <path d="M16.59 8.59L12 13.17L7.41 8.59L6 10L12 16L18 10L16.59 8.59Z" />
        </symbol>
    </svg>
    @include('layouts.partials.navbar')
    @yield('content')
    @include('layouts.partials.footer')


    <!-- jQuery -->
    <script src="{{ asset('assets/js/jquery.js') }}"></script>
    <!-- Script -->
    <script src="{{ asset('assets/js/script.js') }}"></script>
    <script src="{{ asset('assets/js/dashboard.js') }}"></script>

</body>

</html>