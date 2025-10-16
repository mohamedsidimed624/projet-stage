<?php
include '../config/database.php'; // votre fichier de connexion à la base

// Marquer comme lu
if (isset($_GET['marquer_lu'])) {
    $id = intval($_GET['marquer_lu']);
    $conn->query("UPDATE messages_contact SET est_lu = 1 WHERE id = $id");
    header("Location: lire_support.php");
    exit;
}

// Supprimer un message
if (isset($_GET['supprimer'])) {
    $id = intval($_GET['supprimer']);
    $conn->query("DELETE FROM messages_contact WHERE id = $id");
    header("Location: lire_support.php");
    exit;
}

// Récupérer tous les messages
$result = $conn->query("SELECT * FROM messages_contact ORDER BY date_envoi DESC");

// Compter les messages non lus
$count_result = $conn->query("SELECT COUNT(*) AS non_lus FROM messages_contact WHERE est_lu = 0");
$count_data = $count_result->fetch_assoc();
$non_lus = $count_data['non_lus'];
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Messages de Contact - TechFormation Admin</title>
    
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
            box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15);
            animation: slideInUp 0.6s ease-out;
        }

        .card-header {
            padding: 0.75rem 1.25rem;
            margin-bottom: 0;
            background-color: var(--gray-100);
            border-bottom: 1px solid var(--gray-200);
            border-top-left-radius: calc(0.35rem - 1px);
            border-top-right-radius: calc(0.35rem - 1px);
        }

        .card-body {
            flex: 1 1 auto;
            padding: 1.25rem;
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
            font-weight: 700;
            text-transform: uppercase;
            font-size: 0.8rem;
            letter-spacing: 0.02rem;
        }

        .table-bordered {
            border: 1px solid var(--gray-200);
        }

        .table-bordered th,
        .table-bordered td {
            border: 1px solid var(--gray-200);
        }

        .table-bordered thead th,
        .table-bordered thead td {
            border-bottom-width: 2px;
        }

        .table tbody tr {
            transition: all 0.2s ease-in-out;
            animation: fadeInRow 0.5s ease-out;
            animation-fill-mode: both;
        }

        .table tbody tr:hover {
            background-color: var(--gray-100);
            transform: translateX(2px);
        }

        .table tbody tr:nth-child(1) { animation-delay: 0.1s; }
        .table tbody tr:nth-child(2) { animation-delay: 0.2s; }
        .table tbody tr:nth-child(3) { animation-delay: 0.3s; }
        .table tbody tr:nth-child(4) { animation-delay: 0.4s; }
        .table tbody tr:nth-child(5) { animation-delay: 0.5s; }
        .table tbody tr:nth-child(6) { animation-delay: 0.6s; }
        .table tbody tr:nth-child(7) { animation-delay: 0.7s; }
        .table tbody tr:nth-child(8) { animation-delay: 0.8s; }
        .table tbody tr:nth-child(9) { animation-delay: 0.9s; }
        .table tbody tr:nth-child(10) { animation-delay: 1.0s; }

        /* Utility Classes */
        .mb-3 {
            margin-bottom: 1rem;
        }

        .mt-4 {
            margin-top: 1.5rem;
        }

        .d-flex {
            display: flex;
        }

        .gap-2 {
            gap: 0.5rem;
        }

        .text-truncate {
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .font-weight-bold {
            font-weight: 700;
        }

        .text-primary {
            color: var(--primary);
        }

        .text-success {
            color: var(--success);
        }

        .text-info {
            color: var(--info);
        }

        .text-muted {
            color: var(--gray-600);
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

        .badge-warning {
            color: #212529;
            background-color: var(--warning);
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

        .unread-row {
            background-color: rgba(78, 115, 223, 0.05) !important;
            border-left: 4px solid var(--primary);
        }

        .read-row {
            background-color: rgba(28, 200, 138, 0.05) !important;
            border-left: 4px solid var(--success);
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
            border-radius: 100%;
            transition: all 0.3s;
        }

        .scroll-to-top:hover {
            color: white;
            background: var(--primary);
            text-decoration: none;
        }

        .rounded {
            border-radius: 0.35rem;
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

            .btn-sm {
                padding: 0.25rem 0.5rem;
                font-size: 0.875rem;
                line-height: 1.5;
                border-radius: 0.2rem;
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
                            <i class="fas fa-envelope mr-2"></i>Messages de Contact
                        </h1>
                        <div class="d-flex gap-2">
                            <span class="badge badge-warning font-weight-bold">
                                <i class="fas fa-exclamation-circle mr-1"></i>
                                <?= $non_lus ?> non lus
                            </span>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="mb-3">
                        <a href="dashboard.php" class="btn btn-primary">
                            <i class="fas fa-arrow-left mr-2"></i>Retour au tableau de bord
                        </a>
                    </div>

                    <!-- Messages Card -->
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">
                                <i class="fas fa-list mr-2"></i>Liste des Messages
                            </h6>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                                    <thead>
                                        <tr>
                                            <th class="font-weight-bold">Nom</th>
                                            <th class="font-weight-bold">Email</th>
                                            <th class="font-weight-bold">Message</th>
                                            <th class="font-weight-bold">Date</th>
                                            <th class="font-weight-bold">Statut</th>
                                            <th class="font-weight-bold">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php while ($row = $result->fetch_assoc()) : ?>
                                            <tr class="<?= $row['est_lu'] ? 'read-row' : 'unread-row' ?>">
                                                <td class="font-weight-bold"><?= htmlspecialchars($row['nom']) ?></td>
                                                <td><?= htmlspecialchars($row['email']) ?></td>
                                                <td class="text-truncate" style="max-width: 300px;"><?= nl2br(htmlspecialchars($row['message'])) ?></td>
                                                <td><?= date('d/m/Y H:i', strtotime($row['date_envoi'])) ?></td>
                                                <td>
                                                    <?php if ($row['est_lu']) : ?>
                                                        <span class="badge badge-success">
                                                            <i class="fas fa-check mr-1"></i>Lu
                                                        </span>
                                                    <?php else : ?>
                                                        <span class="badge badge-danger">
                                                            <i class="fas fa-exclamation mr-1"></i>Non lu
                                                        </span>
                                                    <?php endif; ?>
                                                </td>
                                                <td>
                                                    <div class="d-flex gap-2">
                                                        <?php if (!$row['est_lu']) : ?>
                                                            <a class="btn btn-success btn-sm" href="?marquer_lu=<?= $row['id'] ?>" title="Marquer comme lu">
                                                                <i class="fas fa-check"></i>
                                                            </a>
                                                        <?php endif; ?>
                                                        <a class="btn btn-danger btn-sm" href="?supprimer=<?= $row['id'] ?>" onclick="return confirm('Supprimer ce message ?')" title="Supprimer">
                                                            <i class="fas fa-trash"></i>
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