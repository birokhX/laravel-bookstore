$(document).ready(function () {
    // Registeration with AJXA
    $('#registerForm').on("submit", function (e) {
        e.preventDefault();

        // Display Loading
        $('.loading-container').removeClass('hidden');

        const token = $('input[name="_token"]').val();

        const formData = {
            first_name: $("#first_name").val(),
            last_name: $("#last_name").val(),
            email: $("#email").val(),
            password: $("#password").val(),
            _token: token
        }

        $.ajax({
            url: '/register',
            method: 'POST',
            data: formData,
            dataType: 'json',
            success: function (response) {
                $('.loading-container').addClass('hidden');
                if (response.success) {
                    window.location.href = '/dashboard';
                }
            },
            error: function (xhr) {
                // مهمترین خط: حتماً اینو اضافه کن
                $('.loading-container').addClass('hidden');
                console.log('Error:', xhr.status, xhr.responseJSON);
            }
        });
    });
    // -------------------------------------------------------------------//
    // Button Dots
    $(".btn-dots").on("click", function () {
        let $parentBox = $(this).closest(".book-card");

        let $actionMenu = $parentBox.find('.action-menu');
        $actionMenu.toggleClass("hidden");
        // حذف تمام اکشن منو ها
        $(".book-card").not($parentBox).find(".action-menu").addClass("hidden");
    });
    // -------------------------------------------------------------------//
    $(".book-card").on({
        "mouseenter": function () {
            let $parentBox = $(this).closest(".book-card");
            let $btnDots = $parentBox.find(".btn-dots-container");
            $btnDots.removeClass("opacity-0");
            $btnDots.removeClass("invisible");
        },
        "mouseleave": function () {
            let $parentBox = $(this).closest(".book-card");
            let $btnDots = $parentBox.find(".btn-dots-container");
            $btnDots.addClass("opacity-0");
            $btnDots.addClass("invisible");
            $(".action-menu").addClass("hidden");
        }
    });











    // ----------------------------------------------------
    menuMobile = document.getElementById("menu-mobile");
    navSearchFiled = document.getElementById("nav-search-field");
    themeChangeButton = document.getElementById("theme-change-button");

    function checkScreenSize() {
        if (window.innerWidth > 1024) {
            menuMobile.classList.add("hidden");
        } else {
            menuMobile.classList.add("hidden");
        }

        $("#mobile-menu-button").on("click", function () {
            if (window.innerWidth <= 1024) {
                menuMobile.classList.toggle("hidden");
            }
        });
    }
    function viewSearchField() {
        $("#search-filed-button").on("click", function () {
            navSearchFiled.classList.toggle('hidden');
        })
    }
    function themeChange() {
        $(themeChangeButton).on('click', function () {
            lightModeIcon = document.getElementById("light-mode-icon");
            darkModeIcon = document.getElementById("dark-mode-icon");
            darkModeIcon.classList.toggle("hidden");
            lightModeIcon.classList.toggle("hidden");
            document.documentElement.classList.toggle("dark");
        });
    }

    function headerMenuShow() {
        $("#header-menu-btn").on("click", function (e) {
            btn = document.getElementById("header-menu-btn");
            btn.classList.toggle("rotate-180");
            headerMenuLinks = document.getElementById("header-menu-links");
            headerMenuLinks.classList.toggle("hidden");
        });
    }
    function authMenuShow() {
        $("#show-auth-menu").on('click', function () {
            const authMenu = document.getElementById('auth-menu');
            const cartMenu = document.getElementById('cart-menu');

            // اگر منوی اکانت باز است، آن را ببند، در غیر این صورت باز کن
            if (!authMenu.classList.contains('hidden')) {
                authMenu.classList.add('hidden');
            } else {
                // منوی سبد خرید را ببند
                cartMenu.classList.add('hidden');
                // منوی اکانت را باز کن
                authMenu.classList.remove('hidden');
            }
        });
    }
    function showCartMenu() {
        $("#shopping-cart-menu-button").on('click', function () {
            const authMenu = document.getElementById('auth-menu');
            const cartMenu = document.getElementById('cart-menu');

            // اگر منوی سبد خرید باز است، آن را ببند، در غیر این صورت باز کن
            if (!cartMenu.classList.contains('hidden')) {
                cartMenu.classList.add('hidden');
            } else {
                // منوی اکانت را ببند
                authMenu.classList.add('hidden');
                // منوی سبد خرید را باز کن
                cartMenu.classList.remove('hidden');
            }
        });
    }

    checkScreenSize();
    viewSearchField();
    themeChange();
    headerMenuShow();
    authMenuShow();
    showCartMenu();

});