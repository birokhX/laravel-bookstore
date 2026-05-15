function showPersonalInformation() {
    personalInformationButton = document.getElementsByClassName('personal-information-button');

    $(personalInformationButton).on('click', function () {
        $(".personal-information").toggleClass('hidden');
        $(".personal-information-svg").toggleClass('-rotate-90');
    });
}
function showAddressesDashboard() {
    $(".dashboard-addresses-button").on('click', function () {
        $(".dashboard-menu-addresses").toggleClass('hidden');
        $(".dashboard-addresses-svg").toggleClass('-rotate-90');
    })
}

function showSidebar() {
    $('#show-sidebar-btn').on('click', function () {
        sidebar = document.getElementById('sidebar');
        sidebar.classList.toggle('hidden');
    });
}
$("#close-sidebar-btn").on('click', function () {
    sidebar = document.getElementById("sidebar");
    sidebar.classList.add("hidden");
});
$(".user-information-edit-button").on('click', function () {
    $(".user-information-editing-container").removeClass("hidden");
});
$(".close-edit-user-form-btn").on('click', function () {
    $(".user-information-editing-container").addClass('hidden');
});
function toggleMobileBottomNav() {
    mobileBottomBtn = document.getElementsByClassName('mobile-bottom-nav-btn');
    $(mobileBottomBtn).on('click', function () {
        $(".mobile-bottom-nav").toggleClass("-translate-y-16");
        $(".mobile-bottom-nav-svg").toggleClass("-rotate-270");
    });
}

$(".user-sidebar-close-btn").on('click', function () {
    $(".user-sidebar").addClass("translate-x-100");
    setTimeout(function () {
        // $(".user-sidebar").removeClass("translate-x-100");
        $(".user-sidebar-container").addClass("hidden");
    }, 500)
});
$("#user-sidebar-trigger").on('click', function () {
    $(".mobile-bottom-nav").toggleClass("-translate-y-16");
    $(".mobile-bottom-nav-svg").toggleClass("-rotate-270");
    setTimeout(function () {
        $('.user-sidebar-container').removeClass("hidden");
        
        setTimeout(function () {
            $('.user-sidebar').removeClass("translate-x-100");
            $('.user-sidebar').addClass("translate-x-0");
        }, 50);
    }, 300);
});
showPersonalInformation();
showAddressesDashboard();
showSidebar();
toggleMobileBottomNav();
