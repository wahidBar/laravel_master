<script>
    const toggle = document.getElementById("themeToggle");
    const html = document.documentElement;

    toggle.addEventListener("click", () => {
        const current = html.getAttribute("data-theme");

        if (current === "light") {
            html.setAttribute("data-theme", "dark");
            document.body.classList.add("bg-dark", "text-black");
            toggle.innerHTML = '<i class="fas fa-sun"></i>';
        } else {
            html.setAttribute("data-theme", "light");
            document.body.classList.remove("bg-dark", "text-black");
            toggle.innerHTML = '<i class="fas fa-moon"></i>';
        }
    });
</script>
<footer class="bg-light text-white pt-3 pb-3 mt-3 shadow-lg sticky-bottom">
    <div class="container">

        <div class="row">

            <div class="col-md-4 mb-4">
                <h5 class="fw-bold text-black">MyApp</h5>
                <p class="text-muted">Platform modern untuk solusi digital bisnis Anda.</p>
            </div>

            <div class="col-md-4 mb-2">
                <h5 class="fw-bold text-black">Menu</h5>
                <ul class="list-unstyled text-muted">
                    <li><a href="#" class="text-decoration-none text-black-50">Home</a></li>
                    <li><a href="#" class="text-decoration-none text-black-50">Fitur</a></li>
                    <li><a href="#" class="text-decoration-none text-black-50">Layanan</a></li>
                </ul>
            </div>

            <div class="col-md-4 mb-2 text-black">
                <h5 class="fw-bold">Kontak</h5>
                <p class="text-black-50 mb-1"><i class="fa-solid fa-envelope"></i> support@myapp.com</p>
                <p class="text-black-50 mb-1"><i class="fa-solid fa-phone"></i> +62 812-3456-7890</p>
            </div>

        </div>

        <hr class="border-secondary">

        <p class="text-center text-white-50 mb-0">
            &copy; {{ date('Y') }} MyApp — All rights reserved.
        </p>

    </div>
</footer>
