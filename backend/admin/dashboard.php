<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.html");
    exit();
}

require_once '../config/database.php'; // contient la connexion mysqli



// Nombre total des demandes de formations
$result1 = "SELECT COUNT(*) AS total FROM demandes_formations WHERE statut = 'en_attente'";
$row1 = $conn->query($result1);
$countFormations = ($row1 && $row = $row1->fetch_assoc()) ? $row['total'] : 0;
// Nombre total des demandes de services
$result2 = "SELECT COUNT(*) AS total FROM services WHERE est_lu = '0'";
$row2 = $conn->query($result2);
$countServices = ($row2 && $row = $row2->fetch_assoc()) ? $row['total'] : 0;


// Compter les messages support non lus
$sqlSupport = "SELECT COUNT(*) AS total FROM messages_contact WHERE est_lu = '0'";
$resultSupport = $conn->query($sqlSupport);
$countSupport = ($resultSupport && $row = $resultSupport->fetch_assoc()) ? $row['total'] : 0;
// Compter les statuts des demandes de formation
$formations_statuts = mysqli_fetch_assoc(mysqli_query($conn, "
    SELECT 
        SUM(CASE WHEN statut = 'valider' THEN 1 ELSE 0 END) AS valides,
        SUM(CASE WHEN statut = 'en_attente' THEN 1 ELSE 0 END) AS attente,
        SUM(CASE WHEN statut = 'refuser' THEN 1 ELSE 0 END) AS refusees
    FROM demandes_formations
"));

$services_par_mois = [];

$sql_services = "
    SELECT 
        MONTH(date_creation) AS mois, 
        COUNT(*) AS total
    FROM services
    GROUP BY mois
    ORDER BY mois ASC
";

$result_services = mysqli_query($conn, $sql_services);

$mois_noms = [
    1 => 'Janvier', 2 => 'Février', 3 => 'Mars', 4 => 'Avril',
    5 => 'Mai', 6 => 'Juin', 7 => 'Juillet', 8 => 'Août',
    9 => 'Septembre', 10 => 'Octobre', 11 => 'Novembre', 12 => 'Décembre'
];

while ($row = mysqli_fetch_assoc($result_services)) {
    $services_par_mois[$mois_noms[(int)$row['mois']]] = $row['total'];
}
// Requêtes simples pour les statistiques
$nb_utilisateurs = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM utilisateur"))[0];
$nb_formations = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM demandes_formations"))[0];
$nb_services = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM services"))[0];
$nb_paiements = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM paiement"))[0];
$revenu_total = mysqli_fetch_row(mysqli_query($conn, "SELECT SUM(frais) FROM paiement"))[0] ?? 0;

// DERNIERS ÉLÉMENTS
$derniers_utilisateurs = mysqli_query($conn, "SELECT nom, prenom, email FROM utilisateur ORDER BY id_utilisateur DESC LIMIT 5");
$derniers_formations  = mysqli_query($conn, "SELECT 
        df.id AS id_demande,
        u.nom,
        u.prenom,
        u.email,
        f.nom_formation AS formation,
        df.statut AS statut_demande
    FROM demandes_formations df
    JOIN utilisateur u ON df.id_utilisateur = u.id_utilisateur
    JOIN formations f ON df.id_formation = f.id_formation
    ORDER BY df.id DESC LIMIT 5");
$derniers_services = mysqli_query($conn, "SELECT s.nom_client, s.email_client, s.titre, ts.nom, s.date_creation
FROM services s 
JOIN types_services ts ON s.type_id = ts.id ORDER BY s.date_creation DESC LIMIT 5");
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TechFormation - Dashboard Admin</title>
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/animate.css@4.1.1/animate.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        :root {
            --sb-primary: #4e73df;
            --sb-secondary: #858796;
            --sb-success: #1cc88a;
            --sb-info: #36b9cc;
            --sb-warning: #f6c23e;
            --sb-danger: #e74a3b;
            --sb-light: #f8f9fc;
            --sb-dark: #5a5c69;
            --sb-gray-100: #f8f9fc;
            --sb-gray-200: #eaecf4;
            --sb-gray-300: #dddfeb;
            --sb-gray-400: #d1d3e2;
            --sb-gray-500: #b7b9cc;
            --sb-gray-600: #858796;
            --sb-gray-700: #6e707e;
            --sb-gray-800: #5a5c69;
            --sb-gray-900: #3a3b45;
            --sidebar-width: 224px;
            --topbar-height: 4.375rem;
        }
        
        body {
            font-family: 'Nunito', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            background-color: var(--sb-light);
            color: var(--sb-gray-800);
            overflow-x: hidden;
        }
        
        #wrapper {
            display: flex;
            width: 100%;
        }
        
        #content-wrapper {
            background-color: var(--sb-light);
            width: 100%;
            overflow-x: hidden;
        }
        
        /* Sidebar */
        .sidebar {
            width: var(--sidebar-width);
            min-height: 100vh;
            background: linear-gradient(180deg, #4e73df 10%, #224abe 100%);
            background-size: cover;
            position: relative;
        }
        
        .sidebar .nav-item {
            position: relative;
        }
        
        .sidebar .nav-item .nav-link {
            text-align: left;
            padding: 0.75rem 1rem;
            width: var(--sidebar-width);
            color: rgba(255, 255, 255, 0.8);
            display: flex;
            align-items: center;
            position: relative;
        }
        
        .sidebar .nav-item .nav-link.active {
            color: #fff;
            background-color: rgba(255, 255, 255, 0.1);
        }
        
        .sidebar .nav-item .nav-link:hover {
            color: #fff;
            background-color: rgba(255, 255, 255, 0.1);
        }
        
        .sidebar .nav-item .nav-link i {
            font-size: 0.85rem;
            margin-right: 0.25rem;
            width: 1rem;
            text-align: center;
        }
        
        .sidebar .sidebar-brand {
            width: var(--sidebar-width);
            height: var(--topbar-height);
            text-decoration: none;
            font-size: 1rem;
            font-weight: 800;
            padding: 1.5rem 1rem;
            text-align: center;
            text-transform: uppercase;
            letter-spacing: 0.05rem;
            z-index: 1;
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .sidebar .sidebar-brand .sidebar-brand-icon {
            margin-right: 0.25rem;
        }
        
        .sidebar .sidebar-brand .sidebar-brand-text {
            display: inline;
        }
        
        .sidebar hr.sidebar-divider {
            margin: 0 1rem 1rem;
            border-top: 1px solid rgba(255, 255, 255, 0.15);
        }
        
        .sidebar .sidebar-heading {
            text-align: center;
            padding: 0 1rem;
            font-weight: 800;
            font-size: 0.65rem;
            text-transform: uppercase;
            letter-spacing: 0.1rem;
            color: rgba(255, 255, 255, 0.4);
            margin-bottom: 0.5rem;
        }
        
        /* Topbar */
        .topbar {
            height: var(--topbar-height);
            background-color: #fff;
            border-bottom: 1px solid var(--sb-gray-200);
            box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15);
        }
        
        .topbar .navbar-nav .nav-item .nav-link {
            color: var(--sb-gray-600);
            padding: 0.75rem 1rem;
        }
        
        .topbar .navbar-nav .nav-item .nav-link:hover {
            color: var(--sb-gray-800);
        }
        
        .topbar .navbar-nav .nav-item .nav-link:focus {
            outline: none;
        }
        
        .topbar .navbar-nav .nav-item.dropdown .dropdown-toggle::after {
            width: 1rem;
            text-align: center;
            float: right;
            padding-left: 0;
            border: none;
            font-weight: 900;
            content: '\f107';
            font-family: 'Font Awesome 5 Free';
        }
        
        /* Main Content */
        #content {
            flex: 1;
            background-color: var(--sb-light);
        }
        
        .container-fluid {
            padding: 1.5rem;
        }
        
        /* Page Heading */
        .d-sm-flex.align-items-center.justify-content-between.mb-4 h1 {
            font-size: 1.75rem;
            font-weight: 400;
            line-height: 1.2;
            color: var(--sb-gray-800);
        }
        
        /* Cards */
        .card {
            position: relative;
            display: flex;
            flex-direction: column;
            min-width: 0;
            word-wrap: break-word;
            background-color: #fff;
            background-clip: border-box;
            border: 1px solid var(--sb-gray-200);
            border-radius: 0.35rem;
        }
        
        .card-body {
            flex: 1 1 auto;
            padding: 1.25rem;
        }
        
        .text-xs {
            font-size: 0.7rem;
        }
        
        .text-primary { color: var(--sb-primary) !important; }
        .text-success { color: var(--sb-success) !important; }
        .text-info { color: var(--sb-info) !important; }
        .text-warning { color: var(--sb-warning) !important; }
        .text-danger { color: var(--sb-danger) !important; }
        
        .border-left-primary {
            border-left: 0.25rem solid var(--sb-primary) !important;
        }
        
        .border-left-success {
            border-left: 0.25rem solid var(--sb-success) !important;
        }
        
        .border-left-info {
            border-left: 0.25rem solid var(--sb-info) !important;
        }
        
        .border-left-warning {
            border-left: 0.25rem solid var(--sb-warning) !important;
        }
        
        .border-left-danger {
            border-left: 0.25rem solid var(--sb-danger) !important;
        }
        
        .shadow {
            box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15) !important;
        }
        
        .h4 {
            font-size: 1.375rem;
        }
        
        .font-weight-bold {
            font-weight: 700 !important;
        }
        
        /* Footer */
        .sticky-footer {
            position: sticky;
            top: 100vh;
        }
        
        .copyright {
            line-height: 1;
            font-size: 0.8rem;
        }
        
        /* Scroll to top button */
        .scroll-to-top {
            position: fixed;
            right: 1rem;
            bottom: 1rem;
            display: none;
            width: 2.75rem;
            height: 2.75rem;
            text-align: center;
            color: #fff;
            background: rgba(90, 92, 105, 0.5);
            line-height: 46px;
        }
        
        .scroll-to-top:focus,
        .scroll-to-top:hover {
            color: white;
        }
        
        .scroll-to-top:hover {
            background: #5a5c69;
        }
        
        .scroll-to-top i {
            font-weight: 800;
        }
        
        .rounded {
            border-radius: 0.35rem !important;
        }
        
        /* Chart styles */
        .chart-area {
            position: relative;
            height: 10rem;
            width: 100%;
        }
        
        .chart-bar {
            position: relative;
            height: 10rem;
            width: 100%;
        }
        
        /* Dropdown styles */
        .dropdown-menu {
            border: 0;
            box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15);
        }
        
        .dropdown-header {
            background-color: #eaecf4;
            border: 1px solid #eaecf4;
            padding-top: 0.75rem;
            padding-bottom: 0.75rem;
            font-size: 0.85rem;
            font-weight: 700;
        }
        
        /* Animation classes */
        .animated--fade-in {
            animation-name: fadeIn;
            animation-duration: 0.2s;
            animation-fill-mode: both;
        }
        
        @keyframes fadeIn {
            0% {
                opacity: 0;
            }
            100% {
                opacity: 1;
            }
        }
        
        /* Badge styles */
        .badge {
            display: inline-block;
            padding: 0.25em 0.4em;
            font-size: 75%;
            font-weight: 700;
            line-height: 1;
            text-align: center;
            white-space: nowrap;
            vertical-align: baseline;
            border-radius: 0.35rem;
        }
        
        .badge-success {
            color: #fff;
            background-color: #1cc88a;
        }
        
        .badge-warning {
            color: #212529;
            background-color: #f6c23e;
        }
        
        .badge-danger {
            color: #fff;
            background-color: #e74a3b;
        }
        
        /* Button styles */
        .btn-sm {
            padding: 0.25rem 0.5rem;
            font-size: 0.875rem;
            line-height: 1.5;
            border-radius: 0.2rem;
        }
        
        /* Charts */
        .chart-container {
            background: white;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.1);
            height: 100%;
            transition: transform 0.3s;
        }
        
        .chart-container:hover {
            transform: translateY(-3px);
        }
        
        /* Recent Activity */
        .section-title {
            color: var(--dark);
            font-weight: 700;
            margin: 30px 0 20px;
            padding-bottom: 10px;
            border-bottom: 1px solid #e3e6f0;
        }
        
        .section-title i {
            margin-right: 10px;
            color: var(--primary);
        }
        
        .tables-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .table-container {
            background: white;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.1);
            transition: transform 0.3s;
        }
        
        .table-container:hover {
            transform: translateY(-3px);
        }
        
        .table-container h3 {
            font-size: 1.1rem;
            color: var(--dark);
            margin-bottom: 15px;
            font-weight: 600;
        }
        
        .table-container table {
            width: 100%;
            border-collapse: collapse;
        }
        
        .table-container th {
            text-align: left;
            padding: 8px 0;
            border-bottom: 1px solid #e3e6f0;
            font-size: 0.8rem;
            text-transform: uppercase;
            color: #b7b9cc;
            font-weight: 700;
        }
        
        .table-container td {
            padding: 12px 0;
            border-bottom: 1px solid #e3e6f0;
            color: #5a5c69;
        }
        
        .status {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 700;
        }
        
        .status.valider { background: rgba(28, 200, 138, 0.2); color: var(--success); }
        .status.en_attente { background: rgba(246, 194, 62, 0.2); color: var(--warning); }
        .status.refuser { background: rgba(231, 74, 59, 0.2); color: var(--danger); }
        
        .view-all {
            display: inline-block;
            margin-top: 15px;
            color: var(--primary);
            font-size: 0.85rem;
            text-decoration: none;
            transition: color 0.3s;
        }
        
        .view-all:hover {
            color: #2e59d9;
        }
        
        .view-all i {
            margin-left: 5px;
            transition: transform 0.3s;
        }
        
        .view-all:hover i {
            transform: translateX(3px);
        }
        .chart-wrapper {
            position: relative;
            height: 300px;
            width: 100%;
        }

        .chart-container {
            background: white;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.1);
            height: 100%;
        }

        .chart-title {
            font-size: 1rem;
            font-weight: 600;
            color: var(--dark);
            margin-bottom: 15px;
        }
        
        /* Animations */
        .animate-fade-in {
            animation: fadeIn 0.5s ease-in-out;
        }
        
        .animate-slide-up {
            animation: slideUp 0.5s ease-out;
        }
        
        .animate-delay-1 { animation-delay: 0.1s; }
        .animate-delay-2 { animation-delay: 0.2s; }
        .animate-delay-3 { animation-delay: 0.3s; }
        .animate-delay-4 { animation-delay: 0.4s; }
        
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        
        @keyframes slideUp {
            from { 
                opacity: 0;
                transform: translateY(20px);
            }
            to { 
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .sidebar {
                width: 80px;
                overflow: hidden;
            }
            
            .sidebar-brand span,
            .sidebar-link span {
                display: none;
            }
            
            .sidebar-link {
                justify-content: center;
                padding: 0.75rem 0;
            }
            
            .sidebar-link i {
                margin-right: 0;
                font-size: 1.2rem;
            }
            
            #content {
                margin-left: 80px;
            }
            
            .tables-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <!-- Page Wrapper -->
    <div id="wrapper">
        <!-- Sidebar -->
        <ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">
            <!-- Sidebar - Brand -->
            <a class="sidebar-brand d-flex align-items-center justify-content-center" href="dashboard.php">
                <div class="sidebar-brand-icon rotate-n-15">
                    <i class="fas fa-graduation-cap"></i>
                </div>
                <div class="sidebar-brand-text mx-3">TechFormation</div>
            </a>
            
            <!-- Divider -->
            <hr class="sidebar-divider my-0">
            
            <!-- Nav Item - Dashboard -->
            <li class="nav-item active">
                <a class="nav-link" href="dashboard.php">
                    <i class="fas fa-fw fa-tachometer-alt"></i>
                    <span>Dashboard</span>
                </a>
            </li>
            
            <!-- Divider -->
            <hr class="sidebar-divider">
            
            <!-- Heading -->
            <div class="sidebar-heading">
                Gestion
            </div>
            
            <!-- Nav Item - Formations -->
            <li class="nav-item">
                <a class="nav-link" href="formations.php">
                    <i class="fas fa-fw fa-book"></i>
                    <span>Formations</span>
                </a>
            </li>
            
            <!-- Nav Item - Services -->
            <li class="nav-item">
                <a class="nav-link" href="services.php">
                    <i class="fas fa-fw fa-cogs"></i>
                    <span>Services</span>
                </a>
            </li>
            
            <!-- Nav Item - Utilisateurs -->
            <li class="nav-item">
                <a class="nav-link" href="utilisateurs.php">
                    <i class="fas fa-fw fa-users"></i>
                    <span>Utilisateurs</span>
                </a>
            </li>
            
            <!-- Nav Item - Paiements -->
            <li class="nav-item">
                <a class="nav-link" href="paiements.php">
                    <i class="fas fa-fw fa-credit-card"></i>
                    <span>Paiements</span>
                </a>
            </li>
            
            <!-- Divider -->
            <hr class="sidebar-divider">
            
            <!-- Heading -->
            <div class="sidebar-heading">
                Demandes
            </div>
            
            <!-- Nav Item - Demandes Formations -->
            <li class="nav-item">
                <a class="nav-link" href="demandes_formations.php">
                    <i class="fas fa-fw fa-envelope"></i>
                    <span>Demandes Formations</span>
                    <?php if ($countFormations > 0): ?>
                        <span class="badge badge-danger badge-counter"><?= $countFormations ?></span>
                    <?php endif; ?>
                </a>
            </li>
            
            <!-- Nav Item - Demandes Services -->
            <li class="nav-item">
                <a class="nav-link" href="demandes_services.php">
                    <i class="fas fa-fw fa-envelope-open"></i>
                    <span>Demandes Services</span>
                    <?php if ($countServices > 0): ?>
                        <span class="badge badge-danger badge-counter"><?= $countServices ?></span>
                    <?php endif; ?>
                </a>
            </li>
            
            <!-- Nav Item - Contact -->
            <li class="nav-item">
                <a class="nav-link" href="lire_support.php">
                    <i class="fas fa-fw fa-headset"></i>
                    <span>Messages Contact</span>
                    <?php if ($countSupport > 0): ?>
                        <span class="badge badge-danger badge-counter"><?= $countSupport ?></span>
                    <?php endif; ?>
                </a>
            </li>
            
            <!-- Divider -->
            <hr class="sidebar-divider d-none d-md-block">
            
            <!-- Nav Item - Logout -->
            <li class="nav-item">
                <a class="nav-link" href="logout.php">
                    <i class="fas fa-fw fa-sign-out-alt"></i>
                    <span>Déconnexion</span>
                </a>
            </li>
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
                    <form class="d-none d-sm-inline-block form-inline mr-auto ml-md-3 my-2 my-md-0 mw-100 navbar-search">
                        <div class="input-group">
                            <input type="text" class="form-control bg-light border-0 small" placeholder="Rechercher..." aria-label="Search" aria-describedby="basic-addon2">
                            <div class="input-group-append">
                                <button class="btn btn-primary" type="button">
                                    <i class="fas fa-search fa-sm"></i>
                                </button>
                            </div>
                        </div>
                    </form>
                    
                    <!-- Topbar Navbar -->
                    <ul class="navbar-nav ml-auto">
                        <!-- Nav Item - Alerts -->
                        <li class="nav-item dropdown no-arrow mx-1">
                            <a class="nav-link dropdown-toggle" href="#" id="alertsDropdown" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="fas fa-bell fa-fw"></i>
                                <!-- Counter - Alerts -->
                                <?php if (($countFormations + $countServices + $countSupport) > 0): ?>
                                    <span class="badge badge-danger badge-counter"><?= $countFormations + $countServices + $countSupport ?></span>
                                <?php endif; ?>
                            </a>
                        </li>
                        
                        <!-- Nav Item - User Information -->
                        <li class="nav-item dropdown no-arrow">
                            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <span class="mr-2 d-none d-lg-inline text-gray-600 small">Administrateur</span>
                                <img class="img-profile rounded-circle" src="../../images/Admin-Profile.png" width="32" height="32">
                            </a>
                            <!-- Dropdown - User Information -->
                            <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in" aria-labelledby="userDropdown">
                                <a class="dropdown-item" href="#">
                                    <i class="fas fa-user fa-sm fa-fw mr-2 text-gray-400"></i>
                                    Profil
                                </a>
                                <a class="dropdown-item" href="#">
                                    <i class="fas fa-cogs fa-sm fa-fw mr-2 text-gray-400"></i>
                                    Paramètres
                                </a>
                                <div class="dropdown-divider"></div>
                                <a class="dropdown-item" href="logout.php">
                                    <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i>
                                    Déconnexion
                                </a>
                            </div>
                        </li>
                    </ul>
                </nav>
                <!-- End of Topbar -->
                
                <!-- Begin Page Content -->
                <div class="container-fluid">
                    <!-- Page Heading -->
                    <div class="d-sm-flex align-items-center justify-content-between mb-4">
                        <h1 class="h3 mb-0 text-gray-800">Dashboard</h1>
                        
                    </div>
                    
                    <!-- Content Row -->
                    <div class="row">
                        <!-- Earnings (Monthly) Card Example -->
                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-primary shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                                Utilisateurs</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $nb_utilisateurs; ?></div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-users fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Earnings (Monthly) Card Example -->
                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-success shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                                Formations</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $nb_formations; ?></div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-book fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Earnings (Monthly) Card Example -->
                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-info shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                                Services</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $nb_services; ?></div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-cogs fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Pending Requests Card Example -->
                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-warning shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                                Paiements</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $nb_paiements; ?></div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-credit-card fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Content Row -->
                    <div class="row">
                        <!-- Revenue Card -->
                        
                        
                        <!-- Pie Chart -->
                        <div class="col-xl-4 col-lg-5">
                            <div class="card shadow mb-4">
                                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                                    <h6 class="m-0 font-weight-bold text-primary">Revenu Total</h6>
                                </div>
                                <div class="card-body">
                                    <div class="text-center">
                                        <div class="h4 mb-0 font-weight-bold text-gray-800"><?php echo number_format($revenu_total, 0, '.', ' ') . ' MRU'; ?></div>
                                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Total des revenus</div>
                                    </div>
                                    <hr>
                                    
                                </div>
                            </div>
                        </div>
        </div>

                    <!-- Content Row -->
                    <div class="row">
                        <!-- Services Chart -->
                        <div class="col-xl-6 col-lg-6">
                            <div class="card shadow mb-4">
                                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                                    <h6 class="m-0 font-weight-bold text-primary">Services par mois</h6>
                                    <div class="dropdown no-arrow">
                                        <a class="dropdown-toggle" href="#" role="button" id="dropdownMenuLink"
                                            data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                            <i class="fas fa-ellipsis-v fa-sm fa-fw text-gray-400"></i>
                                        </a>
                                        <div class="dropdown-menu dropdown-menu-right shadow animated--fade-in"
                                            aria-labelledby="dropdownMenuLink">
                                            <div class="dropdown-header">Actions:</div>
                                            <a class="dropdown-item" href="#">Exporter</a>
                                            <a class="dropdown-item" href="#">Actualiser</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <div class="chart-bar">
                                        <canvas id="servicesChart"></canvas>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Formations Chart -->
                        <div class="col-xl-6 col-lg-6">
                            <div class="card shadow mb-4">
                                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                                    <h6 class="m-0 font-weight-bold text-primary">Formations par mois</h6>
                                    <div class="dropdown no-arrow">
                                        <a class="dropdown-toggle" href="#" role="button" id="dropdownMenuLink2"
                                            data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                            <i class="fas fa-ellipsis-v fa-sm fa-fw text-gray-400"></i>
                                        </a>
                                        <div class="dropdown-menu dropdown-menu-right shadow animated--fade-in"
                                            aria-labelledby="dropdownMenuLink2">
                                            <div class="dropdown-header">Actions:</div>
                                            <a class="dropdown-item" href="#">Exporter</a>
                                            <a class="dropdown-item" href="#">Actualiser</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <div class="chart-bar">
                                        <canvas id="formationsChart"></canvas>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Content Row -->
                    <div class="row">
                        <!-- Derniers utilisateurs -->
                        <div class="col-lg-6 mb-4">
                            <div class="card shadow mb-4">
                                <div class="card-header py-3">
                                    <h6 class="m-0 font-weight-bold text-primary">Derniers utilisateurs</h6>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-bordered" width="100%" cellspacing="0">
                                            <thead>
                                                <tr>
                                                    <th>Nom</th>
                                                    <th>Email</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php while ($u = mysqli_fetch_assoc($derniers_utilisateurs)): ?>
                                                <tr>
                                                    <td><?= htmlspecialchars($u['nom'] . ' ' . $u['prenom']) ?></td>
                                                    <td><?= htmlspecialchars($u['email']) ?></td>
                                                </tr>
                                                <?php endwhile; ?>
                                            </tbody>
                                        </table>
                                    </div>
                                    <a href="utilisateurs.php" class="btn btn-primary btn-sm">Voir tous <i class="fas fa-arrow-right"></i></a>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Dernières formations -->
                        <div class="col-lg-6 mb-4">
                            <div class="card shadow mb-4">
                                <div class="card-header py-3">
                                    <h6 class="m-0 font-weight-bold text-primary">Dernières demandes formations</h6>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-bordered" width="100%" cellspacing="0">
                                            <thead>
                                                <tr>
                                                    <th>Nom</th>
                                                    <th>Formation</th>
                                                    <th>Statut</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php while ($a = mysqli_fetch_assoc($derniers_formations)): ?>
                                                <tr>
                                                    <td><?= htmlspecialchars($a['nom'] . ' ' . $a['prenom']) ?></td>
                                                    <td><?= htmlspecialchars($a['formation']) ?></td>
                                                    <td>
                                                        <?php if ($a['statut_demande'] == 'valider'): ?>
                                                            <span class="badge badge-success">Validé</span>
                                                        <?php elseif ($a['statut_demande'] == 'en_attente'): ?>
                                                            <span class="badge badge-warning">En attente</span>
                                                        <?php else: ?>
                                                            <span class="badge badge-danger">Refusé</span>
                                                        <?php endif; ?>
                                                    </td>
                                                </tr>
                                                <?php endwhile; ?>
                                            </tbody>
                                        </table>
                                    </div>
                                    <a href="demandes_formations.php" class="btn btn-primary btn-sm">Voir tous <i class="fas fa-arrow-right"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Content Row -->
                    <div class="row">
                        <!-- Derniers services -->
                        <div class="col-lg-12 mb-4">
                            <div class="card shadow mb-4">
                                <div class="card-header py-3">
                                    <h6 class="m-0 font-weight-bold text-primary">Dernières demandes services</h6>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-bordered" width="100%" cellspacing="0">
                                            <thead>
                                                <tr>
                                                    <th>Service</th>
                                                    <th>Type service</th>
                                                    <th>Date</th>
                                                    <th>Client</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php while ($s = mysqli_fetch_assoc($derniers_services)): ?>
                                                <tr>
                                                    <td><?= htmlspecialchars($s['titre']) ?></td>
                                                    <td><?= htmlspecialchars($s['nom']) ?></td>
                                                    <td><?= htmlspecialchars(date('d/m/Y', strtotime($s['date_creation']))) ?></td>
                                                    <td><?= htmlspecialchars($s['nom_client']) ?></td>
                                                </tr>
                                                <?php endwhile; ?>
                                            </tbody>
                                        </table>
                                    </div>
                                    <a href="demandes_services.php" class="btn btn-primary btn-sm">Voir tous <i class="fas fa-arrow-right"></i></a>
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
                        <span>Copyright &copy; TechFormation 2024</span>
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
                    <h5 class="modal-title" id="exampleModalLabel">Prêt à partir?</h5>
                    <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">Sélectionnez "Déconnexion" ci-dessous si vous êtes prêt à terminer votre session actuelle.</div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" type="button" data-dismiss="modal">Annuler</button>
                    <a class="btn btn-primary" href="logout.php">Déconnexion</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap core JavaScript-->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Core plugin JavaScript-->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-easing/1.4.1/jquery.easing.min.js"></script>
    
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <script>
    document.addEventListener('DOMContentLoaded', function () {
        // Vérifiez d'abord que les données sont bien récupérées
        console.log("Données services:", <?php echo json_encode($services_par_mois); ?>);
        console.log("Statuts formations:", {
            valides: <?php echo $formations_statuts['valides']; ?>,
            attente: <?php echo $formations_statuts['attente']; ?>,
            refusees: <?php echo $formations_statuts['refusees']; ?>
        });

        // Options communes
        const commonOptions = {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom'
                }
            }
        };

        // Graphique des services
        const servicesCtx = document.getElementById('servicesChart');
        if (servicesCtx) {
            new Chart(servicesCtx, {
                type: 'bar',
                data: {
                    labels: <?php echo json_encode(array_keys($services_par_mois)); ?>,
                    datasets: [{
                        label: 'Nombre de demandes',
                        data: <?php echo json_encode(array_values($services_par_mois)); ?>,
                        backgroundColor: 'rgba(78, 115, 223, 0.7)',
                        borderColor: 'rgba(78, 115, 223, 1)',
                        borderWidth: 1,
                        borderRadius: 4
                    }]
                },
                options: {
                    ...commonOptions,
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                stepSize: 1
                            }
                        }
                    }
                }
            });
        } else {
            console.error("Element #servicesChart non trouvé");
        }

        // Graphique des formations
        const formationsCtx = document.getElementById('formationsChart');
        if (formationsCtx) {
            new Chart(formationsCtx, {
                type: 'doughnut',
                data: {
                    labels: ['Validées', 'En attente', 'Rejetées'],
                    datasets: [{
                        data: [
                            <?php echo $formations_statuts['valides']; ?>,
                            <?php echo $formations_statuts['attente']; ?>,
                            <?php echo $formations_statuts['refusees']; ?>
                        ],
                        backgroundColor: [
                            'rgba(28, 200, 138, 0.7)',
                            'rgba(246, 194, 62, 0.7)',
                            'rgba(231, 74, 59, 0.7)'
                        ],
                        borderWidth: 1
                    }]
                },
                options: {
                    ...commonOptions,
                    cutout: '70%'
                }
            });
        } else {
            console.error("Element #formationsChart non trouvé");
        }
    });
    </script>
</body>
</html>
