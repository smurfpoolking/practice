const menuBtn = document.querySelector('.menu-btn');
const navLinks = document.querySelector('.nav-links');
const sideMenuBtn = document.querySelector('.side-menu-btn');
const sidePanel = document.querySelector('.side-panel');
const sidePanelClose = document.querySelector('.side-panel-close');

if (menuBtn && navLinks) {
    menuBtn.addEventListener('click', () => {
        navLinks.classList.toggle('open');
    });
}

if (sideMenuBtn && sidePanel) {
    sideMenuBtn.addEventListener('click', () => {
        sidePanel.classList.toggle('open');
    });
}

if (sidePanelClose && sidePanel) {
    sidePanelClose.addEventListener('click', () => {
        sidePanel.classList.remove('open');
    });
}

document.addEventListener('click', (e) => {
    if (!sidePanel || !sideMenuBtn) return;

    const inside = sidePanel.contains(e.target);
    const toggle = sideMenuBtn.contains(e.target);

    if (sidePanel.classList.contains('open') && !inside && !toggle) {
        sidePanel.classList.remove('open');
    }
});

const themeBtn = document.querySelector('.theme-btn');
const body = document.body;

const savedTheme = localStorage.getItem("theme");

if (savedTheme === "dark") {
    body.classList.add("dark");
}

if (themeBtn) {

    themeBtn.innerHTML =
body.classList.contains("dark")
? `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
<circle cx="12" cy="12" r="5"/>
<path d="M12 1v2M12 21v2M4.22 4.22l1.42 1.42M18.36 18.36l1.42 1.42M1 12h2M21 12h2M4.22 19.78l1.42-1.42M18.36 5.64l1.42-1.42"/>
</svg>`
: `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
<path d="M21 12.79A9 9 0 1 1 11.21 3A7 7 0 0 0 21 12.79z"/>
</svg>`;

    themeBtn.addEventListener("click", () => {

        body.classList.toggle("dark");

        const dark = body.classList.contains("dark");

        localStorage.setItem(
            "theme",
            dark ? "dark" : "light"
        );

        themeBtn.innerHTML =
body.classList.contains("dark")
? `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
<circle cx="12" cy="12" r="5"/>
<path d="M12 1v2M12 21v2M4.22 4.22l1.42 1.42M18.36 18.36l1.42 1.42M1 12h2M21 12h2M4.22 19.78l1.42-1.42M18.36 5.64l1.42-1.42"/>
</svg>`
: `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
<path d="M21 12.79A9 9 0 1 1 11.21 3A7 7 0 0 0 21 12.79z"/>
</svg>`;

    });

}

document.querySelectorAll(".faq-item").forEach(item => {

    const button = item.querySelector(".faq-question");

    if (!button) return;

    button.addEventListener("click", () => {
        item.classList.toggle("open");
    });

});

const contactForm = document.querySelector(".contact-form");

if (contactForm) {

    contactForm.addEventListener("submit", function(e){

        e.preventDefault();

        alert("Thank you! Your request has been sent.");

        contactForm.reset();

    });

}