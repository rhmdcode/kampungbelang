<?php
$current_page = basename($_SERVER['PHP_SELF']);
?>

<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Kampung Belang Cafe & Resto</title>
    <link href="//fonts.googleapis.com/css2?family=Josefin+Sans:wght@100;200;300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style-starter.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jquery-datetimepicker/2.5.20/jquery.datetimepicker.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@10/dist/sweetalert2.min.css">
    <style>
        .input-wrapper {
            margin-bottom: 1rem;
        }
        .button-container {
            display: flex;
            flex-direction: column;
            align-items: start;
            gap: 10px;
        }
        .button-container a, .button-container button {
            display: inline-block;
            padding: 10px 20px;
            border: 1px solid #000;
            background-color: #f8f9fa;
            color: #000;
            text-decoration: none;
            border-radius: 5px;
        }
        .button-container a:hover, .button-container button:hover {
            background-color: #000;
            color: #fff;
        }
        #unavailable-msg {
            display: none;
            color: red;
        }
        .whatsapp-button {
        display: inline-block;
        padding: 10px 20px;
        font-size: 16px;
        color: #fff;
        background-color: #25D366;
        border: none;
        border-radius: 5px;
        text-decoration: none;
        transition: background-color 0.3s ease;
    }

    .whatsapp-button:hover {
        background-color: #20b358;
    }
    </style>
</head>

<body>
<?php include 'navbar.php'; ?>


    <!-- inner banner -->
    <div class="inner-banner">
        <section class="w3l-breadcrumb">
            <div class="container">
                <h4 class="inner-text-title font-weight-bold text-white mb-sm-3 mb-2">Reservasi</h4>
                <ul class="breadcrumbs-custom-path">
                    <li><a href="index.html">Home</a></li>
                    <li class="active"><span class="fa fa-chevron-right mx-2" aria-hidden="true"></span>Reservasi</li>
                </ul>
            </div>
        </section>
    </div>
    <!-- //inner banner -->


    <!-- Form Section -->
    <section class="w3l-contact py-5">
        <div class="container py-md-5 py-4">
            <div class="row contact-block align-items-center">
                <div class="col-md-6 contact-left">
                    <img src="assets/images/resto1.JPG" alt="" class="img-fluid img-responsive" />
                </div>
                <div class="col-md-6 contact-right mt-md-0 mt-5">
                    <h3 class="title-style mb-4">Reservasi</h3>
                    <form id="reserve-form" action="submit_reservation.php" method="post" enctype="multipart/form-data" class="signin-form">
                        <div class="form-group">
                            <label for="reservationName" class="form-label">Nama</label>
                            <input type="text" class="form-control" id="reservationName" name="reservationName" placeholder="Nama Anda" required>
                        </div>
                        <div class="form-group">
                            <label for="reservationPhone" class="form-label">Nomor Telepon</label>
                            <input type="text" class="form-control" id="reservationPhone" name="reservationPhone" placeholder="Nomor Telepon" required>
                        </div>
                        <div class="form-group">
                            <label for="reservationEmail" class="form-label">Email</label>
                            <input type="email" class="form-control" id="reservationEmail" name="reservationEmail" placeholder="Email Anda" required>
                        </div>
                        <div class="form-group">
                            <label for="reservationAddress" class="form-label">Alamat</label>
                            <input type="text" class="form-control" id="reservationAddress" name="reservationAddress" placeholder="Alamat" required>
                        </div>
                        <div class="form-group">
                            <label>Paket Acara</label>
                            <div class="select input-wrapper">
                                <select id="reservationOccasion" name="reservationOccasion" onchange="toggleCustomEvent()" required>
                                    <option value="Pilih">Pilih Paket</option>
                                    <option value="Engagement">Engagement</option>
                                    <option value="Akad">Akad</option>
                                    <option value="Intimate">Intimate Wedding</option>
                                    <option value="Other">Lainnya (Silakan sebutkan)</option>
                                </select>
                            </div>
                        </div>
                        <div id="priceContainer" style="display: none;">
                            <h2 id="price"></h2>
                        </div>
                        <div id="customEvent" style="display: none;" class="form-group">
                            <label for="customEventInput">Sebutkan acara Anda:</label>
                            <input type="text" class="form-control" id="customEventInput" name="customEventInput" placeholder="Masukkan acara Anda" />
                        </div>

                        <div class="button-container">
                            <div id="whatsappButton" style="display: none;">
                                <a href="https://wa.me/6287777242389" target="_blank">Contact for Price</a>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label for="person-count" class="form-label">Jumlah Orang</label>
                            <input type="number" class="form-control" id="person-count" name="person-count" placeholder="Jumlah Orang" required>
                        </div>
                        <div class="form-group">
                            <label for="datepicker" class="form-label">Tanggal</label>
                            <input type="text" class="form-control" id="datepicker" name="datepicker" placeholder="Tanggal" required>
                        </div>
                        <div class="form-group">
                            <label for="startTimepicker" class="form-label">Waktu Mulai</label>
                            <input type="text" class="form-control" id="startTimepicker" name="startTimepicker" placeholder="Waktu Mulai" required>
                        </div>
                        <div class="form-group">
                            <label for="endTimepicker" class="form-label">Waktu Selesai</label>
                            <input type="text" class="form-control" id="endTimepicker" name="endTimepicker" placeholder="Waktu Selesai" required>
                        </div>
                        <div id="unavailable-msg">Tanggal atau waktu tersebut tidak tersedia, silakan hubungi admin melalui 
                            <a href="https://wa.me/6287777242389" target="_blank" class="whatsapp-button">WhatsApp</a>.</div>
                        <div class="form-group">
                            <label for="transferProofInput">Upload Bukti Transfer:</label>
                            <input type="file" class="form-control" id="transferProofInput" name="transferProofInput" required />
                        </div>
                        <div class="form-group">
                            <h4>Rekening Kampung Belang</h4>
                            <p>Nama Pemilik Rekening: NURHAYATI</p>
                            <p>Nomor Rekening: 5007007402</p>
                            <p>Nama Bank: Bank BCA</p>
                        </div>
                        <div class="button-container">
                            <button type="submit" class="btn btn-style mt-3">Kirim</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <?php include 'foooter.php'; ?>

    <!-- Js scripts -->
    <!-- move top -->
    <button onclick="topFunction()" id="movetop" title="Ke atas">
        <span class="fa fa-level-up" aria-hidden="true"></span>
    </button>
    <script>
        // Saat pengguna menggulir ke bawah 20px dari atas dokumen, tampilkan tombol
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

        // Saat pengguna mengklik tombol, gulir ke atas dokumen
        function topFunction() {
            document.body.scrollTop = 0;
            document.documentElement.scrollTop = 0;
        }

        function toggleCustomEvent() {
            var select = document.getElementById("reservationOccasion");
            var customEvent = document.getElementById("customEvent");
            var priceContainer = document.getElementById("priceContainer");
            var whatsappButton = document.getElementById("whatsappButton");

            if (select.value === "Other") {
                customEvent.style.display = "block";
                priceContainer.style.display = "none";
                whatsappButton.style.display = "block";
            } else if (select.value === "Pilih") {
                customEvent.style.display = "none";
                priceContainer.style.display = "none";
                whatsappButton.style.display = "none";
            } else {
                customEvent.style.display = "none";
                priceContainer.style.display = "block";
                whatsappButton.style.display = "none";
                document.getElementById("price").innerText = "Harga untuk " + select.value + ": Rp 2,000,000";
            }
        }
    </script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.3/jquery.validate.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-datetimepicker/2.5.20/jquery.datetimepicker.full.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@10"></script>
    <script>
        $(document).ready(function(){
            'use strict';
            $('#datepicker').datetimepicker({
                timepicker: false,
                format: 'Y-m-d'
            });
            $('#startTimepicker').datetimepicker({
                datepicker: false,
                format: 'H:i'
            });
            $('#endTimepicker').datetimepicker({
                datepicker: false,
                format: 'H:i'
            });

            $("#reserve-form").validate({
                rules:{
                    reservationName:{required: true},
                    reservationPhone:{required: true, number:true, minlength:8},
                    reservationEmail:{required: true, email:true},
                    reservationOccasion:{required: true},
                    startTimepicker:{required: true},
                    endTimepicker:{required: true},
                    datepicker:{required: true},
                    transferProofInput:{required: true}
                },
                submitHandler: function (form) {
                    var datepicker = $("#datepicker").val();
                    var startTimepicker = $("#startTimepicker").val();
                    var endTimepicker = $("#endTimepicker").val();
                    checkAvailability(datepicker, startTimepicker, endTimepicker, function(isAvailable) {
                        if (isAvailable) {
                            $.ajax({
                                url: form.action,
                                type: form.method,
                                data: new FormData(form),
                                contentType: false,
                                processData: false,
                                success: function(response) {
                                    Swal.fire({
                                        title: 'Sukses!',
                                        text: 'Reservasi Anda telah berhasil.',
                                        icon: 'success',
                                        confirmButtonText: 'OK'
                                    }).then(() => {
                                        window.location.href = "reservasi.php";
                                    });
                                },
                                error: function() {
                                    Swal.fire({
                                        title: 'Error!',
                                        text: 'Terjadi kesalahan dalam memproses permintaan Anda.',
                                        icon: 'error',
                                        confirmButtonText: 'OK'
                                    });
                                }
                            });
                        } else {
                            $('#unavailable-msg').show();
                        }
                    });
                }
            });
        });

        function checkAvailability(date, startTime, endTime, callback) {
            $.ajax({
                url: 'check_availability.php',
                type: 'post',
                data: {
                    date: date,
                    startTime: startTime,
                    endTime: endTime
                },
                success: function(response) {
                    var result = JSON.parse(response);
                    callback(result.isAvailable);
                },
                error: function() {
                    callback(false);
                }
            });
        }

        function toggleCustomEvent() {
    var select = document.getElementById("reservationOccasion");
    var customEvent = document.getElementById("customEvent");
    var priceContainer = document.getElementById("priceContainer");
    var whatsappButton = document.getElementById("whatsappButton");
    var price = document.getElementById("price");

    var prices = {
        "Engagement": "Rp 10.750.000",
        "Akad": "Rp 18.500.000",
        "Intimate": "Rp 59.900.000"
    };

    if (select.value === "Other") {
        customEvent.style.display = "block";
        priceContainer.style.display = "none";
        whatsappButton.style.display = "block";
    } else if (select.value === "Pilih") {
        customEvent.style.display = "none";
        priceContainer.style.display = "none";
        whatsappButton.style.display = "none";
    } else {
        customEvent.style.display = "none";
        priceContainer.style.display = "block";
        whatsappButton.style.display = "none";
        price.innerText = "Harga untuk " + select.value + ": " + prices[select.value];
    }
}

    </script>

    <!-- common jquery plugin -->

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

    <!--bootstrap-->
    <script src="assets/js/bootstrap.min.js"></script>
    <!-- //bootstrap-->
</body>

</html>
