<?php
// views/employer/liste-chambres.php
require_once '../../config/check_session.php';
require_once '../../controlleurs/package.php';
requireUserType('employe');

$user = getCurrentUser();
$id_hotel = $user['id_hotel'];

$chambreModel = new ChambreModels();
$chambres = $chambreModel->findChambresByHotel($id_hotel);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des chambres</title>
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
        <div class="col-md-12 text-end mb-3">
            <a href="employer.php?page=ajouter-chambre.php" class="btn btn-warning">
                <i class="bi bi-plus-circle"></i>
                Ajouter une chambre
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
                    <th>Type</th>
                    <th>Prix (FCFA)</th>
                    <th>Statut</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($chambres && count($chambres) > 0): ?>
                    <?php $i = 1; foreach ($chambres as $chambre): ?>
                        <tr>
                            <td><?php echo $i++; ?></td>
                            <td><?php echo htmlspecialchars($chambre->numero); ?></td>
                            <td><?php echo htmlspecialchars($chambre->type_chambre); ?></td>
                            <td><?php echo number_format($chambre->prix, 0, ',', ' '); ?></td>
                            <td>
                                <?php if ($chambre->espace_statut == 'disponible'): ?>
                                    <span class="badge bg-success">Disponible</span>
                                <?php elseif ($chambre->espace_statut == 'occupe'): ?>
                                    <span class="badge bg-danger">Occupé</span>
                                <?php else: ?>
                                    <span class="badge bg-secondary">Maintenance</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <a href="employer.php?page=modifier-chambres.php&id=<?php echo $chambre->id_chambre; ?>" class="text-primary mx-1">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <a href="javascript:void(0)" onclick="confirmerSuppression(<?php echo $chambre->id_chambre; ?>)" class="text-danger mx-1">
                                    <i class="bi bi-trash"></i>
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" class="text-center">Aucune chambre trouvée</td>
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
            if (confirm('Êtes-vous sûr de vouloir supprimer cette chambre ? Cette action est irréversible.')) {
                window.location.href = 'employer.php?page=supprimer-chambre.php&id=' + id;
            }
        }
    </script>
</body>
</html>