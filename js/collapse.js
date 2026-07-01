document.addEventListener("DOMContentLoaded", function () {
    const collapseEl = document.getElementById("caraPenggunaan");
    const icon = document.getElementById("iconcollapse");

    collapseEl.addEventListener("show.bs.collapse", function () {
        icon.classList.remove("bi-plus");
        icon.classList.add("bi-dash");
    });

    collapseEl.addEventListener("hide.bs.collapse", function () {
        icon.classList.remove("bi-dash");
        icon.classList.add("bi-plus");
    });
});