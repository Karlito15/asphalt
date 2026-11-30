const expand_btn = document.querySelector(".expand-btn");

let activeIndex;

expand_btn.addEventListener("click", () => {
	document.body.classList.toggle("collapsed");
});

const allLinks = document.querySelectorAll(".sidebar-links a:not(.submenu-toggle)");

const toggles = document.querySelectorAll(".submenu-toggle");

function setOpen(item, open) {
    item.classList.toggle("open", open);
    item.querySelector(".submenu-toggle").setAttribute("aria-expanded", open);
}

// ouvrir / fermer un sous-menu (accordéon : un seul ouvert à la fois)
toggles.forEach((toggle) => {
    toggle.addEventListener("click", (e) => {
        e.preventDefault();
        const item = toggle.closest(".has-submenu");
        const willOpen = !item.classList.contains("open");
        document.body.classList.remove("collapsed");
        document.querySelectorAll(".has-submenu.open").forEach((other) => setOpen(other, false));
        setOpen(item, willOpen);
    });
});

// lien actif + parent mis en évidence
allLinks.forEach((elem) => {
    elem.addEventListener("click", function() {
        allLinks.forEach((link) => link.classList.toggle("active", link === elem));
        document.querySelectorAll(".has-submenu").forEach((item) => {
            item.classList.toggle("has-active-child", item.contains(elem));
        });
    });
});
