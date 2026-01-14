<?php
session_start();
include "../config/database.php";

$query = "
SELECT
    t.id AS id_transaksi,
    t.total_harga,
    t.tanggal,
    u.username,
    GROUP_CONCAT(m.n_menu SEPARATOR ', ') AS menu_list,
    GROUP_CONCAT(ti.jumlah SEPARATOR ', ') AS jumlah_list,
    GROUP_CONCAT(ti.subtotal SEPARATOR ', ') AS subtotal_list,
     GROUP_CONCAT(ti.payment_method SEPARATOR ', ') AS payment_method,  -- Ambil dari transaksi_item
    GROUP_CONCAT(ti.courier_method SEPARATOR ', ') AS courier_method  -- Ambil dari transaksi_item
FROM transaksi t
JOIN user u ON u.id = t.id_user
JOIN transaksi_item ti ON ti.id_transaksi = t.id
JOIN menu m ON m.id = ti.id_menu
GROUP BY t.id
ORDER BY t.id DESC
";


$users = mysqli_query($conn, "SELECT id, username FROM user");
$menus = mysqli_query($conn, "SELECT id, n_menu, h_menu FROM menu");

$result = mysqli_query($conn, $query);
?>


<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>SB Admin 2 - Dashboard</title>

    <!-- Custom fonts for this template-->
    <link href="../public/vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link
        href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
        rel="stylesheet">

    <!-- Custom styles for this template-->
    <link href="../public/css/sb-admin-2.min.css" rel="stylesheet">

</head>

<body id="page-top">

    <!-- Page Wrapper -->
    <div id="wrapper">

        <!-- Sidebar -->
        <ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

            <!-- Sidebar - Brand -->
            <a class="sidebar-brand d-flex align-items-center justify-content-center" href="index.html">
                <div class="sidebar-brand-icon rotate-n-15">
                    <i class="fas fa-laugh-wink"></i>
                </div>
                <div class="sidebar-brand-text mx-3">SB Admin <sup>2</sup></div>
            </a>

            <!-- Divider -->
            <hr class="sidebar-divider my-0">

            <!-- Nav Item - Dashboard -->
            <li class="nav-item active">
                <a class="nav-link" href="index.php">
                    <i class="fas fa-fw fa-tachometer-alt"></i>
                    <span>Transaksi</span></a>
            </li>

            <!-- Divider -->
            <hr class="sidebar-divider">

            <li class="nav-item active">
                <a class="nav-link" href="menu.php">
                    <i class="fas fa-fw fa-list"></i>
                    <span>Menu</span></a>
            </li>

            <hr class="sidebar-divider">
            <li class="nav-item active">
                <a class="nav-link" href="user.php">
                    <i class="fas fa-fw fa-list"></i>
                    <span>User</span></a>
            </li>

            <!-- Sidebar Toggler (Sidebar) -->
            <div class="text-center d-none d-md-inline">
                <button class="rounded-circle border-0" id="sidebarToggle"></button>
            </div>


        </ul>
        <!-- End of Sidebar -->

        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">

            <!-- Main Content -->
            <div id="content">

                <!-- Topbar -->
                <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">

                    <!-- Sidebar Toggle (Topbar) -->
                    <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
                        <i class="fa fa-bars"></i>
                    </button>

                    <!-- Topbar Search -->
                    <form
                        class="d-none d-sm-inline-block form-inline mr-auto ml-md-3 my-2 my-md-0 mw-100 navbar-search">
                        <div class="input-group">
                            <input type="text" class="form-control bg-light border-0 small" placeholder="Search for..."
                                aria-label="Search" aria-describedby="basic-addon2">
                            <div class="input-group-append">
                                <button class="btn btn-primary" type="button">
                                    <i class="fas fa-search fa-sm"></i>
                                </button>
                            </div>
                        </div>
                    </form>

                    <!-- Topbar Navbar -->
                    <ul class="navbar-nav ml-auto">

                        <!-- Nav Item - Search Dropdown (Visible Only XS) -->
                        <li class="nav-item dropdown no-arrow d-sm-none">
                            <a class="nav-link dropdown-toggle" href="#" id="searchDropdown" role="button"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="fas fa-search fa-fw"></i>
                            </a>
                            <!-- Dropdown - Messages -->
                            <div class="dropdown-menu dropdown-menu-right p-3 shadow animated--grow-in"
                                aria-labelledby="searchDropdown">
                                <form class="form-inline mr-auto w-100 navbar-search">
                                    <div class="input-group">
                                        <input type="text" class="form-control bg-light border-0 small"
                                            placeholder="Search for..." aria-label="Search"
                                            aria-describedby="basic-addon2">
                                        <div class="input-group-append">
                                            <button class="btn btn-primary" type="button">
                                                <i class="fas fa-search fa-sm"></i>
                                            </button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </li>



                        <div class="topbar-divider d-none d-sm-block"></div>

                        <!-- Nav Item - User Information -->
                        <li class="nav-item dropdown no-arrow">
                            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <span class="mr-2 d-none d-lg-inline text-gray-600 small"><?= $_SESSION['username'] ?></span>
                                <img class="img-profile rounded-circle"
                                    src="img/undraw_profile.svg">
                            </a>
                            <!-- Dropdown - User Information -->
                            <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in"
                                aria-labelledby="userDropdown">
                                <div class="dropdown-divider"></div>
                                <a class="dropdown-item" href="../user/logout.php">
                                    <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i>
                                    Logout
                                </a>
                            </div>
                        </li>

                    </ul>

                </nav>
                <!-- End of Topbar -->

                <!-- Begin Page Content -->
                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h3 class="m-0 font-weight-bold text-primary">List Transaksi</h3>
                        <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#exampleModal">
                            Tambah Pesanan +
                        </button>

                        <div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-hidden="true">
                            <div class="modal-dialog modal-xl" role="document">
                                <form id="formCreate" action="transaksi_create.php" method="POST">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Tambah Pesanan</h5>
                                            <button type="button" class="close" data-dismiss="modal">&times;</button>
                                        </div>
                                        <div class="modal-body">
                                            <!-- Pilih User -->
                                            <div class="form-group">
                                                <label>Username</label>
                                                <select name="id_user" class="form-control" required>
                                                    <?php while ($u = mysqli_fetch_assoc($users)): ?>
                                                        <option value="<?= $u['id'] ?>"><?= htmlspecialchars($u['username']) ?></option>
                                                    <?php endwhile; ?>
                                                </select>
                                            </div>

                                            <!-- Container Item Dinamis -->
                                            <div id="itemsContainer">
                                                <div class="item-row row align-items-end">
                                                    <div class="col-md-6 form-group">
                                                        <label>Menu</label>
                                                        <select name="id_menu[]" class="form-control id_menu" required>
                                                            <?php
                                                            mysqli_data_seek($menus, 0); // Reset pointer
                                                            while ($m = mysqli_fetch_assoc($menus)): ?>
                                                                <option value="<?= $m['id'] ?>" data-harga="<?= $m['h_menu'] ?>">
                                                                    <?= htmlspecialchars($m['n_menu']) ?> — <?= number_format($m['h_menu']) ?>
                                                                </option>
                                                            <?php endwhile; ?>
                                                        </select>
                                                    </div>
                                                    <div class="col-md-3 form-group">
                                                        <label>Jumlah</label>
                                                        <input type="number" name="jumlah[]" class="form-control jumlah" min="1" value="1" required>
                                                    </div>
                                                    <div class="col-md-2 form-group">
                                                        <label>Subtotal</label>
                                                        <input type="text" class="form-control subtotal" readonly>
                                                    </div>
                                                    <div class="col-md-1">
                                                        <button type="button" class="btn btn-danger btn-remove">-</button>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="mt-2">
                                                <button type="button" id="addItem" class="btn btn-success">Tambah Menu</button>
                                            </div>

                                            <hr>

                                            <!-- Pilih Metode Pembayaran -->
                                            <div class="form-group">
                                                <label>Metode Pembayaran</label>
                                                <select name="payment_method" class="form-control" required>
                                                    <option value="dana">Dana</option>
                                                    <option value="ovo">OVO</option>
                                                    <option value="gopay">GOPAY</option>
                                                </select>
                                            </div>

                                            <!-- Pilih Kurir Pengiriman -->
                                            <div class="form-group">
                                                <label>Metode Pengiriman</label>
                                                <select name="courier_method" class="form-control" required>
                                                    <option value="gojek">GoJek</option>
                                                    <option value="grab">Grab</option>
                                                </select>
                                            </div>

                                            <hr>

                                            <!-- Total Harga -->
                                            <div class="form-group">
                                                <label>Total Harga</label>
                                                <input type="text" name="total_harga" id="totalHarga" class="form-control" readonly>
                                            </div>
                                        </div>

                                        <div class="modal-footer">
                                            <button class="btn btn-secondary" data-dismiss="modal">Batal</button>
                                            <button class="btn btn-primary" type="submit">Simpan Pesanan</button>
                                        </div>

                                    </div>
                                </form>
                            </div>
                        </div>

                    </div>

                    <div class="card-body d-flex justify-content-center">

                        <table class="table table-bordered text-center">
                            <tr>
                                <th>No</th>
                                <th>Username</th>
                                <th>Menu</th>
                                <th>Jumlah</th>
                                <th>Total Harga</th>
                                <th>Tanggal</th>
                                <th>Payment</th>
                                <th>Kurir</th>
                                <th>Aksi</th>
                            </tr>

                            <?php $no = 1;
                            while ($row = mysqli_fetch_assoc($result)) : ?>
                                <?php
                                $harga = $row['total_harga'];
                                $rupiah = "Rp " . number_format($harga, 0, ',', '.');

                                ?>
                                <tr>
                                    <td><?= $no++ ?></td>
                                    <td><?= $row['username'] ?></td>
                                    <td><?= $row['menu_list'] ?></td>
                                    <td><?= $row['jumlah_list'] ?></td>
                                    <td><?= $rupiah ?></td>
                                    <td><?= $row['tanggal'] ?></td>
                                    <td><?= $row['payment_method'] ?></td>
                                    <td><?= $row['courier_method'] ?></td>
                                    <td>
                                        <a href="transaksi_edit.php?id=<?= $row['id_transaksi'] ?>" class="btn btn-info">Edit</a>
                                        <a href="transaksi_delete.php?id=<?= $row['id_transaksi'] ?>" class="btn btn-danger">Delete</a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </table>
                    </div>
                </div>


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

        <!-- Logout Modal-->
        <div class="modal fade" id="logoutModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
            aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">Ready to Leave?</h5>
                        <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">×</span>
                        </button>
                    </div>
                    <div class="modal-body">Select "Logout" below if you are ready to end your current session.</div>
                    <div class="modal-footer">
                        <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancel</button>
                        <a class="btn btn-primary" href="login.html">Logout</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Bootstrap core JavaScript-->
        <script src="../public/vendor/jquery/jquery.min.js"></script>
        <script src="../public/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

        <!-- Core plugin JavaScript-->
        <script src="../public/vendor/jquery-easing/jquery.easing.min.js"></script>

        <!-- Custom scripts for all pages-->
        <script src="../public/js/sb-admin-2.min.js"></script>

        <!-- Page level plugins -->
        <script src="../public/vendor/chart.js/Chart.min.js"></script>

        <!-- Page level custom scripts -->
        <script src="../public/js/demo/chart-area-demo.js"></script>
        <script src="../public/js/demo/chart-pie-demo.js"></script>
        <script>
            $(document).ready(function() {
                function recalcRow(row) {
                    var harga = parseInt(row.find('select.id_menu option:selected').data('harga')) || 0;
                    var jumlah = parseInt(row.find('.jumlah').val()) || 0;
                    row.find('.subtotal').val((harga * jumlah).toLocaleString());
                }

                function recalcTotal() {
                    var total = 0;
                    $('#itemsContainer .item-row').each(function() {
                        var row = $(this);
                        var harga = parseInt(row.find('select.id_menu option:selected').data('harga')) || 0;
                        var jumlah = parseInt(row.find('.jumlah').val()) || 0;
                        total += harga * jumlah;
                    });
                    $('#totalHarga').val(total.toLocaleString());
                }

                recalcRow($('#itemsContainer .item-row'));
                recalcTotal();

                $('#itemsContainer').on('change', 'select.id_menu, input.jumlah', function() {
                    var row = $(this).closest('.item-row');
                    recalcRow(row);
                    recalcTotal();
                });

                $('#addItem').click(function() {
                    var newRow = $('#itemsContainer .item-row').first().clone();
                    newRow.find('input').val('');
                    newRow.find('.jumlah').val(1);
                    $('#itemsContainer').append(newRow);
                    recalcRow(newRow);
                    recalcTotal();
                });

                $('#itemsContainer').on('click', '.btn-remove', function() {
                    if ($('#itemsContainer .item-row').length > 1) {
                        $(this).closest('.item-row').remove();
                        recalcTotal();
                    } else {
                        $(this).closest('.item-row').find('.jumlah').val(1);
                        recalcRow($(this).closest('.item-row'));
                        recalcTotal();
                    }
                });
            });
        </script>


</body>

</html>