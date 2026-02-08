<?php
$current_page = basename($_SERVER['PHP_SELF']);
?>

<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Kampung Belang Cafe & Resto</title>
    <link href="//fonts.googleapis.com/css2?family=Josefin+Sans:wght@100;200;300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style-starter.css">
    <link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
<?php include 'navbar.php'; ?>

        <!-- Reservasi Modal -->
        <div class="modal fade" id="reservasiModal" tabindex="-1" aria-labelledby="reservasiModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="reservasiModalLabel">Reservasi</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <!-- Reservasi content will be loaded here -->
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    </div>
                </div>
            </div>
        </div>

    <!-- banner section -->
    <section class="w3l-banner">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-6 banner-left d-flex align-items-center pl-lg-5">
                    <div>
                        <h3 class="text-white mb-4">Welcome to<br>
                            Kampung Belang <span class="type-js"><span class="text-js">Cafe & Resto</span></span></h3>
                        <p class="banner-text text-white">Open Everyday - <span>10 Am to 10 Pm</span>
                        </p>
                        <a class="btn btn-style-white btn-style-border mt-5" href="about.php">Learn More</a>
                    </div>
                </div>
                <div class="col-md-6 banner-right">
                    <div class="small-images">
                        <div class="ban-grid position-relative">
                            <img src="assets/images/ban4.jpg" class="img-responsive" alt="" />
                            <div class="img-ban-sec">
                                <h5>Nasi Goreng</h5>
                                <a href="menu.php" class="btn p-0">More <i class="fa fa-angle-right ml-1"
                                        aria-hidden="true"></i></a>
                            </div>
                        </div>
                        <div class="ban-grid position-relative mt-4">
                            <img src="assets/images/ban2.jpg" class="img-responsive" alt="" />
                            <div class="img-ban-sec">
                                <h5>Snack</h5>
                                <a href="menu.php" class="btn p-0">More <i class="fa fa-angle-right ml-1"
                                        aria-hidden="true"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- //banner section -->

    <!-- about section -->
    <section class="w3l-about-2 py-5">
        <div class="container py-md-5 py-4">
            <div class="row justify-content-between align-items-center pb-lg-5">
                <div class="col-lg-6 about-2-secs-right mb-lg-0 mb-5">
                    <div class="image-box inverse position-relative">
                        <div class="image-box__static">
                            <img src="assets/images/resto1.JPG" alt="" width="364" height="459">
                        </div>
                        <div class="image-box__float">
                            <img src="assets/images/Depan.JPG" alt="" width="364" height="459">
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 about-2-secs-left pl-lg-5 mt-lg-0 mt-5">
    <h3 class="title-style mb-3">Tidak ada tempat seperti<br> Kampung Belang</h3>
    <p class="mt-4" style="color: #6c757d;">Mari bergabung dengan kami di Kampung Belang, di mana setiap detik adalah kesempatan untuk menciptakan kenangan yang berharga.</p>
    <div class="address-sec d-flex align-items-center mt-5">
        <i class="fa fa-map-marker mr-4" aria-hidden="true"></i>
        <h6 style="color: #6c757d;">Jl. Mandor Tadjir No 187, <br>Kel. Curug, Kec. Bojongsari Baru, Kota Depok<br>Jawa Barat (16517)</h6>
    </div>
</div>

                </div>
            </div>
        </div>
    </section>
    <!-- //about section -->

    <!-- dishes section -->
    <section class="w3l-recipes py-5">
        <div class="container py-md-5 py-4">
            <div class="row">
                <div class="col-lg-6 recipe-left mb-md-0 mb-5">
                    <div class="section-heading mb-sm-5 mb-4">
                        <h3 class="title-style mb-2 text-white">Our Dishes</h3>
                    </div>
                    <div class="menu-sec mt-5 pt-md-4">
                        <div class="row border-dot no-gutters">
                            <div class="col-8 menu-item-name-home">
                                <h6>French Fries</h6>
                            </div>
                            <div class="col-4 menu-item-price-home text-right">
                                <h6>Rp 20.000,-</h6>
                            </div>
                        </div>
                    </div>
                    <div class="menu-sec mt-sm-5 mt-4">
                        <div class="row border-dot no-gutters">
                            <div class="col-8 menu-item-name-home">
                                <h6>Cireng Crispy</h6>
                            </div>
                            <div class="col-4 menu-item-price-home text-right">
                                <h6>Rp 20.000,-</h6>
                            </div>
                        </div>
                    </div>
                    <div class="menu-sec mt-sm-5 mt-4">
                        <div class="row border-dot no-gutters">
                            <div class="col-8 menu-item-name-home">
                                <h6>Singkong Thailand</h6>
                            </div>
                            <div class="col-4 menu-item-price-home text-right">
                                <h6>Rp 20.000,-</h6>
                            </div>
                        </div>
                    </div>
                    <a class="btn btn-style-white btn-style-border mt-5" href="menu.php">View More</a>
                </div>
                <div class="col-lg-6 recipe-right pl-5">
                    <img src="assets/images/image1.png" alt="" class="img-fluid img-responsive" />
                </div>
            </div>
        </div>
    </section>
    <!-- //dishes section -->

    <!-- specials section -->
    <section class="w3l-portfolio-8 py-5">
        <div class="portfolio-main py-md-5 py-4">
            <div class="container">
                <div class="row justify-content-center text-center">
                    <div class="col-md-8">
                        <div class="section-heading mb-sm-5 mb-4">
                            <h3 class="title-style mb-2">Best Seller</h3>
                            <p class="lead">
                                Hidangan best seller kami merupakan kombinasi sempurna antara cita rasa autentik dan sentuhan kreatifitas, siap memanjakan selera Anda.
                            </p>
                        </div>
                    </div>
                </div>
                <div class="row galler-top">
                    <div class="col-md-4 col-sm-6 protfolio-item hover14">
                        <a href="menu.php" data-lightbox="example-set" data-title="Branding Design">
                            <figure>
                                <img src="assets/images/g1.png" alt="product" class="img-fluid">
                                <div class="p-4">
                                    <a href="menu.php" class="mb-5 img-title">Gurame Dabu dabu</a>
                                </div>
                            </figure>
                        </a>
                    </div>
                    <div class="col-md-4 col-sm-6 protfolio-item hover14 mt-sm-0 mt-4">
                        <a href="menu.php" data-lightbox="example-set" data-title="Gradient Website Development">
                            <figure>
                                <img src="assets/images/g2.png" alt="product" class="img-fluid">
                                <div class="p-4">
                                    <a href="menu.php" class="mb-5 img-title">Ayam Bakar</a>
                                </div>
                            </figure>
                        </a>
                    </div>
                    <div class="col-md-4 col-sm-6 protfolio-item hover14 mt-md-0 mt-4">
                        <a href="menu.php" data-lightbox="example-set" data-title="Design and Development">
                            <figure>
                                <img src="assets/images/g3.png" alt="product" class="img-fluid">
                                <div class="p-4">
                                    <a href="menu.php" class="mb-5 img-title">Nasi Goreng</a>
                                </div>
                            </figure>
                        </a>
                    </div>
                    <div class="col-md-4 col-sm-6 protfolio-item hover14 mt-4">
                        <a href="menu.php" data-lightbox="example-set" data-title="Magazine Content Writing">
                            <figure>
                                <img src="assets/images/g4.png" alt="product" class="img-fluid">
                                <div class="p-4">
                                    <a href="menu.php" class="mb-5 img-title">Bolognese Fries</a>
                                </div>
                            </figure>
                        </a>
                    </div>
                    <div class="col-md-4 col-sm-6 protfolio-item hover14 mt-4">
                        <a href="menu.php" data-lightbox="example-set" data-title="Magazine Content Writing">
                            <figure>
                                <img src="assets/images/g5.png" alt="product" class="img-fluid">
                                <div class="p-4">
                                    <a href="menu.php" class="mb-5 img-title">Cireng Crispy</a>
                                </div>
                            </figure>
                        </a>
                    </div>
                    <div class="col-md-4 col-sm-6 protfolio-item hover14 mt-4">
                        <a href="menu.php" data-lightbox="example-set" data-title="Magazine Content Writing">
                            <figure>
                                <img src="assets/images/g6.png" alt="product" class="img-fluid">
                                <div class="p-4">
                                    <a href="menu.php" class="mb-5 img-title">Kopi Mandor</a>
                                </div>
                            </figure>
                        </a>
                    </div>
                </div>
                <div class="text-center">
                    <a href="https://drive.google.com/file/d/1vU_5o_LdcH0NIaTmRLlnpEzVVzDa7lOA/view?usp=drivesdk" class="btn btn-style-white btn-style-primary mt-lg-5 mt-2">See Our Menu</a>
                </div>
            </div>
        </div>
    </section>
    <!-- //specials section -->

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

    <!-- counter for stats -->
    <script src="assets/js/counter.js"></script>
    <!-- //counter for stats -->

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
    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.3/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

    <script>
        $(document).ready(function() {
            $('#reservasiLink').on('click', function(e) {
                e.preventDefault();
                $.get('reservasi.html', function(data) {
                    $('#reservasiModal .modal-body').html(data);
                });
            });
        });
    </script>
</body>

</html>