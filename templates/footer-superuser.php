<!--footer-->
<footer>
    <div class="w-[95%] mx-auto mb-9">
        <div class="flex items-center justify-between bg-green3 h-[108px] px-10 py-[30px] rounded-[20px]">
            <div class="flex items-center justify-center">
                <img class="" src="../img/logo-sep.svg" alt="#">
                <img class="" src="../img/Sepehr.svg" alt="">
            </div>
            <div class="border-t border-dark2 w-[200px]"></div>
            <div class="flex gap-x-7 text-xl">
                <a href="#">صفحه ورود</a>
                <a href="#">ارتباط با مدیریت</a>
                <a href="#">دیکشنری</a>
            </div>
            <div class="border-t border-dark2 w-[200px]"></div>
            <div class="flex gap-x-4">
                <a class="flex items-center justify-center w-12 h-12 bg-brown2 rounded-full" href="#">
                    <img src="../img/telegram.svg" alt="test">
                </a>
                <a class="flex items-center justify-center w-12 h-12 bg-brown2 rounded-full" href="#">
                    <img src="../img/twitter.svg" alt="test">
                </a>
                <a class="flex items-center justify-center w-12 h-12 bg-brown2 rounded-full" href="#">
                    <img src="../img/instagram.svg" alt="test">
                </a>
            </div>
        </div>
    </div>
    <p class="text-gray-400 text-center text-lg pb-5">
        طراحی و کد نویسی توسط
        <span class="text-white mr-1 underline">امیر توانا</span>
    </p>
</footer>


<script src="../js/swiper-bundle.min.js"></script>
<script src="../js/word-effect.js"></script>


<!--show navlink-->
<script>
    document.querySelectorAll('.nav-link').forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();

            document.querySelectorAll('.nav-link').forEach(l => l.classList.remove('active-nav'));

            this.classList.add('active-nav');

            const targetId = this.getAttribute('href');
            const targetElement = document.querySelector(targetId);

            targetElement.scrollIntoView({
                behavior: 'smooth'
            });
        });
    });
</script>
<!--show navbar-->
<script>
    let lastScrollTop = 0;
    const header = document.getElementById('header');
    const hideScrollThreshold = 120;

    window.addEventListener('scroll', function() {
        const currentScroll = window.pageYOffset || document.documentElement.scrollTop;

        if (currentScroll > hideScrollThreshold) {
            if (currentScroll > lastScrollTop) {
                header.style.transform = 'translateY(-140%)';
            } else {
                header.style.transform = 'translateY(0)';
            }
        } else {
            header.style.transform = 'translateY(0)';
        }

        lastScrollTop = currentScroll <= 0 ? 0 : currentScroll;

    });
</script>

</body>
</html>