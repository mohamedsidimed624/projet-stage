<?php
include('../config/database.php');

if (!isset($_GET['id'])) {
    echo "Aucun utilisateur sélectionné.";
    exit;
}

$id = intval($_GET['id']);
$query = "SELECT u.*, f.nom_formation, f.duree, f.frais 
          FROM utilisateur u
          LEFT JOIN formations f ON u.id_formation = f.id_formation
          WHERE u.id_utilisateur = $id";

$result = mysqli_query($conn, $query);

if (!$result || mysqli_num_rows($result) === 0) {
    echo "Utilisateur introuvable.";
    exit;
}

$user = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Détails de l'Utilisateur - TechFormation Admin</title>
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

    .page-heading {
        color: var(--gray-dark);
        font-size: 1.75rem;
        font-weight: 400;
        line-height: 1.2;
        margin-bottom: 1.5rem;
        animation: slideInLeft 0.5s ease-out;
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

    .card-header {
        padding: 0.75rem 1.25rem;
        margin-bottom: 0;
        background-color: #f8f9fc;
        border-bottom: 1px solid #e3e6f0;
        border-top-left-radius: 0.35rem;
        border-top-right-radius: 0.35rem;
    }

    .card-body {
        flex: 1 1 auto;
        padding: 1.25rem;
    }

    .info-item {
        display: flex;
        align-items: center;
        padding: 0.75rem 0;
        border-bottom: 1px solid #e3e6f0;
        transition: background-color 0.2s ease;
    }

    .info-item:last-child {
        border-bottom: none;
    }

    .info-item:hover {
        background-color: #f8f9fc;
        border-radius: 0.25rem;
    }

    .info-label {
        font-weight: 600;
        color: var(--gray-dark);
        min-width: 140px;
        margin-right: 1rem;
    }

    .info-value {
        color: #6e707e;
        flex: 1;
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

    .badge-primary {
        color: #fff;
        background-color: var(--primary);
    }

    .badge-success {
        color: #fff;
        background-color: var(--success);
    }

    .badge-info {
        color: #fff;
        background-color: var(--info);
    }

    .badge-warning {
        color: #212529;
        background-color: var(--warning);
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
        
        .info-item {
            flex-direction: column;
            align-items: flex-start;
        }
        
        .info-label {
            min-width: auto;
            margin-bottom: 0.25rem;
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
                        <h1 class="page-heading mb-0">
                            <i class="fas fa-user-circle text-primary mr-2"></i>
                            Détails de l'Utilisateur
                        </h1>
                        <a href="utilisateurs.php" class="btn btn-primary btn-sm shadow-sm">
                            <i class="fas fa-arrow-left fa-sm text-white-50 mr-1"></i>
                            Retour aux Utilisateurs
                        </a>
                    </div>

                    <!-- User Details Card -->
                    <div class="row justify-content-center">
                        <div class="col-xl-8 col-lg-10">
                            <div class="card shadow">
                                <div class="card-header py-3">
                                    <h6 class="m-0 font-weight-bold text-primary">
                                        <i class="fas fa-id-card mr-2"></i>
                                        Profil Utilisateur - <?= htmlspecialchars($user['nom'] . ' ' . $user['prenom']) ?>
                                    </h6>
                                </div>
                                <div class="card-body">
                                    <!-- Personal Information -->
                                    <div class="mb-4">
                                        <h6 class="text-primary font-weight-bold mb-3">
                                            <i class="fas fa-user mr-2"></i>
                                            Informations Personnelles
                                        </h6>
                                        
                                        <div class="info-item">
                                            <div class="info-label">
                                                <i class="fas fa-user text-primary mr-2"></i>
                                                Nom :
                                            </div>
                                            <div class="info-value">
                                                <?= htmlspecialchars($user['nom']) ?>
                                            </div>
                                        </div>
                                        
                                        <div class="info-item">
                                            <div class="info-label">
                                                <i class="fas fa-user text-primary mr-2"></i>
                                                Prénom :
                                            </div>
                                            <div class="info-value">
                                                <?= htmlspecialchars($user['prenom']) ?>
                                            </div>
                                        </div>
                                        
                                        <div class="info-item">
                                            <div class="info-label">
                                                <i class="fas fa-envelope text-primary mr-2"></i>
                                                Email :
                                            </div>
                                            <div class="info-value">
                                                <a href="mailto:<?= htmlspecialchars($user['email']) ?>" class="text-primary">
                                                    <?= htmlspecialchars($user['email']) ?>
                                                </a>
                                            </div>
                                        </div>
                                        
                                        <div class="info-item">
                                            <div class="info-label">
                                                <i class="fas fa-phone text-primary mr-2"></i>
                                                Téléphone :
                                            </div>
                                            <div class="info-value">
                                                <a href="tel:<?= htmlspecialchars($user['numero_telephone']) ?>" class="text-primary">
                                                    <?= htmlspecialchars($user['numero_telephone']) ?>
                                                </a>
                                            </div>
                                        </div>
                                        
                                        <div class="info-item">
                                            <div class="info-label">
                                                <i class="fas fa-birthday-cake text-primary mr-2"></i>
                                                Âge :
                                            </div>
                                            <div class="info-value">
                                                <?= htmlspecialchars($user['age']) ?> ans
                                            </div>
                                        </div>
                                        
                                        <div class="info-item">
                                            <div class="info-label">
                                                <i class="fas fa-graduation-cap text-primary mr-2"></i>
                                                Niveau :
                                            </div>
                                            <div class="info-value">
                                                <?php
                                                $niveau = htmlspecialchars($user['niveau']);
                                                $badgeClass = 'badge-info';
                                                switch(strtolower($niveau)) {
                                                    case 'débutant':
                                                    case 'licence1':
                                                    case 'licence2':
                                                        $badgeClass = 'badge-success';
                                                        break;
                                                    case 'intermédiaire':
                                                    case 'licence3':
                                                    case 'master1':
                                                        $badgeClass = 'badge-warning';
                                                        break;
                                                    case 'avancé':
                                                    case 'master2':
                                                    case 'doctorat':
                                                        $badgeClass = 'badge-primary';
                                                        break;
                                                }
                                                ?>
                                                <span class="badge <?= $badgeClass ?>"><?= $niveau ?></span>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <!-- Formation Information -->
                                    <div class="mb-4">
                                        <h6 class="text-primary font-weight-bold mb-3">
                                            <i class="fas fa-book mr-2"></i>
                                            Formation
                                        </h6>
                                        
                                        <div class="info-item">
                                            <div class="info-label">
                                                <i class="fas fa-book-open text-primary mr-2"></i>
                                                Formation :
                                            </div>
                                            <div class="info-value">
                                                <?php if ($user['nom_formation']): ?>
                                                    <span class="badge badge-primary">
                                                        <?= htmlspecialchars($user['nom_formation']) ?>
                                                    </span>
                                                <?php else: ?>
                                                    <span class="text-muted">Non attribuée</span>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                        
                                        <div class="info-item">
                                            <div class="info-label">
                                                <i class="fas fa-clock text-primary mr-2"></i>
                                                Durée :
                                            </div>
                                            <div class="info-value">
                                                <?php if ($user['duree']): ?>
                                                    <span class="badge badge-info">
                                                        <?= htmlspecialchars($user['duree']) ?> heures
                                                    </span>
                                                <?php else: ?>
                                                    <span class="text-muted">-</span>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                        
                                        <div class="info-item">
                                            <div class="info-label">
                                                <i class="fas fa-euro-sign text-primary mr-2"></i>
                                                Frais :
                                            </div>
                                            <div class="info-value">
                                                <?php if (isset($user['frais'])): ?>
                                                    <span class="badge badge-success">
                                                        <?= number_format($user['frais'], 2) ?> €
                                                    </span>
                                                <?php else: ?>
                                                    <span class="text-muted">-</span>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <!-- Action Buttons -->
                                    <div class="text-center mt-4">
                                        <a href="utilisateurs.php" class="btn btn-primary mr-2">
                                            <i class="fas fa-list mr-2"></i>
                                            Liste des Utilisateurs
                                        </a>
                                        <a href="ajouter_utilisateur.php" class="btn btn-success">
                                            <i class="fas fa-user-plus mr-2"></i>
                                            Ajouter un Utilisateur
                                        </a>
                                    </div>
                                </div>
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
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-easing/1.4.1/jquery.easing.min.js"></script>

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

        // Info item hover effects
        $('.info-item').hover(
            function() {
                $(this).addClass('shadow-sm');
            },
            function() {
                $(this).removeClass('shadow-sm');
            }
        );
    </script>
</body>
</html>