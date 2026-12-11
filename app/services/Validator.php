<?php
class Validator {

  public static function validerProduit(array $input, CategorieRepository $categories): array {
    $values = [
      'nom' => trim((string)($input['nom'] ?? '')),
      'prix' => trim((string)($input['prix'] ?? '')),
      'stock' => trim((string)($input['stock'] ?? '')),
      'categorie_id' => trim((string)($input['categorie_id'] ?? '')),
      'disponible' => (string)($input['disponible'] ?? ''),
    ];
    $errors = [];

    if ($values['nom'] === '' || mb_strlen($values['nom']) > 100) {
      $errors['nom'] = 'Le nom est obligatoire et doit contenir au maximum 100 caractères.';
    }

    $prix = filter_var($values['prix'], FILTER_VALIDATE_INT);
    if ($prix === false || $prix < 0) {
      $errors['prix'] = 'Le prix doit être un nombre entier positif ou nul.';
    }

    $stock = filter_var($values['stock'], FILTER_VALIDATE_INT);
    if ($stock === false || $stock < 0) {
      $errors['stock'] = 'Le stock doit être un nombre entier positif ou nul.';
    }

    $categorieId = filter_var($values['categorie_id'], FILTER_VALIDATE_INT);
    if ($categorieId === false || $categorieId < 1 || !$categories->existe((int)$categorieId)) {
      $errors['categorie_id'] = 'Choisissez une catégorie valide.';
    }

    if (!in_array($values['disponible'], ['0', '1'], true)) {
      $errors['disponible'] = 'Choisissez une disponibilité valide.';
    }

    if (!$errors) {
      $values['prix'] = (int)$prix;
      $values['stock'] = (int)$stock;
      $values['categorie_id'] = (int)$categorieId;
      $values['disponible'] = (int)$values['disponible'];
    }

    return ['values' => $values, 'errors' => $errors];
  }

  public static function normalizeTelephone($tel) {
    return preg_replace('/\s+/', '', trim((string)$tel));
  }

  public static function validateRegister(array $input, UserRepository $repo = null) {
    $errors = [
      'nom' => '', 'prenom' => '', 'email' => '',
      'password' => '', 'confirm_password' => '', 'telephone' => ''
    ];

    $values = [
      'nom' => trim((string)($input['nom'] ?? '')),
      'prenom' => trim((string)($input['prenom'] ?? '')),
      'email' => trim((string)($input['email'] ?? '')),
      'telephone' => self::normalizeTelephone($input['telephone'] ?? ''),
    ];

    $password = (string)($input['password'] ?? '');
    $confirm  = (string)($input['confirm_password'] ?? '');

    if (mb_strlen($values['nom']) < 2) $errors['nom'] = "Le nom doit contenir au moins 2 caractères.";
    if (mb_strlen($values['prenom']) < 2) $errors['prenom'] = "Le prénom doit contenir au moins 2 caractères.";

    if ($values['email'] === '') $errors['email'] = "L'email est obligatoire.";
    elseif (!filter_var($values['email'], FILTER_VALIDATE_EMAIL))
      $errors['email'] = "L'email n'est pas valide (ex: nom@domaine.com).";

    if (strlen($password) < 8) $errors['password'] = "Le mot de passe doit contenir au moins 8 caractères.";

    if (strlen($confirm) < 8) $errors['confirm_password'] = "Veuillez confirmer le mot de passe (min 8 caractères).";
    elseif ($password !== $confirm) {
      $errors['confirm_password'] = "Les mots de passe ne correspondent pas.";
      if ($errors['password'] === '') $errors['password'] = "Vérifiez le mot de passe et sa confirmation.";
    }

    $tel = $values['telephone'];
    if (strlen($tel) < 8 || strlen($tel) > 15) $errors['telephone'] = "Le téléphone doit contenir entre 8 et 15 chiffres.";
    elseif (!preg_match('/^[0-9]+$/', $tel)) $errors['telephone'] = "Le téléphone ne doit contenir que des chiffres.";

    if ($repo && $errors['email'] === '' && $repo->emailExists($values['email'])) {
      $errors['email'] = "Cet email est déjà utilisé.";
    }

    $ok = true;
    foreach ($errors as $m) { if ($m !== '') { $ok = false; break; } }

    return ['ok' => $ok, 'errors' => $errors, 'values' => $values];
  }
}
