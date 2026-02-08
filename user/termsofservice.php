<?php
$current_page = basename($_SERVER['PHP_SELF']);
?>

<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Syarat dan Ketentuan - Cafe & Resto Kampung Belang</title>
    <link href="//fonts.googleapis.com/css2?family=Josefin+Sans:wght@100;200;300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style-starter.css">
</head>

<body>
    <?php include 'navbar.php'; ?>

    <!-- inner banner -->
    <div class="inner-banner">
        <section class="w3l-breadcrumb">
            <div class="container">
                <h4 class="inner-text-title font-weight-bold text-white mb-sm-3 mb-2">Terms Of Service</h4>
                <ul class="breadcrumbs-custom-path">
                    <li><a href="index.php">Beranda</a></li>
                    <li class="active"><span class="fa fa-chevron-right mx-2" aria-hidden="true"></span>Terms Of Service</li>
                </ul>
            </div>
        </section>
    </div>
    <!-- //inner banner -->

    <!-- Syarat dan Ketentuan Section -->
    <section class="w3l-terms">
        <div class="container">
            <div class="section-title">
                <h2>Syarat dan Ketentuan</h2>
            </div>
            <p>Selamat datang di Cafe & Resto Kampung Belang ("Situs"). Harap baca dengan seksama syarat dan ketentuan ("Syarat") ini sebelum menggunakan Situs.</p>

            <h3>Penerimaan Syarat</h3>
            <p>Dengan mengakses atau menggunakan Situs dalam bentuk apapun, termasuk tetapi tidak terbatas pada mengunjungi atau menjelajahi Situs atau memberikan konten atau materi lainnya ke Situs, Anda setuju untuk terikat oleh Syarat ini.</p>

            <h3>Penggunaan Situs</h3>
            <p>Situs ini memungkinkan Anda untuk...</p>
            <ul>
                <li>Melihat informasi tentang produk dan layanan kami.</li>
                <li>Membuat reservasi atau pesanan.</li>
                <li>Mengakses informasi lain yang kami sediakan.</li>
            </ul>
            <p>Anda bertanggung jawab untuk memastikan bahwa penggunaan Anda terhadap Situs ini sesuai dengan semua hukum, peraturan, dan Syarat ini.</p>

            <h3>Hak Kekayaan Intelektual</h3>
            <p>Situs ini dan konten, fitur, dan fungsionalitas aslinya dimiliki oleh Cafe & Resto Kampung Belang dan dilindungi oleh hukum hak cipta, merek dagang, paten, rahasia dagang, dan hak kekayaan intelektual atau hak milik lainnya yang berlaku secara internasional.</p>

            <h3>Tautan ke Situs Lain</h3>
            <p>Situs kami mungkin berisi tautan ke situs web atau layanan pihak ketiga yang tidak dimiliki atau dikendalikan oleh Cafe & Resto Kampung Belang. Kami tidak memiliki kontrol atas, dan tidak bertanggung jawab atas, konten, kebijakan privasi, atau praktik situs web atau layanan pihak ketiga tersebut.</p>

            <h3>Perubahan pada Syarat</h3>
            <p>Kami berhak, atas kebijakan kami sendiri, untuk mengubah atau mengganti Syarat ini kapan saja. Jika revisi tersebut bersifat materi, kami akan berusaha memberikan pemberitahuan setidaknya 30 hari sebelum syarat baru tersebut berlaku. Apa yang merupakan perubahan materi akan ditentukan atas kebijakan kami sendiri.</p>

            <h3>Hubungi Kami</h3>
            <p>Jika Anda memiliki pertanyaan tentang Syarat ini, silakan hubungi kami:</p>
            <p><strong>Cafe & Resto Kampung Belang</strong></p>
            <p>Alamat:  Jl. Mandor Tadjir No 187, Bojongsari Baru, Depok
            Indonesia.</p>
            <p>Email: kampungbelang.resto@gmail.com</p>
            <p>Telepon: +6287777242389 (Admin) </p>
        </div>
    </section>
    <!-- //Syarat dan Ketentuan Section -->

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
        });
    </script>
    <!-- //disable body scroll which navbar is in active -->

    <!--bootstrap-->
    <script src="assets/js/bootstrap.min.js"></script>
    <!-- //bootstrap-->
    <!-- //Js scripts -->
</body>

</html>
