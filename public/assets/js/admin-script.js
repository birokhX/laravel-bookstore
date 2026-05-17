$(document).ready(function () {
    const userSumenuToggle = document.querySelectorAll(".user-submenu-toggle");
    const bookSubmenuToggle = document.querySelectorAll(".book-submenu-toggle");

    const showAddBookBtn = document.querySelectorAll(".show-add-book-btn");
    const addBookCard = document.querySelector("#add-book-card");
    const addBookCardBox = document.querySelector("#add-book-card--box");
    const closeBookCardBtn = document.querySelector("#close-book-card-btn");
    const OpenAdminMenuBtn = document.querySelector("#open-admin-menu");
    const adminMenu = document.querySelector("#admin-menu");
    const closeAdminMenuBtn = document.querySelector("#close-admin-menu-btn");
    const overlay = document.querySelector(".overlay");


    userSumenuToggle.forEach(btn => {
        btn.addEventListener("click", () => {
            const parent = btn.parentElement;
            const childElement = parent.querySelector(".user-submenu");
            childElement.classList.toggle("hidden");

        });
    });

    bookSubmenuToggle.forEach(btn => {
        btn.addEventListener("click", () => {
            const parent1 = btn.parentElement;
            const childElement1 = parent1.querySelector(".book-submenu");
            childElement1.classList.toggle("hidden");
        })
    })

    // Open Admin Menu
    OpenAdminMenuBtn.addEventListener("click", () => {
        adminMenu.classList.remove("-right-56");
        adminMenu.classList.add("right-0");

        overlay.classList.add("overlay--visible");
    });
    // Close Admin Menu
    closeAdminMenuBtn.addEventListener("click", () => {
        adminMenu.classList.remove("right-0");
        adminMenu.classList.add("-right-56");

        overlay.classList.remove("overlay--visible");
    });

    showAddBookBtn.forEach(btn => {
        btn.addEventListener("click", () => {
            adminMenu.classList.remove("right-0");
            adminMenu.classList.add("-right-56");

            addBookCard.classList.add("add-book-card--visible");
            addBookCardBox.classList.add("add-book-card-box--fadeIn");
            setTimeout(() => {
                addBookCardBox.classList.remove("hidden");
            }, 100);
            overlay.classList.add("overlay--visible");
        })
    })

    // CLose Book Card
    closeBookCardBtn.addEventListener("click", () => {
        addBookCardBox.classList.remove("add-book-card-box--fadeIn");
        addBookCardBox.classList.add("add-book-card-box--fadeOut");
        setTimeout(() => {
            addBookCardBox.classList.add("hidden");
            addBookCard.classList.remove("add-book-card--visible");
            overlay.classList.remove("overlay--visible");
        }, 400);
    })
    // userSumenuToggle.addEventListener("click", () => {
    //     userSubmenu.classList.toggle("hidden");
    // });
    // bookSubmenuToggle.addEventListener("click", () => {
    //     bookSubmenu.classList.toggle("hidden");
    // });
})