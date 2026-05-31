document.addEventListener("DOMContentLoaded", function () {

   
    const links = document.querySelectorAll(".y-menu-alani a");

    links.forEach(link => {
        if (window.location.href.includes(link.getAttribute("href"))) {
            link.style.color = "#222";
        }
    });

   
    const buttons = document.querySelectorAll(".y-buton");

    buttons.forEach(button => {
        if (button.textContent.includes("Sepete Ekle")) {
            button.addEventListener("click", function () {
                alert("Ürün sepete eklendi!");
            });
        }
    });

    
    const form = document.querySelector(".y-iletisim-form");

    if (form) {
        form.addEventListener("submit", function (e) {

            const ad = form.querySelector('input[type="text"]');
            const email = form.querySelector('input[type="email"]');
            const mesaj = form.querySelector("textarea");

            if (
                ad.value.trim() === "" ||
                email.value.trim() === "" ||
                mesaj.value.trim() === ""
            ) {
                e.preventDefault();
                alert("Lütfen tüm alanları doldurun.");
            }
        });
    }

});
