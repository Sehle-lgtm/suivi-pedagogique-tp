<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Module Enseignants - TP Sprint 2</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f5f7fa;
            margin: 0;
            padding: 20px;
        }
        .container {
            max-width: 1200px;
            margin: 0 auto;
        }
        .header {
            background: linear-gradient(135deg, #2c3e50, #4a6491);
            color: white;
            padding: 25px;
            border-radius: 12px;
            margin-bottom: 30px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        .header h1 {
            margin: 0 0 10px 0;
            font-size: 28px;
        }
        .header .subtitle {
            opacity: 0.9;
            font-size: 16px;
        }
        .stats {
            background-color: white;
            padding: 15px 25px;
            border-radius: 10px;
            margin-bottom: 25px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.08);
            font-size: 18px;
            color: #2c3e50;
            border-left: 5px solid #3498db;
        }
        .enseignants-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 25px;
        }
        .enseignant-card {
            background: white;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            border-top: 4px solid #3498db;
        }
        .enseignant-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.12);
        }
        .enseignant-nom {
            font-size: 22px;
            font-weight: 600;
            color: #2c3e50;
            margin-bottom: 10px;
        }
        .enseignant-matricule {
            display: inline-block;
            background-color: #e8f4fc;
            color: #2980b9;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 14px;
            font-weight: 500;
            margin-bottom: 15px;
        }
        .enseignant-info {
            margin-bottom: 8px;
            font-size: 15px;
            color: #555;
        }
        .enseignant-info strong {
            color: #2c3e50;
            min-width: 100px;
            display: inline-block;
        }
        .specialite {
            background-color: #f0f7ff;
            padding: 10px 15px;
            border-radius: 8px;
            margin-top: 15px;
            font-weight: 500;
            color: #2c3e50;
            border-left: 4px solid #9b59b6;
        }
        .etudiants-section {
            margin-top: 15px;
            padding-top: 15px;
            border-top: 1px solid #eee;
        }
        .etudiants-title {
            font-weight: 600;
            color: #7f8c8d;
            margin-bottom: 8px;
        }
        .aucun-etudiant {
            color: #95a5a6;
            font-style: italic;
            font-size: 14px;
        }
        .footer {
            text-align: center;
            margin-top: 40px;
            color: #7f8c8d;
            font-size: 14px;
            padding-top: 20px;
            border-top: 1px solid #eee;
        }
        .specialite-icon {
            margin-right: 8px;
        }
        .math { border-left-color: #e74c3c; background-color: #ffeaea; }
        .info { border-left-color: #3498db; background-color: #e8f4fc; }
        .physique { border-left-color: #9b59b6; background-color: #f5eef8; }
        .test { border-left-color: #f39c12; background-color: #fef5e7; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>📚 Module Enseignants</h1>
            <div class="subtitle">TP Sprint 2 - Gestion des enseignants</div>
        </div>

        <?php
        // Données JSON
        $jsonData = '{"status":"success","message":"TP Sprint 2 - Module Enseignants","data":{"enseignants":[{"id":1,"matricule":"ENS002","nom":"Martin","prenom":"Sophie","specialite":"Math\u00e9matiques","created_at":"2025-12-06T16:46:21.000000Z","updated_at":"2025-12-06T16:46:21.000000Z","etudiants":[]},{"id":2,"matricule":"ENS001","nom":"Dupont","prenom":"Jean","specialite":"Informatique","created_at":"2025-12-06T16:46:22.000000Z","updated_at":"2025-12-06T16:46:22.000000Z","etudiants":[]},{"id":3,"matricule":"ENS003","nom":"Leroy","prenom":"Pierre","specialite":"Physique","created_at":"2025-12-06T16:46:23.000000Z","updated_at":"2025-12-06T16:46:23.000000Z","etudiants":[]},{"id":4,"matricule":"TEST001","nom":"Test","prenom":"Prof","specialite":"Test","created_at":"2025-12-06T16:50:06.000000Z","updated_at":"2025-12-06T16:50:06.000000Z","etudiants":[]}],"count":4}}';

        $data = json_decode($jsonData, true);

        if ($data['status'] === 'success') {
            $enseignants = $data['data']['enseignants'];
            $count = $data['data']['count'];
        ?>

        <div class="stats">
            📊 <strong><?php echo $count; ?></strong> enseignant<?php echo $count > 1 ? 's' : ''; ?> trouvé<?php echo $count > 1 ? 's' : ''; ?>
        </div>

        <div class="enseignants-grid">
            <?php foreach ($enseignants as $enseignant):
                // Déterminer la classe CSS pour la spécialité
                $specialiteClass = '';
                $specialiteIcon = '🎓';

                switch(strtolower($enseignant['specialite'])) {
                    case 'mathématiques':
                    case 'mathematiques':
                        $specialiteClass = 'math';
                        $specialiteIcon = '∫';
                        break;
                    case 'informatique':
                        $specialiteClass = 'info';
                        $specialiteIcon = '💻';
                        break;
                    case 'physique':
                        $specialiteClass = 'physique';
                        $specialiteIcon = '⚛️';
                        break;
                    case 'test':
                        $specialiteClass = 'test';
                        $specialiteIcon = '🧪';
                        break;
                    default:
                        $specialiteClass = '';
                        $specialiteIcon = '🎓';
                }
            ?>
            <div class="enseignant-card">
                <div class="enseignant-nom">
                    <?php echo htmlspecialchars($enseignant['prenom'] . ' ' . $enseignant['nom']); ?>
                </div>
                <div class="enseignant-matricule">
                    #<?php echo htmlspecialchars($enseignant['matricule']); ?>
                </div>

                <div class="enseignant-info">
                    <strong>ID:</strong> <?php echo $enseignant['id']; ?>
                </div>

                <div class="specialite <?php echo $specialiteClass; ?>">
                    <span class="specialite-icon"><?php echo $specialiteIcon; ?></span>
                    <?php echo htmlspecialchars($enseignant['specialite']); ?>
                </div>

                <div class="enseignant-info">
                    <strong>Créé le:</strong>
                    <?php echo date('d/m/Y à H:i', strtotime($enseignant['created_at'])); ?>
                </div>

                <div class="enseignant-info">
                    <strong>Mis à jour:</strong>
                    <?php echo date('d/m/Y à H:i', strtotime($enseignant['updated_at'])); ?>
                </div>

                <div class="etudiants-section">
                    <div class="etudiants-title">📋 Étudiants assignés:</div>
                    <?php if (empty($enseignant['etudiants'])): ?>
                        <div class="aucun-etudiant">Aucun étudiant assigné</div>
                    <?php else: ?>
                        <ul style="margin: 0; padding-left: 20px;">
                            <?php foreach ($enseignant['etudiants'] as $etudiant): ?>
                                <li><?php echo htmlspecialchars($etudiant); ?></li>
                            <?php endforeach; ?>
                        </ul>
                    <?php endif; ?>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <?php } else { ?>
            <div style="background-color: #ffebee; color: #c62828; padding: 20px; border-radius: 8px; text-align: center;">
                ❌ Erreur: <?php echo htmlspecialchars($data['message'] ?? 'Impossible de charger les données'); ?>
            </div>
        <?php } ?>

        <div class="footer">
            TP Sprint 2 - Module Enseignants |
            Données mises à jour le <?php echo date('d/m/Y à H:i'); ?>
        </div>
    </div>

    <script>
        // Optionnel: Tri par nom ou spécialité
        document.addEventListener('DOMContentLoaded', function() {
            console.log('✅ Module Enseignants chargé avec succès');
            console.log('Total enseignants: <?php echo $count; ?>');
        });
    </script>
</body>
</html>
