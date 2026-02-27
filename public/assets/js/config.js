(function () {
  var primary = localStorage.getItem("primary") || "#5C61F2";
  var secondary = localStorage.getItem("secondary") || "#FF9766";

  window.CrocsAdminConfig = {
    // Theme Primary Color
    primary: primary,
    // theme secondary color
    secondary: secondary,
  };
})();

(function () {
    history.pushState(null, null, location.href);
    window.onpopstate = function () {
        history.pushState(null, null, location.href);
    };

    // Ondoa forward button kwa kuweka history mpya
    window.onload = function () {
        setTimeout(function () {
            history.replaceState(null, null, location.href);
        }, 0);
    };
})();
