<?php
// views/admin_hotel/liste-employers.php
require_once '../../config/check_session.php';
require_once '../../controlleurs/package.php';

requireUserType('admin');

$user = getCurrentUser();
$id_hotel = $user['id_hotel'];

$employermodels = new EmployerModels();
$employers = $employermodels->findByHotel($id_hotel);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des employés - HotelCam</title>
    <link href="../../tools/bootstrap-5.3.8/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../../tools/bootstrap-icons-1.13.1/bootstrap-icons-1.13.1/bootstrap-icons.css">
    <link rel="stylesheet" href="../../tools/datatables/datatables.min.css">
    <script src="../../tools/bootstrap-5.3.8/js/jquery.min.js"></script>
    <script src="../../tools/datatables/datatables.min.js"></script>
    <style>
        body {
            background-color: #f4f6f9;
            font-family: 'Poppins', sans-serif;
        }

        .container {
            background: #fff;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 2px 15px rgba(0,0,0,0.1);
            margin-top: 30px;
        }

        .page-title {
            color: #ff9800;
            font-weight: 600;
            margin-bottom: 20px;
            border-left: 4px solid #ff9800;
            padding-left: 15px;
        }

        .btn-add {
            background: #ff9800;
            color: black;
            padding: 8px 20px;
            border-radius: 8px;
            text-decoration: none;
            transition: 0.3s;
        }
        .btn-add:hover {
            background: #e68900;
            color: black;
        }

        #tableEmployers {
            border-collapse: collapse;
            border-radius: 10px;
            overflow: hidden;
        }

        #tableEmployers thead {
            background: #212529;
            color: white;
        }

        #tableEmployers thead th {
            padding: 12px;
            text-align: center;
        }

        #tableEmployers tbody td {
            padding: 10px;
            text-align: center;
            vertical-align: middle;
        }

        #tableEmployers tbody tr:hover {
            background-color: #fff3cd;
        }

        .badge-fonction {
            background: #ff9800;
            color: black;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 11px;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="page-title">
            <i class="bi bi-people-fill text-warning me-2"></i>
            Liste des employés
        </h2>
        <a href="admin-hotel.php?page=add-employer.php" class="btn-add">
            <i class="bi bi-person-plus-fill"></i> Ajouter un employé
        </a>
    </div>

    <?php if (isset($_GET['success'])): ?>
        <div class="alert alert-success alert-dismissible fade show">
            <?php echo htmlspecialchars($_GET['msg']); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php if (isset($_GET['error'])): ?>
        <div class="alert alert-danger alert-dismissible fade show">
            <?php echo htmlspecialchars($_GET['msg']); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <table id="tableEmployers" class="table table-striped table-bordered w-100">
        <thead>
            <tr>
                <th>#</th>
                <th>Nom complet</th>
                <th>Email</th>
                <th>Téléphone</th>
                <th>Fonction</th>
                <th>Statut</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($employers && count($employers) > 0): ?>
                <?php $i = 1; foreach ($employers as $emp): ?>
                    <tr>
                        <td><?php echo $i++; ?></td>
                        <td><?php echo htmlspecialchars($emp->prenom . ' ' . $emp->nom); ?></td>
                        <td><?php echo htmlspecialchars($emp->email); ?></td>
                        <td><?php echo htmlspecialchars($emp->telephone); ?></td>
                        <td>
                            <span class="badge-fonction"><?php echo htmlspecialchars($emp->fonction); ?></span>
                        </td>
                        <td>
                            <?php if ($emp->statut_employer == 1): ?>
                                <span class="badge bg-success">Actif</span>
                            <?php else: ?>
                                <span class="badge bg-danger">Inactif</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <a href="admin-hotel.php?page=modifier-employer.php?id=<?php echo $emp->id_employer; ?>" 
                               class="btn btn-sm btn-warning" title="Modifier">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <a href="javascript:void(0)" 
                               onclick="confirmerSuppression(<?php echo $emp->id_employer; ?>, '<?php echo htmlspecialchars($emp->prenom . ' ' . $emp->nom); ?>')" 
                               class="btn btn-sm btn-danger" title="Supprimer">
                                <i class="bi bi-trash"></i>
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="7" class="text-center py-4">
                        <i class="bi bi-people-fill fs-1 text-secondary"></i>
                        <p class="mt-2">Aucun employé enregistré pour cet hôtel.</p>
                        <a href="add-employer.php" class="btn btn-warning btn-sm">
                            Ajouter un employé
                        </a>
                    </td>
                </tr>
            <?php endif; ?>
        </tbody>
    <table>
</div>

<script>
    $(document).ready(function() {
        $("#tableEmployers").DataTable({
            language: {
                url: "//cdn.datatables.net/plug-ins/1.10.25/i18n/French.json"
            },
            order: [[0, 'asc']],
            pageLength: 10
        });
    });

    function confirmerSuppression(id, nom) {
        if (confirm('Êtes-vous sûr de vouloir supprimer l\'employé "' + nom + '" ? Cette action est irréversible.')) {
            window.location.href = '../../controlleurs/employercontrollers/EmployerControllers.php?action=delete&id=' + id;
        }
    }
</script>

</body>
</html>