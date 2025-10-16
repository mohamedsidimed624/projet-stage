<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.html");
    exit();
}

require_once '../config/database.php';

$query = "
    SELECT 
        df.id AS id_demande,
        u.nom,
        u.prenom,
        u.email,
        f.nom_formation AS formation,
        df.statut AS statut_demande,
        df.date_demande,
        p.frais,
        p.preuve_paiement,
        p.date_paiement
    FROM demandes_formations df
    JOIN utilisateur u ON df.id_utilisateur = u.id_utilisateur
    JOIN formations f ON df.id_formation = f.id_formation
    LEFT JOIN paiement p ON p.id_paiement = df.id_paiement
    ORDER BY df.date_demande DESC
";

$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Demandes de Formations - Admin Dashboard</title>
    
    <!-- Custom fonts for this template-->
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <style>
        :root {
            --primary: #4e73df;
            --primary-dark: #2e59d9;
            --secondary: #858796;
            --success: #1cc88a;
            --info: #36b9cc;
            --warning: #f6c23e;
            --danger: #e74a3b;
            --light: #f8f9fc;
            --dark: #5a5c69;
            --gray-100: #f8f9fc;
            --gray-200: #eaecf4;
            --gray-300: #dddfeb;
            --gray-400: #d1d3e2;
            --gray-500: #b7b9cc;
            --gray-600: #858796;
            --gray-700: #6e707e;
            --gray-800: #5a5c69;
            --gray-900: #3a3b45;
        }
        
        body {
            font-family: 'Nunito', -apple-system, BlinkMacSystemFont, 'Segoe UI', 'Roboto', 'Helvetica Neue', Arial, sans-serif;
            background-color: var(--gray-100);
            color: var(--gray-800);
        }

        #wrapper {
            display: flex;
            width: 100%;
        }

        #content-wrapper {
            background-color: var(--gray-100);
            width: 100%;
            overflow-x: hidden;
        }

        #content {
            flex: 1 0 auto;
        }

        .container-fluid {
            padding: 1.5rem;
        }

        .page-heading {
            color: var(--gray-800);
            font-size: 1.75rem;
            font-weight: 400;
            line-height: 1.2;
            animation: slideInLeft 0.6s ease-out;
        }

        @keyframes slideInLeft {
            from {
                opacity: 0;
                transform: translateX(-30px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(15px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        /* Buttons */
        .btn {
            border-radius: 0.35rem;
            font-weight: 400;
            transition: all 0.15s ease-in-out;
        }

        .btn-primary {
            background-color: var(--primary);
            border-color: var(--primary);
        }

        .btn-primary:hover {
            background-color: var(--primary-dark);
            border-color: var(--primary-dark);
            transform: translateY(-1px);
            box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
        }

        .btn-success {
            background-color: var(--success);
            border-color: var(--success);
        }

        .btn-success:hover {
            background-color: #17a673;
            border-color: #17a673;
            transform: translateY(-1px);
            box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
        }

        .btn-danger {
            background-color: var(--danger);
            border-color: var(--danger);
        }

        .btn-danger:hover {
            background-color: #e02424;
            border-color: #e02424;
            transform: translateY(-1px);
            box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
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
            border: 1px solid var(--gray-200);
            border-radius: 0.35rem;
            animation: slideInUp 0.6s ease-out;
        }

        .card-header {
            padding: 0.75rem 1.25rem;
            margin-bottom: 0;
            background-color: var(--gray-100);
            border-bottom: 1px solid var(--gray-200);
            border-top-left-radius: 0.35rem;
            border-top-right-radius: 0.35rem;
        }

        .card-body {
            flex: 1 1 auto;
            padding: 1.25rem;
        }

        .shadow {
            box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15) !important;
        }

        @keyframes slideInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Tables */
        .table-responsive {
            display: block;
            width: 100%;
            overflow-x: auto;
        }

        .table {
            width: 100%;
            margin-bottom: 1rem;
            color: var(--gray-800);
            background-color: transparent;
        }

        .table th,
        .table td {
            padding: 0.75rem;
            vertical-align: top;
            border-top: 1px solid var(--gray-200);
        }

        .table thead th {
            vertical-align: bottom;
            border-bottom: 2px solid var(--gray-200);
            background-color: var(--gray-100);
            color: var(--gray-700);
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.85rem;
            letter-spacing: 0.5px;
        }

        .table-bordered {
            border: 1px solid var(--gray-200);
        }

        .table-bordered th,
        .table-bordered td {
            border: 1px solid var(--gray-200);
        }
        
        .table-hover tbody tr:hover {
            color: var(--gray-700);
            background-color: rgba(0, 0, 0, 0.075);
        }

        .btn-sm {
            padding: 0.25rem 0.5rem;
            font-size: 0.875rem;
            line-height: 1.5;
            border-radius: 0.2rem;
        }

        /* Text utilities */
        .text-truncate {
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .font-weight-bold {
            font-weight: 700 !important;
        }

        .text-primary {
            color: var(--primary) !important;
        }

        .text-info {
            color: var(--info) !important;
        }

        .text-muted {
            color: var(--gray-600) !important;
        }

        /* Badges */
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
            background-color: var(--success);
        }

        .badge-warning {
            color: #212529;
            background-color: var(--warning);
        }

        .badge-danger {
            color: #fff;
            background-color: var(--danger);
        }

        .badge-info {
            color: #fff;
            background-color: var(--info);
        }

        /* Status badges */
        .status {
            display: inline-block;
            padding: 0.25em 0.6em;
            border-radius: 10rem;
            font-size: 0.75rem;
            font-weight: 700;
        }
        
        .status.valider { 
            background-color: rgba(28, 200, 138, 0.1); 
            color: var(--success); 
            border: 1px solid rgba(28, 200, 138, 0.2);
        }
        
        .status.en_attente { 
            background-color: rgba(246, 194, 62, 0.1); 
            color: var(--warning); 
            border: 1px solid rgba(246, 194, 62, 0.2);
        }
        
        .status.refuser { 
            background-color: rgba(231, 74, 59, 0.1); 
            color: var(--danger); 
            border: 1px solid rgba(231, 74, 59, 0.2);
        }
        
        .proof-link {
            color: var(--info);
            font-weight: 500;
            text-decoration: none;
            transition: color 0.2s ease;
        }
        
        .proof-link:hover {
            color: var(--primary-dark);
            text-decoration: underline;
        }

        /* Margins and spacing */
        .mb-3 {
            margin-bottom: 1rem !important;
        }

        .mt-4 {
            margin-top: 1.5rem !important;
        }

        .d-flex {
            display: flex !important;
        }

        .gap-2 {
            gap: 0.5rem;
        }

        /* Animation pour les lignes du tableau */
        @keyframes fadeInRow {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .table tbody tr {
            animation: fadeInRow 0.6s ease-out forwards;
            opacity: 0;
        }

        .table tbody tr:nth-child(1) { animation-delay: 0.1s; }
        .table tbody tr:nth-child(2) { animation-delay: 0.2s; }
        .table tbody tr:nth-child(3) { animation-delay: 0.3s; }
        .table tbody tr:nth-child(4) { animation-delay: 0.4s; }
        .table tbody tr:nth-child(5) { animation-delay: 0.5s; }
        .table tbody tr:nth-child(n+6) { animation-delay: 0.6s; }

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
        }

        .scroll-to-top:focus,
        .scroll-to-top:hover {
            color: white;
            background: #5a5c69;
            text-decoration: none;
        }

        .scroll-to-top:hover {
            transform: translateY(-2px);
        }

        .rounded {
            border-radius: 0.35rem !important;
        }
        
        /* Responsive Design */
        @media (max-width: 768px) {
            .container-fluid {
                padding: 1rem;
            }
            
            .page-heading {
                font-size: 1.5rem;
            }
            
            .table-responsive {
                font-size: 0.875rem;
            }
            
            .btn-sm {
                padding: 0.25rem 0.5rem;
                font-size: 0.75rem;
            }
            
            .card {
                margin-bottom: 1rem;
            }
        }
    </style>
</head>
<body id="page-top">
    <div id="wrapper">
        <div id="content-wrapper" class="d-flex flex-column">
            <div id="content">
                <div class="container-fluid">
                    <div class="d-sm-flex align-items-center justify-content-between mb-4">
                        <h1 class="page-heading mb-0">Demandes de Formations</h1>
                        <a href="dashboard.php" class="btn btn-primary btn-sm">
                            <i class="fas fa-arrow-left fa-sm text-white-50"></i> Retour au tableau de bord
                        </a>
                    </div>

                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">
                                <i class="fas fa-graduation-cap"></i> Liste des Demandes de Formations
                            </h6>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered table-hover" width="100%" cellspacing="0">
                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>Nom</th>
                                            <th>Email</th>
                                            <th>Formation</th>
                                            <th>Statut</th>
                                            <th>Date Demande</th>
                                            <th>Montant Payé</th>
                                            <th>Preuve</th>
                                            <th>Date Paiement</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                        <?php while ($row = mysqli_fetch_assoc($result)) : ?>
                            <tr>
                                <td class="font-weight-bold text-primary"><?= $row['id_demande'] ?></td>
                                <td class="font-weight-bold"><?= htmlspecialchars($row['nom'] . ' ' . $row['prenom']) ?></td>
                                <td class="text-info"><?= $row['email'] ?></td>
                                <td class="text-truncate" style="max-width: 200px;" title="<?= htmlspecialchars($row['formation']) ?>"><?= $row['formation'] ?></td>
                                <td>
                                    <span class="status <?= strtolower(str_replace('é', 'e', $row['statut_demande'])) ?>">
                                        <?= htmlspecialchars($row['statut_demande']) ?>
                                    </span>
                                </td>
                                <td class="text-muted small"><?= date('d/m/Y', strtotime($row['date_demande'])) ?></td>
                                <td class="font-weight-bold"><?= $row['frais'] ?? '—' ?> <?= $row['frais'] ? 'MRU' : '' ?></td>
                                <td>
                                    <?php if (!empty($row['preuve_paiement'])): ?>
                                        <a href="/projet_stage_test/backend/<?= htmlspecialchars($row['preuve_paiement']) ?>" 
                                           target="_blank" 
                                           class="proof-link">
                                            <i class="fas fa-file-invoice"></i> Voir
                                        </a>
                                    <?php else: ?>
                                        <span class="text-muted">—</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-muted small"><?= $row['date_paiement'] ? date('d/m/Y', strtotime($row['date_paiement'])) : '—' ?></td>
                                <td>
                                    <?php if ($row['statut_demande'] === 'en_attente') : ?>
                                        <div class="d-flex gap-2">
                                            <a href="traiter_demande.php?id=<?= $row['id_demande'] ?>&action=valider" 
                                               class="btn btn-success btn-sm">
                                                <i class="fas fa-check"></i> Valider
                                            </a>
                                            <a href="traiter_demande.php?id=<?= $row['id_demande'] ?>&action=refuser" 
                                               class="btn btn-danger btn-sm">
                                                <i class="fas fa-times"></i> Refuser
                                            </a>
                                        </div>
                                    <?php else : ?>
                                        <span class="badge badge-<?= $row['statut_demande'] === 'valider' ? 'success' : 'danger' ?>">
                                            <?= ucfirst(str_replace('_', ' ', $row['statut_demande'])) ?>
                                        </span>
                                    <?php endif; ?>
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
     <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
     <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
     
     <!-- Core plugin JavaScript-->
     <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-easing/1.4.1/jquery.easing.min.js"></script>

     <script>
         $(document).ready(function() {
             // Animation pour les lignes du tableau
             $('.table tbody tr').each(function(index) {
                 $(this).css('animation-delay', (index * 0.1) + 's');
             });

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

             // Animation d'entrée pour les cartes
             $('.card').addClass('animated fadeIn');
         });
     </script>

 </body>
 </html>