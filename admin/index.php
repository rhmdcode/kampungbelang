<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>Kampung Belang</title>

    <!-- Custom fonts for this template-->
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
        rel="stylesheet">

    <!-- Custom styles for this template-->
    <link href="css/sb-admin-2.min.css" rel="stylesheet">

    <!-- Bootstrap CSS -->
    <link href="vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">

</head>

<body id="page-top">

    <!-- Page Wrapper -->
    <div id="wrapper">

    <?php include 'navside.php'; ?>

                <!-- Begin Page Content -->
                <div class="container-fluid">

                    <!-- Page Heading -->
                    <div class="d-sm-flex align-items-center justify-content-between mb-4">
                        <h1 class="h3 mb-0 text-gray-800">Dashboard</h1>
                    </div>

                    <!-- Data Table -->
                    <div class="row">
                        <div class="col-lg-12 mb-4">
                            <div class="card shadow mb-4">
                                <div class="card-header py-3">
                                    <h6 class="m-0 font-weight-bold text-primary">Data Table</h6>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                                            <thead>
                                                <tr>
                                                    <th>ID</th>
                                                    <th>Nama</th>
                                                    <th>No HP</th>
                                                    <th>Email</th>
                                                    <th>Alamat</th>
                                                    <th>Acara</th>
                                                    <th>Acara Lainnya</th>
                                                    <th>Jumlah Orang</th>
                                                    <th>Tanggal Acara</th>
                                                    <th>Waktu Mulai Acara</th>
                                                    <th>Waktu Berakhir Acara</th>
                                                    <th>Bukti Transfer</th>
                                                    <th>Di Pesan Pada Tanggal</th>
                                                    <th>Status</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                // Include your database connection
                                                include 'koneksi.php';

                                                // Fetch data from the table
                                                $sql = "SELECT * FROM reservations";
                                                $result = $conn->query($sql);

                                                if ($result->num_rows > 0) {
                                                    while($row = $result->fetch_assoc()) {
                                                        echo "<tr>
                                                            <td>" . $row["id"] . "</td>
                                                            <td>" . $row["name"] . "</td>
                                                            <td>" . $row["phone"] . "</td>
                                                            <td>" . $row["email"] . "</td>
                                                            <td>" . $row["address"] . "</td>
                                                            <td>" . $row["occasion"] . "</td>
                                                            <td>" . $row["custom_event"] . "</td>
                                                            <td>" . $row["person_count"] . "</td>
                                                            <td>" . $row["date"] . "</td>
                                                            <td>" . $row["start_time"] . "</td>
                                                            <td>" . $row["end_time"] . "</td>
                                                            <td>
                                                            <button type='button' class='btn btn-primary' data-toggle='modal' data-target='#imageModal' data-image='../user/uploads/" . $row["transfer_proof"] . "'>
                                                                View
                                                            </button>
                                                            <button type='button' class='btn btn-success' onclick='verifyPayment(" . $row["id"] . ")'>Verify</button>
                                                            <button type='button' class='btn btn-danger' onclick='rejectPayment(" . $row["id"] . ")'>Reject</button>
                                                        </td>                                                        
                                                            <td>" . $row["created_at"] . "</td>
                                                            <td>" . $row["status"] . "</td>
                                                        </tr>";
                                                    }
                                                } else {
                                                    echo "<tr><td colspan='14'>No data found</td></tr>";
                                                }

                                                $conn->close();
                                                ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
                <!-- /.container-fluid -->

            </div>
            <!-- End of Main Content -->

            <!-- Footer -->
            <footer class="sticky-footer bg-white">
                <div class="container my-auto">
                    <div class="copyright text-center my-auto">
                        <span>Copyright &copy; Your Website 2021</span>
                    </div>
                </div>
            </footer>
            <!-- End of Footer -->

        </div>
        <!-- End of Content Wrapper -->

    </div>
    <!-- End of Page Wrapper -->

    <!-- Scroll to Top Button-->
    <a class="scroll-to-top rounded" href="#page-top">
        <i class="fas fa-angle-up"></i>
    </a>

    <!-- Image Modal -->
    <div class="modal fade" id="imageModal" tabindex="-1" role="dialog" aria-labelledby="imageModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="imageModalLabel">Bukti Transfer</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <img id="modalImage" src="" alt="Transfer Proof" class="img-fluid">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap core JavaScript-->
    <script src="vendor/jquery/jquery.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

    <!-- Core plugin JavaScript-->
    <script src="vendor/jquery-easing/jquery.easing.min.js"></script>

    <!-- Custom scripts for all pages-->
    <script src="js/sb-admin-2.min.js"></script>

    <script>
        $('#imageModal').on('show.bs.modal', function (event) {
            var button = $(event.relatedTarget);
            var imageUrl = button.data('image');
            var modal = $(this);
            modal.find('#modalImage').attr('src', imageUrl);
        });
    </script>
<script>
    function verifyPayment(id) {
        if (confirm('Are you sure you want to verify this payment?')) {
            $.post('verify_payment.php', { id: id }, function(response) {
                alert(response);
                location.reload();
            });
        }
    }

    function rejectPayment(id) {
        if (confirm('Are you sure you want to reject this payment?')) {
            $.post('reject_payment.php', { id: id }, function(response) {
                alert(response);
                location.reload();
            });
        }
    }
</script>

</body>

</html>
