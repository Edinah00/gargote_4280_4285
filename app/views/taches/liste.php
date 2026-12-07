<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Mes tâches</title>
  <link rel="stylesheet" href="/flight-mvc-validation-skeleton/public/css/bootstrap.min.css">
</head>
<body class="bg-light">
<!-- TODO: menu (Accueil, Mes tâches, Dashboard, Profil, Admin si admin, Déconnexion) -->
<div class="container mt-4">
  <h4>Mes tâches</h4>
  <!-- TODO: formulaire de recherche + filtre statut + tri -->
  <table class="table table-striped">
    <thead><tr><th>Titre</th><th>Statut</th><th>Date limite</th><th></th></tr></thead>
    <tbody>
    <?php foreach ($taches as $t): ?>
      <tr>
        <td><?= e($t['titre']) ?></td>
        <td><?= e($t['statut']) ?></td>
        <td><?= e($t['date_limite']) ?></td>
        <!-- TODO: liens détail / modifier, bouton supprimer avec confirmation -->
        <td></td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
  <?php if (empty($taches)): ?>
    <!-- TODO: message "Aucune tâche" plus soigné -->
    <p class="text-muted">Aucune tâche.</p>
  <?php endif; ?>
  <!-- TODO: pagination -->
</div>
</body>
</html>
