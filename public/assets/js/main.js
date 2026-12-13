// MENU HAMBURGER RESPONSIVE

const boutonMenu = document.querySelector(".menu-mobile");
const navigation = document.querySelector("#navigation-principale");

if (boutonMenu && navigation) {

    function afficherMenu(ouvert) {
        boutonMenu.setAttribute("aria-expanded", String(ouvert));
        boutonMenu.textContent = ouvert ? "×" : "☰";
    }

    boutonMenu.addEventListener("click", () => {
        const ouvert = boutonMenu.getAttribute("aria-expanded") === "true";
        afficherMenu(!ouvert);
    });

    navigation.querySelectorAll("a").forEach((lien) => {
        lien.addEventListener("click", () => afficherMenu(false));
    });
}