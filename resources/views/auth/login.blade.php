<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Apple Keroak | Login</title>

    <!-- Bootstrap -->
    <link href="../vendors/bootstrap/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="../vendors/font-awesome/css/font-awesome.min.css" rel="stylesheet">
    <!-- NProgress -->
    <link href="../vendors/nprogress/nprogress.css" rel="stylesheet">
    <!-- iCheck -->
    <link href="../vendors/iCheck/skins/flat/green.css" rel="stylesheet">
    <!-- Datatables -->
    <link href="../vendors/datatables.net-bs/css/dataTables.bootstrap.min.css" rel="stylesheet">
    <link href="../vendors/datatables.net-buttons-bs/css/buttons.bootstrap.min.css" rel="stylesheet">
    <link href="../vendors/datatables.net-fixedheader-bs/css/fixedHeader.bootstrap.min.css" rel="stylesheet">
    <link href="../vendors/datatables.net-responsive-bs/css/responsive.bootstrap.min.css" rel="stylesheet">
    <link href="../vendors/datatables.net-scroller-bs/css/scroller.bootstrap.min.css" rel="stylesheet">

    <!-- Custom Theme Style -->
    <link href="../build/css/custom.min.css" rel="stylesheet">
<link href="../vendors/bootstrap/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
/* Background putih bersih */
body.login {
    background: #f4f6fa;
    min-height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    font-family: "Poppins", sans-serif;
}

/* Card elegan — biru gelap soft */
.card-grad {
    width: 400px;
    padding: 38px;
    background: rgba(30, 60, 120, 0.25);
    backdrop-filter: blur(14px);
    -webkit-backdrop-filter: blur(14px);

    border-radius: 18px;
    border: 1px solid rgba(255,255,255,0.25);

    box-shadow: 
        0 12px 32px rgba(0, 20, 60, 0.18),
        0 0 0 4px rgba(255,255,255,0.06) inset;

    animation: fadeIn .7s ease-out;
}

/* Fade in elegan */
@keyframes fadeIn {
    from { opacity: 0; transform: translateY(20px); }
    to   { opacity: 1; transform: translateY(0); }
}

/* Title */
.header-grad {
    text-align: center;
    font-size: 27px;
    font-weight: 700;
    color: #0f3f95;
    margin-bottom: 6px;
}

/* Subtitle */
.text-sub {
    text-align: center;
    font-size: 15px;
    color: #426cbb;
    margin-bottom: 26px;
}

/* Input field */
.form-control {
    height: 45px;
    border-radius: 12px;
    background: rgba(255,255,255,0.6);
    border: 1px solid rgba(0,0,0,0.07);
    padding-left: 14px;
    color: #001a33;
    transition: .25s;
}

.form-control:focus {
    background: rgba(255,255,255,0.9);
    border-color: #4e9eff;
    box-shadow: 0 0 10px rgba(78,158,255,0.45);
}

/* Button gradient */
.btn-grad {
    width: 25%;
    display: block;
    margin: 0 auto;
    background: linear-gradient(135deg, rgba(0,118,255,0.75), rgba(0,85,220,0.75));
    border: none;
    padding: 12px;
    font-weight: 600;
    color: #ffffff;
    border-radius: 12px;
    letter-spacing: .5px;
    transition: .3s ease;
    backdrop-filter: blur(4px);
    box-shadow: 0 4px 14px rgba(0, 90, 200, 0.25);
}

.btn-grad:hover {
    background: linear-gradient(135deg, rgba(0,118,255,0.95), rgba(0,85,220,0.95));
    transform: translateY(-3px);
    box-shadow: 0 6px 20px rgba(0, 90, 200, 0.35);
}


/* Card hover */
.card-grad:hover {
    box-shadow: 
        0 16px 40px rgba(0, 20, 60, 0.22),
        0 0 0 4px rgba(255,255,255,0.1) inset;
}
</style>
</head>

<body class="login">

<div class="card-grad">
    <div class="header-grad">Apple Keroak</div>
    <div class="text-sub">Sistem Kelola Penjualan</div>

    <form action="{{ route('login.process') }}" method="POST">
        @csrf
        
        <input type="email" name="email" class="form-control" placeholder="Email" required>

        <br>

        <input id="password" type="password" name="password" class="form-control mt-3" placeholder="Password" required>
        <span class="flex" id="togglePassword" style="cursor:pointer;"><i class="fa fa-eye"></i> open</span>

        <br>

        <button class="btn btn-grad">Login</button>
    </form>
    <br>

</div>
    <!-- jQuery -->
    <script src="../vendors/jquery/dist/jquery.min.js"></script>
    <!-- Bootstrap -->
    <script src="../vendors/bootstrap/dist/js/bootstrap.min.js"></script>
    <!-- FastClick -->
    <script src="../vendors/fastclick/lib/fastclick.js"></script>
    <!-- NProgress -->
    <script src="../vendors/nprogress/nprogress.js"></script>
    <!-- iCheck -->
    <script src="../vendors/iCheck/icheck.min.js"></script>
    <!-- Datatables -->
    <script src="../vendors/datatables.net/js/jquery.dataTables.min.js"></script>
    <script src="../vendors/datatables.net-bs/js/dataTables.bootstrap.min.js"></script>
    <script src="../vendors/datatables.net-buttons/js/dataTables.buttons.min.js"></script>
    <script src="../vendors/datatables.net-buttons-bs/js/buttons.bootstrap.min.js"></script>
    <script src="../vendors/datatables.net-buttons/js/buttons.flash.min.js"></script>
    <script src="../vendors/datatables.net-buttons/js/buttons.html5.min.js"></script>
    <script src="../vendors/datatables.net-buttons/js/buttons.print.min.js"></script>
    <script src="../vendors/datatables.net-fixedheader/js/dataTables.fixedHeader.min.js"></script>
    <script src="../vendors/datatables.net-keytable/js/dataTables.keyTable.min.js"></script>
    <script src="../vendors/datatables.net-responsive/js/dataTables.responsive.min.js"></script>
    <script src="../vendors/datatables.net-responsive-bs/js/responsive.bootstrap.js"></script>
    <script src="../vendors/datatables.net-scroller/js/dataTables.scroller.min.js"></script>
    <script src="../vendors/jszip/dist/jszip.min.js"></script>
    <script src="../vendors/pdfmake/build/pdfmake.min.js"></script>
    <script src="../vendors/pdfmake/build/vfs_fonts.js"></script>

    <!-- Custom Theme Scripts -->
    <script src="../build/js/custom.min.js"></script>
	<script>document.getElementById('togglePassword').addEventListener('click', function() {
        var input = document.getElementById('password');
        if (input.type === "password") {
            input.type = "text";
            this.innerHTML = '<i class="fa fa-eye-slash"> close</i>';
        } else {
            input.type = "password";
            this.innerHTML = '<i class="fa fa-eye"> open</i>';
        }
        });
</script>
</body>
</html>

