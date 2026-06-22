<?php
$page_title = 'Kontak - Senthic-Official';
include 'header.php';
?>

<div class="contact-page-v2">
    <!-- Hero Section -->
    <section class="contact-hero-v2" style="background-image: url('assets/images/parfum-bg.jpeg');">
        <div class="container">
            <h1 class="hero-title-v2">Hubungi Kami</h1>
            <p class="hero-subtitle-v2">Kami siap membantu Anda. Kirimkan pesan atau kunjungi kami langsung.</p>
        </div>
    </section>

    <!-- Contact Content Section -->
    <section class="contact-content-v2">
        <div class="container">
            <div class="contact-grid-v2">
                <!-- Contact Info -->
                <div class="contact-info-v2">
                    <h2 class="section-title-v2-alt">Informasi Kontak</h2>
                    <p>Jangan ragu untuk menghubungi kami melalui detail di bawah ini. Tim kami akan segera merespons
                        Anda.</p>
                    <ul class="contact-details-v2">
                        <li>
                            <i class="fas fa-map-marker-alt"></i>
                            <div>
                                <strong>Alamat</strong>
                                <span>Masjid AL Ishlah Depok RT.11/RW 2, Sukarame, Kabupaten Tasikmalaya, Jawa Barat
                                    46461</span>
                            </div>
                        </li>
                        <li>
                            <i class="fas fa-envelope"></i>
                            <div>
                                <strong>Email</strong>
                                <a href="mailto:muhammadirsanalghifari@gmail.com">muhammadirsanalghifari@gmail.com</a>
                            </div>
                        </li>
                        <li>
                            <i class="fas fa-phone-alt"></i>
                            <div>
                                <strong>Telepon</strong>
                                <a href="tel:082211605985">082211605985</a>
                            </div>
                        </li>
                    </ul>
                    <div class="contact-socials-v2">
                        <a href="#" title="Facebook"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" title="Instagram"><i class="fab fa-instagram"></i></a>
                        <a href="#" title="Twitter"><i class="fab fa-twitter"></i></a>
                    </div>
                </div>

                <!-- Contact Form -->
                <div class="contact-form-v2">
                    <h2 class="section-title-v2-alt">Kirim Pesan</h2>
                    <form action="#" method="post">
                        <div class="form-group-v2">
                            <input type="text" id="name" name="name" placeholder="Nama Anda" required>
                        </div>
                        <div class="form-group-v2">
                            <input type="email" id="email" name="email" placeholder="Email Anda" required>
                        </div>
                        <div class="form-group-v2">
                            <textarea id="message" name="message" placeholder="Pesan Anda" required></textarea>
                        </div>
                        <button type="submit" class="btn-gold">Kirim Pesan</button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- Map Section -->
    <section class="contact-map-v2">
        <div class="map-wrapper">
            <iframe
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3956.933828195155!2d108.1375781147754!3d-7.366660794683858!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e6f55d37537bf0b%3A0xfd2210de65e6e113!2sMasjid%20Al%20Islah!5e0!3m2!1sen!2sid!4v1695886815331!5m2!1sen!2sid"
                width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy"
                referrerpolicy="no-referrer-when-downgrade"></iframe>
            <div class="map-link-wrapper">
                <a href="https://www.google.com/maps/dir/?api=1&destination=-7.3666607,108.1375781" target="_blank"
                    class="btn-gold-outline">Dapatkan Arah</a>
            </div>
        </div>
    </section>
</div>

<?php include 'footer.php'; ?>