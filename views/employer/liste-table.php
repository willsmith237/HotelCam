<?php
// views/employer/liste-tables.php
require_once '../../config/check_session.php';
require_once '../../controlleurs/package.php';
requireUserType('employe');

$user = getCurrentUser();
$id_hotel = $user['id_hotel'];

$tableModel = new TableRestaurantModels();
$tables = $tableModel->findTablesByHotel($id_hotel);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des tables</title>
    <link href="../../tools/bootstrap-5.3.8/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../../tools/bootstrap-icons-1.13.1/bootstrap-icons-1.13.1/bootstrap-icons.css">
    <link rel="stylesheet" href="../../tools/datatables/datatables.min.css">
    <script src="../../tools/bootstrap-5.3.8/js/jquery.min.js"></script>
    <script src="../../tools/datatables/datatables.min.js"></script>
     <style>
body{
    background-color: #f4f6f9;
}

/* Conteneur */
.container{
    background: #fff;
    padding: 20px;
    border-radius: 12px;
    box-shadow: 0 2px 15px rgba(0,0,0,0.1);
}

/* Bouton ajouter */
.btn-warning a{
    text-decoration: none;
    font-weight: bold;
}

/* Tableau */
#tableSearch{
    border-collapse: collapse;
    border-radius: 10px;
    overflow: hidden;
    background: #fff;
}

/* Entête */
#tableSearch thead{
    background: #212529;
    color: white;
}

#tableSearch thead th{
    padding: 15px;
    text-align: center;
    font-size: 15px;
    font-weight: 600;
}

/* Corps */
#tableSearch tbody td{
    padding: 12px;
    text-align: center;
    vertical-align: middle;
}

/* Alternance des lignes */
#tableSearch tbody tr:nth-child(even){
    background-color: #f8f9fa;
}

/* Survol */
#tableSearch tbody tr:hover{
    background-color: #fff3cd;
    transition: 0.3s;
}

/* Badges */
.badge{
    padding: 8px 12px;
    font-size: 13px;
    border-radius: 20px;
}

/* Actions */
.text-primary,
.text-danger{
    font-size: 20px;
    text-decoration: none;
    transition: 0.3s;
}

.text-primary:hover{
    color: #0d6efd !important;
    transform: scale(1.2);
}

.text-danger:hover{
    color: #dc3545 !important;
    transform: scale(1.2);
}

/* DataTable */
.dataTables_wrapper .dataTables_filter input{
    border: 1px solid #dee2e6;
    border-radius: 5px;
    padding: 5px 10px;
}

.dataTables_wrapper .dataTables_length select{
    border: 1px solid #dee2e6;
    border-radius: 5px;
    padding: 5px;
}

/* Pagination */
.dataTables_wrapper .dataTables_paginate .paginate_button{
    border-radius: 5px !important;
    margin: 2px;
}

.dataTables_wrapper .dataTables_paginate .paginate_button.current{
    background: #ffc107 !important;
    border: none !important;
    color: #000 !important;
}

/* Responsive */
@media(max-width:768px){
    #tableSearch{
        font-size: 13px;
    }

    .text-primary,
    .text-danger{
        font-size: 16px;
    }
}
</style>
</head>
<body>
    <div class="container p-2 mt-3">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4 class="text-white"><i class="bi bi-table text-warning"></i> Liste des tables</h4>
            <a href="employer.php?page=ajouter-table.php" class="btn btn-warning">
                <i class="bi bi-plus-circle"></i> Ajouter une table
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
        
        <table id="tableSearch" class="table table-striped table-hover table-bordered shadow-sm mt-3 w-100">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Numéro</th>
                    <th>Capacité</th>
                    <th>Statut</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($tables && count($tables) > 0): ?>
                    <?php $i = 1; foreach ($tables as $table): ?>
                        <tr>
                            <td><?php echo $i++; ?></td>
                            <td><?php echo htmlspecialchars($table->numero_table); ?></td>
                            <td><?php echo htmlspecialchars($table->capacite ?? 'Non spécifiée'); ?></td>
                            <td>
                                <?php if ($table->espace_statut == 'disponible'): ?>
                                    <span class="badge bg-success">Disponible</span>
                                <?php elseif ($table->espace_statut == 'occupe'): ?>
                                    <span class="badge bg-danger">Occupé</span>
                                <?php else: ?>
                                    <span class="badge bg-secondary">Maintenance</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <a href="employer.php?page=modifier-table.php&id=<?php echo $table->id_table; ?>" class="text-primary mx-1">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <a href="javascript:void(0)" onclick="confirmerSuppression(<?php echo $table->id_table; ?>)" class="text-danger mx-1">
                                    <i class="bi bi-trash"></i>
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" class="text-center">Aucune table trouvée</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    
    <script>
        $(document).ready(function() {
            $("#tableSearch").DataTable({
                language: {
                    url: "//cdn.datatables.net/plug-ins/1.10.25/i18n/French.json"
                }
            });
        });
        
        function confirmerSuppression(id) {
            if (confirm('Êtes-vous sûr de vouloir supprimer cette table ? Cette action est irréversible.')) {
                window.location.href = 'supprimer-table.php?id=' + id;
            }
        }
    </script>
</body>
</html>