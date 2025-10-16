<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.html");
    exit();
}

require_once '../config/database.php';

// Marquer comme lu
if (isset($_GET['marquer_lu'])) {
    $id = intval($_GET['marquer_lu']);
    $conn->query("UPDATE services SET est_lu = 1 WHERE id = $id");
    header("Location: demandes_services.php");
    exit;
}

// Supprimer un message
if (isset($_GET['supprimer'])) {
    $id = intval($_GET['supprimer']);
    $conn->query("DELETE FROM services WHERE id = $id");
    header("Location: demandes_services.php");
    exit;
}

// Compter les messages non lus
$count_result = $conn->query("SELECT COUNT(*) AS non_lus FROM services WHERE est_lu = 0");
$count_data = $count_result->fetch_assoc();
$non_lus = $count_data['non_lus'];


$query = "
    SELECT s.id, s.nom_client, s.email_client, s.numTele_client, s.titre, s.description, ts.nom AS type, s.date_creation, s.est_lu
    FROM services s
    JOIN types_services ts ON s.type_id = ts.id
    ORDER BY s.date_creation DESC
";

$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Demandes de Services - TechFormation Admin</title>
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
    :root {
        --blue: #5a5c69;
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
        --sidebar-width: 14rem;
        --topbar-height: 4.375rem;
    }

    * {
        box-sizing: border-box;
    }

    body {
        font-family: 'Nunito', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
        background-color: var(--light);
        color: var(--gray-dark);
        overflow-x: hidden;
    }

    #wrapper {
        display: flex;
        width: 100%;
        min-height: 100vh;
    }

    #content-wrapper {
        background-color: var(--light);
        width: 100%;
        overflow-x: hidden;
    }

    #content {
        flex: 1 0 auto;
    }

    .container-fluid {
        padding: 1.5rem;
        animation: fadeIn 0.6s ease-out;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .page-heading {
        color: var(--gray-dark);
        font-size: 1.75rem;
        font-weight: 400;
        line-height: 1.2;
        margin-bottom: 1.5rem;
        animation: slideInLeft 0.5s ease-out;
    }

    @keyframes slideInLeft {
        from { opacity: 0; transform: translateX(-30px); }
        to { opacity: 1; transform: translateX(0); }
    }
        position: relative;
        padding-bottom: 0.75rem;
        animation: slideInDown 0.5s ease-out;
    }

    @keyframes slideInDown {
        from { 
            opacity: 0; 
            transform: translateY(-30px);
        }
        to { 
            opacity: 1; 
            transform: translateY(0);
        }
    }

    h2::after {
        content: "";
        position: absolute;
        bottom: 0;
        left: 0;
        width: 80px;
        height: 4px;
        background: linear-gradient(90deg, var(--primary), var(--secondary));
        border-radius: 2px;
    }

    .btn {
        display: inline-block;
        font-weight: 400;
        color: #212529;
        text-align: center;
        vertical-align: middle;
        cursor: pointer;
        background-color: transparent;
        border: 1px solid transparent;
        padding: 0.375rem 0.75rem;
        font-size: 0.875rem;
        line-height: 1.5;
        border-radius: 0.35rem;
        transition: all 0.15s ease-in-out;
        text-decoration: none;
    }

    .btn-primary {
        color: #fff;
        background-color: var(--primary);
        border-color: var(--primary);
        box-shadow: 0 0.125rem 0.25rem 0 rgba(58, 59, 69, 0.2);
    }

    .btn-primary:hover {
        color: #fff;
        background-color: #2653d4;
        border-color: #2653d4;
        transform: translateY(-1px);
        box-shadow: 0 0.25rem 0.5rem 0 rgba(58, 59, 69, 0.3);
    }

    .btn-success {
        color: #fff;
        background-color: var(--success);
        border-color: var(--success);
        box-shadow: 0 0.125rem 0.25rem 0 rgba(58, 59, 69, 0.2);
    }

    .btn-success:hover {
        color: #fff;
        background-color: #17a673;
        border-color: #17a673;
        transform: translateY(-1px);
        box-shadow: 0 0.25rem 0.5rem 0 rgba(58, 59, 69, 0.3);
    }

    .btn-danger {
        color: #fff;
        background-color: var(--danger);
        border-color: var(--danger);
        box-shadow: 0 0.125rem 0.25rem 0 rgba(58, 59, 69, 0.2);
    }

    .btn-danger:hover {
        color: #fff;
        background-color: #e02424;
        border-color: #e02424;
        transform: translateY(-1px);
        box-shadow: 0 0.25rem 0.5rem 0 rgba(58, 59, 69, 0.3);
    }

    .btn-retour {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        margin-bottom: 2rem;
    }

    .card {
        position: relative;
        display: flex;
        flex-direction: column;
        min-width: 0;
        word-wrap: break-word;
        background-color: #fff;
        background-clip: border-box;
        border: 1px solid #e3e6f0;
        border-radius: 0.35rem;
        box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15);
        animation: slideInUp 0.5s ease-out;
    }

    @keyframes slideInUp {
        from { opacity: 0; transform: translateY(30px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .card-header {
        padding: 0.75rem 1.25rem;
        margin-bottom: 0;
        background-color: #f8f9fc;
        border-bottom: 1px solid #e3e6f0;
        border-top-left-radius: 0.35rem;
        border-top-right-radius: 0.35rem;
    }

    .card-header h6 {
        margin: 0;
        font-size: 1rem;
        color: var(--primary);
        font-weight: 700;
    }

    .card-body {
        flex: 1 1 auto;
        padding: 1.25rem;
    }

    .table-responsive {
        display: block;
        width: 100%;
        overflow-x: auto;
    }

    .table {
        width: 100%;
        margin-bottom: 1rem;
        color: #858796;
        border-collapse: collapse;
    }

    .table th,
    .table td {
        padding: 0.75rem;
        vertical-align: top;
        border-top: 1px solid #e3e6f0;
    }

    .table thead th {
        vertical-align: bottom;
        border-bottom: 2px solid #e3e6f0;
        background-color: #f8f9fc;
        color: var(--gray-dark);
        font-weight: 700;
        font-size: 0.85rem;
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }

    .table tbody + tbody {
        border-top: 2px solid #e3e6f0;
    }

    .table-bordered {
        border: 1px solid #e3e6f0;
    }

    .table-bordered th,
    .table-bordered td {
        border: 1px solid #e3e6f0;
    }

    .table-bordered thead th,
    .table-bordered thead td {
        border-bottom-width: 2px;
    }

    .table-hover tbody tr:hover {
        color: #858796;
        background-color: rgba(0, 0, 0, 0.075);
        transition: all 0.3s ease;
        transform: translateX(5px);
    }

    .table tbody tr {
        transition: all 0.3s ease;
        animation: fadeInRow 0.5s ease-out forwards;
        opacity: 0;
    }

    @keyframes fadeInRow {
        from { 
            opacity: 0; 
            transform: translateY(10px);
        }
        to { 
            opacity: 1; 
            transform: translateY(0);
        }
    }

    .table tbody tr:nth-child(1) { animation-delay: 0.1s; }
    .table tbody tr:nth-child(2) { animation-delay: 0.2s; }
    .table tbody tr:nth-child(3) { animation-delay: 0.3s; }
    .table tbody tr:nth-child(4) { animation-delay: 0.4s; }
    .table tbody tr:nth-child(5) { animation-delay: 0.5s; }
    .table tbody tr:nth-child(n+6) { animation-delay: 0.6s; }

    .text-truncate {
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .font-weight-bold {
        font-weight: 700;
    }

    .text-primary {
        color: var(--primary) !important;
    }

    .text-info {
        color: var(--info) !important;
    }

    .text-muted {
        color: #6c757d !important;
    }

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

    .badge-danger {
        color: #fff;
        background-color: var(--danger);
    }

    .btn-sm {
        padding: 0.25rem 0.5rem;
        font-size: 0.875rem;
        line-height: 1.5;
        border-radius: 0.2rem;
    }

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

    .unread-row {
        background-color: rgba(78, 115, 223, 0.05) !important;
        border-left: 4px solid var(--primary);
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

    /* Responsive */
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
        
        .btn {
            padding: 0.375rem 0.75rem;
            font-size: 0.8rem;
        }
        
        .scroll-to-top {
            right: 0.5rem;
            bottom: 0.5rem;
            width: 2.5rem;
            height: 2.5rem;
            line-height: 40px;
        }
    }

    @media (max-width: 576px) {
        .container-fluid {
            padding: 0.75rem;
        }
        
        .card {
            border-radius: 0.25rem;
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
                        <h1 class="page-heading mb-0">Demandes de Services</h1>
                        <a href="dashboard.php" class="btn btn-primary btn-sm">
                            <i class="fas fa-arrow-left fa-sm text-white-50"></i> Retour au tableau de bord
                        </a>
                    </div>

                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">
                                <i class="fas fa-list"></i> Liste des Demandes de Services
                                <?php if($non_lus > 0): ?>
                                    <span class="badge badge-danger ml-2"><?= $non_lus ?> nouveau(x)</span>
                                <?php endif; ?>
                            </h6>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered table-hover" width="100%" cellspacing="0">
                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>Nom du client</th>
                                            <th>Email</th>
                                            <th>Téléphone</th>
                                            <th>Titre</th>
                                            <th>Description</th>
                                            <th>Type</th>
                                            <th>Date</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                        <?php while ($row = mysqli_fetch_assoc($result)) : ?>
                            <tr class="<?= !$row['est_lu'] ? 'unread-row' : '' ?>">
                                <td class="font-weight-bold text-primary"><?= $row['id'] ?></td>
                                <td class="font-weight-bold"><?= htmlspecialchars($row['nom_client']) ?></td>
                                <td class="text-info"><?= $row['email_client'] ?></td>
                                <td class="text-muted"><?= $row['numTele_client'] ?></td>
                                <td class="text-truncate" style="max-width: 200px;" title="<?= htmlspecialchars($row['titre']) ?>"><?= $row['titre'] ?></td>
                                <td class="text-truncate" style="max-width: 250px;" title="<?= htmlspecialchars($row['description']) ?>"><?= $row['description'] ?></td>
                                <td><span class="badge badge-info"><?= $row['type'] ?></span></td>
                                <td class="text-muted small"><?= date('d/m/Y H:i', strtotime($row['date_creation'])) ?></td>
                                <td>
                                    <div class="d-flex gap-2">
                                        <?php if (!$row['est_lu']) : ?>
                                            <a class="btn btn-success btn-sm" href="?marquer_lu=<?= $row['id'] ?>">
                                                <i class="fas fa-check"></i> Lu
                                            </a>
                                        <?php endif; ?>
                                        <a class="btn btn-danger btn-sm" href="?supprimer=<?= $row['id'] ?>" onclick="return confirm('Supprimer ce message ?')">
                                            <i class="fas fa-trash"></i> Supprimer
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