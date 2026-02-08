<?php
$current_page = basename($_SERVER['PHP_SELF']);
?>

<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Privacy Policy - Kampung Belang Cafe & Resto</title>
    <link href="//fonts.googleapis.com/css2?family=Josefin+Sans:wght@100;200;300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style-starter.css">
</head>

<body>
    <?php include 'navbar.php'; ?>

    <!-- inner banner -->
    <div class="inner-banner">
        <section class="w3l-breadcrumb">
            <div class="container">
                <h4 class="inner-text-title font-weight-bold text-white mb-sm-3 mb-2">Privacy Policy</h4>
                <ul class="breadcrumbs-custom-path">
                    <li><a href="index.php">Home</a></li>
                    <li class="active"><span class="fa fa-chevron-right mx-2" aria-hidden="true"></span>Privacy Policy</li>
                </ul>
            </div>
        </section>
    </div>
    <!-- //inner banner -->

    <!-- Privacy Policy Section -->
    <section class="w3l-privacy-policy">
        <div class="container">
            <div class="section-title">
                <h2>Kebijakan Privasi</h2>
            </div>
            <p>Terima kasih telah mengunjungi Cafe and Resto Kampung Belang ("Situs"). Kami sangat menghargai privasi Anda dan bertekad untuk melindungi informasi pribadi Anda. Kebijakan Privasi ini menjelaskan bagaimana kami mengumpulkan, menggunakan, dan (dalam beberapa kasus) mengungkapkan informasi pribadi Anda. Silakan baca dengan seksama untuk memahami langkah-langkah yang kami ambil untuk melindungi informasi Anda.</p>

            <h3>Pengumpulan Informasi</h3>
            <p>Kami mengumpulkan informasi pribadi Anda ketika Anda memesan produk atau layanan kami melalui Situs. Informasi yang kami kumpulkan dapat mencakup nama, alamat email, nomor telepon, alamat pengiriman, dan rincian pembayaran.</p>

            <h3>Penggunaan Informasi</h3>
            <p>Informasi yang Anda berikan digunakan untuk memproses pesanan Anda, memberikan layanan pelanggan, dan menyampaikan informasi tentang produk atau layanan kami. Kami juga dapat menggunakan informasi tersebut untuk penelitian demografi dan pengiriman komunikasi pemasaran, sesuai dengan persetujuan Anda.</p>

            <h3>Pengungkapan Informasi</h3>
            <p>Kami dapat mengungkapkan informasi pribadi Anda kepada pihak ketiga yang membantu kami dalam operasional bisnis, seperti penyedia layanan pengiriman atau analisis data. Informasi Anda juga dapat diungkapkan jika diperlukan oleh hukum atau untuk melindungi hak-hak kami atau keamanan orang lain.</p>

            <h3>Keamanan Data</h3>
            <p>Kami mengambil langkah-langkah keamanan fisik, elektronik, dan prosedural yang sesuai untuk melindungi informasi pribadi Anda dari akses yang tidak sah atau pengungkapan yang tidak sah.</p>

            <h3>Cookies</h3>
            <p>Situs kami menggunakan cookies untuk meningkatkan pengalaman pengguna dan memungkinkan fungsionalitas tertentu, seperti pengelolaan keranjang belanja. Anda dapat mengatur browser Anda untuk menolak semua cookies atau memberi tahu Anda ketika cookie dikirim. Namun, ini dapat mempengaruhi beberapa fitur Situs kami.</p>

            <h3>Perubahan Kebijakan</h3>
            <p>Kami dapat memperbarui Kebijakan Privasi ini dari waktu ke waktu. Perubahan tersebut akan diposting di Situs ini dengan tanggal yang diperbarui.</p>

            <p>Terakhir Diperbarui: 18-06-2024</p>
        </div>
    </section>
    <!-- //Privacy Policy Section -->

    <?php include 'foooter.php'; ?>
    <!-- Js scripts -->
    <!-- move top -->
    <button onclick="topFunction()" id="movetop" title="Go to top">
        <span class="fa fa-level-up" aria-hidden="true"></span>
    </button>
    <script>
        // When the user scrolls down 20px from the top of the document, show the button
        window.onscroll = function () {
            scrollFunction()
        };

        function scrollFunction() {
            if (document.body.scrollTop > 20 || document.documentElement.scrollTop > 20) {
                document.getElementById("movetop").style.display = "block";
            } else {
                document.getElementById("movetop").style.display = "none";
            }
        }

        // When the user clicks on the button, scroll to the top of the document
        function topFunction() {
            document.body.scrollTop = 0;
            document.documentElement.scrollTop = 0;
        }
    </script>
    <!-- //move top -->

    <!-- common jquery plugin -->
    <script src="assets/js/jquery-3.3.1.min.js"></script>
    <!-- //common jquery plugin -->

    <!-- magnific popup -->
    <script src="assets/js/jquery.magnific-popup.min.js"></script>
    <script>
        $(document).ready(function () {
            $('.popup-with-zoom-anim').magnificPopup({
                type: 'inline',

                fixedContentPos: false,
                fixedBgPos: true,

                overflowY: 'auto',

                closeBtnInside: true,
                preloader: false,

                midClick: true,
                removalDelay: 300,
                mainClass: 'my-mfp-zoom-in'
            });

            $('.popup-with-move-anim').magnificPopup({
                type: 'inline',

                fixedContentPos: false,
                fixedBgPos: true,

                overflowY: 'auto',

                closeBtnInside: true,
                preloader: false,

                midClick: true,
                removalDelay: 300,
                mainClass: 'my-mfp-slide-bottom'
            });
        });
    </script>
    <!-- //magnific popup -->

    <!-- theme switch js (light and dark)-->
    <script src="assets/js/theme-change.js"></script>
    <script>
        function autoType(elementClass, typingSpeed) {
            var thhis = $(elementClass);
            thhis.css({
                "position": "relative",
                "display": "inline-block"
            });
            thhis.prepend('<div class="cursor" style="right: initial; left:0;"></div>');
            thhis = thhis.find(".text-js");
            var text = thhis.text().trim().split('');
            var amntOfChars = text.length;
            var newString = "";
            thhis.text("|");
            setTimeout(function () {
                thhis.css("opacity", 1);
                thhis.prev().removeAttr("style");
                thhis.text("");
                for (var i = 0; i < amntOfChars; i++) {
                    (function (i, char) {
                        setTimeout(function () {
                            newString += char;
                            thhis.text(newString);
                        }, i * typingSpeed);
                    })(i + 1, text[i]);
                }
            }, 1500);
        }

        $(document).ready(function () {
            // Now to start autoTyping just call the autoType function with the 
            // class of outer div
            // The second paramter is the speed between each letter is typed.   
            autoType(".type-js", 200);
        });
    </script>
    <!-- //theme switch js (light and dark)-->

    <!-- MENU-JS -->
    <script>
        $(window).on("scroll", function () {
            var scroll = $(window).scrollTop();

            if (scroll >= 80) {
                $("#site-header").addClass("nav-fixed");
            } else {
                $("#site-header").removeClass("nav-fixed");
            }
        });

        //Main navigation Active Class Add Remove
        $(".navbar-toggler").on("click", function () {
            $("header").toggleClass("active");
        });
        $(document).on("ready", function () {
            if ($(window).width() > 991) {
                $("header").removeClass("active");
            }
            $(window).on("resize", function () {
                if ($(window).width() > 991) {
                    $("header").removeClass("active");
                }
            });
        });
    </script>
    <!-- //MENU-JS -->

    <!-- disable body scroll which navbar is in active -->
    <script>
        $(function () {
            $('.navbar-toggler').click(function () {
                $('body').toggleClass('noscroll');
            })
        });
    </script>
    <!-- //disable body scroll which navbar is in active -->

    <!--bootstrap-->
    <script src="assets/js/bootstrap.min.js"></script>
    <!-- //bootstrap-->
    <!-- //Js scripts -->
</body>

</html>
