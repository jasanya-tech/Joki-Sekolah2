<footer class="footer-custom">
    <div class="footer-container">
        <div class="footer-left">
            <img src="logosma.png" alt="Logo SMA MUHAMMADIYAH 15 JAKARTA" class="footer-logo">
            <div class="footer-school-name">SMA MUHAMMADIYAH 15 JAKARTA</div>
        </div>
        <div class="footer-divider"></div>
            <div class="footer-right">
                <a href="https://wa.me/6285779621339?text=Halo%20Admin,%20saya%20" target="_blank" class="footer-social">
                    <img src="whatsapp.jpg" alt="WhatsApp" class="social-icon">
                    <span class="social-name">WhatsApp</span>
                </a>
                <a href="https://instagram.com/smamuh15jkt" target="_blank" class="footer-social">
                    <img src="instagram.png" alt="Instagram" class="social-icon">
                    <span class="social-name">Instagram</span>
                </a>
                <a href="https://mail.google.com/mail/u/0/?view=cm&tf=1&fs=1&to=cs@smamuh15jkt.sch.id" target="_blank" class="footer-social">
                    <img src="email.png" alt="Email" class="social-icon">
                    <span class="social-name">cs@smamuh15jkt.sch.id</span>
                </a>

                <div class="footer-address">
                    <p>Jl. Anggrek Neli Murni No.1 B-C, Kemanggisan, Palmerah, Jakarta Barat, 11480</p>
                </div>
            </div>
            <div class="footer-divider"></div>
                <div class="footer-map">
                    <iframe
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3966.580822457636!2d106.79290987402476!3d-6.186809760615136!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69f6bfc8fb8c35%3A0x5a16c72a26b6870c!2sSMA%20Muhammadiyah%2015%20Jakarta%20(MUHIS)!5e0!3m2!1sid!2sid!4v1750228738619!5m2!1sid!2sid"
                        width="300" height="200" style="border:0;" allowfullscreen="" loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade">
                    </iframe>
                </div>
            </div>
        </div>
    <div class="footer-copyright">
        Copyright &copy; 2025 - <?= $d->nama ?>
    </div>
</footer>


    <script>
        let slides = document.querySelectorAll('.banner-slide');
        let dots = document.querySelectorAll('.dot');
        let current = 0;

        function showSlide(index) {
            slides.forEach((slide, i) => {
                slide.classList.remove('active');
                if (i === index) slide.classList.add('active');
            });
            dots.forEach((dot, i) => {
                dot.classList.remove('active');
                if (i === index) dot.classList.add('active');
            });
            current = index;
        }

        function nextSlide() {
            let next = (current + 1) % slides.length;
            showSlide(next);
        }

        function prevSlide() {
            let prev = (current - 1 + slides.length) % slides.length;
            showSlide(prev);
        }

        function currentSlide(index) {
            showSlide(index);
        }

        showSlide(current);
        let autoSlide = setInterval(nextSlide, 5000);

        function resetAutoSlide() {
            clearInterval(autoSlide);
            autoSlide = setInterval(nextSlide, 5000);
        }

        document.querySelector('.banner-next').addEventListener('click', () => {
            nextSlide();
            resetAutoSlide();
        });

        document.querySelector('.banner-prev').addEventListener('click', () => {
            prevSlide();
            resetAutoSlide();
        });
    </script>

</body>
</html>