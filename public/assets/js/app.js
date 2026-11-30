
document.addEventListener("DOMContentLoaded", function () {

    var menuButton = document.getElementById("menu-toggle");

    var navigation = document.getElementById("main-navigation");

    if (menuButton && navigation) {

        menuButton.addEventListener("click", function () {

            var isExpanded =
                menuButton.getAttribute("aria-expanded") === "true";

            menuButton.setAttribute(
                "aria-expanded",
                String(!isExpanded)
            );

            navigation.classList.toggle("site-header__navigation--open");

            if (isExpanded) {
                menuButton.textContent = "Menu";
            } else {
                menuButton.textContent = "Close";
            }

        });

    }

});
