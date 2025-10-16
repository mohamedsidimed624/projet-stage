<?php
include('../config/database.php');

$query = "SELECT * FROM utilisateur";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des Utilisateurs - TechFormation Admin</title>
    
    <!-- Custom fonts for this template-->
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <style>
        :root {
            --blue: #4e73df;
            --indigo: #6610f2;
            --purple: #6f42c1;
            --pink: #e83e8c;
            --red: #e74a3b;
            --orange: #fd7e14;
            --yellow: #f6c23e;
            --green: #1cc88a;
            --teal: #20c9a6;
            --cyan: #36b9cc;
            --white: #fff;
            --gray: #858796;
            --gray-dark: #5a5c69;
            --primary: #4e73df;
            --secondary: #858796;
            --success: #1cc88a;
            --info: #36b9cc;
            --warning: #f6c23e;
            --danger: #e74a3b;
            --light: #f8f9fc;
            --dark: #5a5c69;
        }
        
        body {
            font-family: 'Nunito', -apple-system, BlinkMacSystemFont, 'Segoe UI', 'Roboto', 'Helvetica Neue', Arial, sans-serif, 'Apple Color Emoji', 'Segoe UI Emoji', 'Segoe UI Symbol', 'Noto Color Emoji';
            background-color: #f8f9fc;
            color: #5a5c69;
        }
        
        #wrapper {
            display: flex;
            width: 100%;
        }
        
        #content-wrapper {
            background-color: #f8f9fc;
            width: 100%;
            overflow-x: hidden;
        }
        
        #content {
            flex: 1 0 auto;
        }
        
        .container-fluid {
            padding: 1.5rem;
            animation: fadeIn 0.5s ease-out;
        }
        
        .page-heading {
            animation: slideInLeft 0.6s ease-out;
        }
        
        .page-heading::after {
            content: '';
            display: block;
            width: 60px;
            height: 3px;
            background: linear-gradient(135deg, var(--primary), var(--info));
            margin-top: 0.5rem;
            border-radius: 2px;
        }
        
        .btn {
            border-radius: 0.35rem;
            font-weight: 600;
            text-transform: none;
            transition: all 0.3s;
            box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15);
        }
        
        .btn-primary {
            background-color: var(--primary);
            border-color: var(--primary);
        }
        
        .btn-primary:hover {
            background-color: #2e59d9;
            border-color: #2e59d9;
            transform: translateY(-1px);
            box-shadow: 0 0.25rem 2rem 0 rgba(78, 115, 223, 0.4);
        }
        
        .btn-success {
            background-color: var(--success);
            border-color: var(--success);
        }
        
        .btn-success:hover {
            background-color: #17a673;
            border-color: #17a673;
            transform: translateY(-1px);
            box-shadow: 0 0.25rem 2rem 0 rgba(28, 200, 138, 0.4);
        }
        
        .btn-info {
            background-color: var(--info);
            border-color: var(--info);
        }
        
        .btn-info:hover {
            background-color: #2c9faf;
            border-color: #2c9faf;
            transform: translateY(-1px);
            box-shadow: 0 0.25rem 2rem 0 rgba(54, 185, 204, 0.4);
        }
        
        .btn-danger {
            background-color: var(--danger);
            border-color: var(--danger);
        }
        
        .btn-danger:hover {
            background-color: #e02424;
            border-color: #e02424;
            transform: translateY(-1px);
            box-shadow: 0 0.25rem 2rem 0 rgba(231, 74, 59, 0.4);
        }
        
        .card {
            box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15);
            border: 1px solid #e3e6f0;
            border-radius: 0.35rem;
            animation: slideInUp 0.6s ease-out;
        }
        
        .card-header {
            background-color: #f8f9fc;
            border-bottom: 1px solid #e3e6f0;
        }
        
        .card-body {
            padding: 1.5rem;
        }
        
        .table-responsive {
            border-radius: 0.35rem;
        }
        
        .table {
            margin-bottom: 0;
        }
        
        .table thead th {
            background-color: #f8f9fc;
            border-bottom: 1px solid #e3e6f0;
            color: #5a5c69;
            font-weight: 700;
            text-transform: uppercase;
            font-size: 0.75rem;
            letter-spacing: 0.05em;
            padding: 1rem;
        }
        
        .table-bordered {
            border: 1px solid #e3e6f0;
        }
        
        .table-bordered th,
        .table-bordered td {
            border: 1px solid #e3e6f0;
            padding: 0.875rem;
        }
        
        .table-hover tbody tr:hover {
            background-color: rgba(78, 115, 223, 0.05);
            transition: all 0.3s;
        }
        
        .table tbody tr {
            animation: fadeInRow 0.5s ease-out forwards;
        }
        
        .table tbody tr:nth-child(1) { animation-delay: 0.1s; }
        .table tbody tr:nth-child(2) { animation-delay: 0.2s; }
        .table tbody tr:nth-child(3) { animation-delay: 0.3s; }
        .table tbody tr:nth-child(4) { animation-delay: 0.4s; }
        .table tbody tr:nth-child(5) { animation-delay: 0.5s; }
        .table tbody tr:nth-child(n+6) { animation-delay: 0.6s; }
        
        /* Utility Classes */
        .mb-3 { margin-bottom: 1rem !important; }
        .mb-4 { margin-bottom: 1.5rem !important; }
        .mt-4 { margin-top: 1.5rem !important; }
        .d-flex { display: flex !important; }
        .gap-2 { gap: 0.5rem; }
        .text-truncate { overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
        .font-weight-bold { font-weight: 700 !important; }
        .text-primary { color: var(--primary) !important; }
        .text-info { color: var(--info) !important; }
        .text-muted { color: #6c757d !important; }
        .text-success { color: var(--success) !important; }
        .text-warning { color: var(--warning) !important; }
        
        .btn-sm {
            padding: 0.25rem 0.5rem;
            font-size: 0.75rem;
            border-radius: 0.2rem;
        }
        
        /* Animations */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        @keyframes slideInLeft {
            from { opacity: 0; transform: translateX(-30px); }
            to { opacity: 1; transform: translateX(0); }
        }
        
        @keyframes slideInUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        @keyframes fadeInRow {
            from { opacity: 0; transform: translateX(-20px); }
            to { opacity: 1; transform: translateX(0); }
        }
        
        /* Scroll to Top Button */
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
            transition: all 0.3s;
            z-index: 1000;
        }
        
        .scroll-to-top:hover {
            color: white;
            background: rgba(90, 92, 105, 0.9);
            text-decoration: none;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .container-fluid {
                padding: 1rem;
            }
            
            .page-heading {
                font-size: 1.5rem !important;
            }
            
            .table-responsive {
                font-size: 0.875rem;
            }
            
            .btn {
                font-size: 0.875rem;
                padding: 0.5rem 1rem;
            }
            
            .scroll-to-top {
                width: 2.5rem;
                height: 2.5rem;
                line-height: 40px;
            }
            
            .card {
                margin-bottom: 1rem;
            }
        }
    </style>
</head>
<body>
    <div id="wrapper">
        <div id="content-wrapper" class="d-flex flex-column">
            <div id="content">
                <div class="container-fluid">
                    <!-- Page Heading -->
                    <div class="d-sm-flex align-items-center justify-content-between mb-4">
                        <h1 class="h3 mb-0 text-gray-800 page-heading">
                            <i class="fas fa-users mr-2"></i>Gestion des Utilisateurs
                        </h1>
                    </div>

                    <!-- Action Buttons -->
                    <div class="mb-3 d-flex gap-2">
                        <a href="dashboard.php" class="btn btn-primary">
                            <i class="fas fa-arrow-left mr-2"></i>Retour au tableau de bord
                        </a>
                        <a href="ajouter_utilisateur.php" class="btn btn-success">
                            <i class="fas fa-user-plus mr-2"></i>Ajouter un utilisateur
                        </a>
                    </div>

                    <!-- Users Card -->
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">
                                <i class="fas fa-list mr-2"></i>Liste des Utilisateurs
                            </h6>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered table-hover" id="dataTable" width="100%" cellspacing="0">
                                    <thead>
                                        <tr>
                                            <th class="font-weight-bold">ID</th>
                                            <th class="font-weight-bold">Nom</th>
                                            <th class="font-weight-bold">Email</th>
                                            <th class="font-weight-bold">Téléphone</th>
                                            <th class="font-weight-bold">Niveau d'étude</th>
                                            <th class="font-weight-bold">Âge</th>
                                            <th class="font-weight-bold">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php while($row = mysqli_fetch_assoc($result)): ?>
                                            <tr>
                                                <td class="font-weight-bold text-primary"><?= $row['id_utilisateur'] ?></td>
                                                <td class="font-weight-bold"><?= htmlspecialchars($row['nom']) ?></td>
                                                <td class="text-info"><?= htmlspecialchars($row['email']) ?></td>
                                                <td class="text-muted"><?= htmlspecialchars($row['numero_telephone']) ?></td>
                                                <td class="text-capitalize"><?= htmlspecialchars($row['niveau']) ?></td>
                                                <td class="font-weight-bold text-warning text-center"><?= htmlspecialchars($row['age']) ?> ans</td>
                                                <td>
                                                    <div class="d-flex gap-2">
                                                        <a href="details_utilisateur.php?id=<?= $row['id_utilisateur'] ?>" class="btn btn-info btn-sm">
                                                            <i class="fas fa-eye mr-1"></i>Détails
                                                        </a>
                                                        <a href="supprimer_utilisateur.php?id=<?= $row['id_utilisateur'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Supprimer cet utilisateur ?')">
                                                            <i class="fas fa-trash mr-1"></i>Supprimer
                                                        </a>
                                                    </div>
                                                </td>
                                            </tr>
                                        <?php endwhile; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Scroll to Top Button-->
    <a class="scroll-to-top rounded" href="#page-top">
        <i class="fas fa-angle-up"></i>
    </a>

    <!-- Bootstrap core JavaScript-->
    <script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // Scroll to top functionality
        $(window).scroll(function() {
            if ($(this).scrollTop() > 100) {
                $('.scroll-to-top').fadeIn();
            } else {
                $('.scroll-to-top').fadeOut();
            }
        });

        $('.scroll-to-top').click(function() {
            $('html, body').animate({scrollTop: 0}, 800);
            return false;
        });
    </script>

</body>
</html>