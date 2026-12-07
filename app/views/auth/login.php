<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Connexion</title>
  <link rel="stylesheet" href="/flight-mvc-validation-skeleton/public/css/bootstrap.min.css">
</head>
<body class="bg-light">
<div class="container mt-5" style="max-width:420px">
  <div class="card"><div class="card-body">
    <h4 class="text-center">Connexion</h4>
    <?php if (!empty($error)): ?>
      <div class="alert alert-danger"><?= e($error) ?></div>
    <?php endif; ?>
    <form method="post" action="/login">
      <div class="mb-3"><label class="form-label">Email</label>
        <input name="email" type="email" class="form-control"></div>
      <div class="mb-3"><label class="form-label">Mot de passe</label>
        <input name="password" type="password" class="form-control"></div>
      <button class="btn btn-primary w-100" type="submit">Se connecter</button>
    </form>
    <!-- TODO: liens vers /register et /mot-de-passe-oublie -->
  </div></div>
</div>
</body>
</html>
