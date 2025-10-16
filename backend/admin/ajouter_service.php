<?php
// Connexion à la base de données
require_once '../config/database.php';

// Traitement du formulaire
$message = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nom = trim($_POST['nom']);
    


    
        // Insertion
        $stmt = $conn->prepare("INSERT INTO types_services (nom) VALUES (?)");
        $stmt->bind_param("s", $nom);

        if ($stmt->execute()) {
            $message = "<p style='color:green;'>Service ajouté avec succès.</p>";
        } else {
            $message = "<p style='color:red;'>Erreur : " . $conn->error . "</p>";
        }

        $stmt->close();
    }
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter un Service - TechFormation Admin</title>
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

    .form-group {
        margin-bottom: 1rem;
    }

    .form-control {
        display: block;
        width: 100%;
        height: calc(1.5em + 0.75rem + 2px);
        padding: 0.375rem 0.75rem;
        font-size: 1rem;
        font-weight: 400;
        line-height: 1.5;
        color: #6e707e;
        background-color: #fff;
        background-clip: padding-box;
        border: 1px solid #d1d3e2;
        border-radius: 0.35rem;
        transition: border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out;
    }

    .form-control:focus {
        color: #6e707e;
        background-color: #fff;
        border-color: #bac8f3;
        outline: 0;
        box-shadow: 0 0 0 0.2rem rgba(78, 115, 223, 0.25);
    }

    .form-label {
        margin-bottom: 0.5rem;
        font-weight: 600;
        color: var(--gray-dark);
    }

    .alert {
        position: relative;
        padding: 0.75rem 1.25rem;
        margin-bottom: 1rem;
        border: 1px solid transparent;
        border-radius: 0.35rem;
        animation: slideInDown 0.3s ease-out;
    }

    .alert-success {
        color: #0f5132;
        background-color: #d1e7dd;
        border-color: #badbcc;
    }

    .alert-danger {
        color: #842029;
        background-color: #f8d7da;
        border-color: #f5c2c7;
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

    @keyframes slideInDown {
        from { opacity: 0; transform: translateY(-20px); }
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
        
        .card {
            border-radius: 0.25rem;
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
                            <i class="fas fa-plus-circle text-primary mr-2"></i>
                            Ajouter un Service
                        </h1>
                        <a href="services.php" class="btn btn-primary btn-sm shadow-sm">
                            <i class="fas fa-arrow-left fa-sm text-white-50 mr-1"></i>
                            Retour aux Services
                        </a>
                    </div>

                    <!-- Alert Messages -->
                    <?php if (!empty($message)): ?>
                        <div class="alert alert-danger" role="alert">
                            <i class="fas fa-exclamation-triangle mr-2"></i>
                            <?php echo $message; ?>
                        </div>
                    <?php endif; ?>

                    <!-- Form Card -->
                    <div class="row justify-content-center">
                        <div class="col-xl-8 col-lg-10">
                            <div class="card shadow">
                                <div class="card-header py-3">
                                    <h6 class="m-0 font-weight-bold text-primary">
                                        <i class="fas fa-cogs mr-2"></i>
                                        Informations du Service
                                    </h6>
                                </div>
                                <div class="card-body">
                                    <form action="ajouter_service.php" method="POST" id="serviceForm">
                                        <div class="form-group">
                                            <label for="nom" class="form-label">
                                                <i class="fas fa-tag text-primary mr-1"></i>
                                                Nom du service
                                            </label>
                                            <input type="text" 
                                                   class="form-control" 
                                                   id="nom" 
                                                   name="nom" 
                                                   placeholder="Entrez le nom du service" 
                                                   required>
                                        </div>
                                        
                                        <div class="text-center mt-4">
                                            <button type="submit" class="btn btn-success btn-lg px-5">
                                                <i class="fas fa-plus mr-2"></i>
                                                Ajouter le Service
                                            </button>
                                        </div>
                                    </form>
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

        // Form submission animation
        $('#serviceForm').on('submit', function() {
            const submitBtn = $(this).find('button[type="submit"]');
            submitBtn.html('<i class="fas fa-spinner fa-spin mr-2"></i>Ajout en cours...');
            submitBtn.prop('disabled', true);
        });

        // Form field focus animations
        $('.form-control').on('focus', function() {
            $(this).parent().addClass('focused');
        }).on('blur', function() {
            $(this).parent().removeClass('focused');
        });
    </script>
</body>
</html>

<?php $conn->close(); ?>