// FICHIER VOLONTAIREMENT VULNÉRABLE — usage pédagogique uniquement
<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

$pdo = new PDO(
  'mysql:host=' . getenv('DB_HOST') . ';dbname=' . getenv('DB_NAME'),
  getenv('DB_USER'), getenv('DB_PASS')
);

$action = $_GET['action'] ?? 'list';
$method = $_SERVER['REQUEST_METHOD'];

if ($action === 'list') {
  // VULNÉRABLE : id injecté directement dans la requête
  $id = $_GET['id'] ?? '';
  if ($id) {
  $stmt = $pdo->prepare('SELECT * FROM jeux WHERE id = ?');
  $stmt->execute([$id]);
  } else {
    $stmt = $pdo->query('SELECT * FROM jeux');
  }
  echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
}

if ($method === 'POST' && $action === 'add') {
  $data = json_decode(file_get_contents('php://input'), true);
  // VULNÉRABLE : données insérées sans échappement
  $nom = $data['nom'];
  $pdo->query("INSERT INTO jeux (nom, genre, note) VALUES ('$nom', 'Test', 5)");
  echo json_encode(['success' => true]);
}

if ($action === 'collection') {
    $user_id = $_GET['user_id'] ?? 1;
    // VULNÉRABLE : aucune vérification que user_id correspond à l'utilisateur connecté
    $stmt = $pdo->prepare('SELECT * FROM jeux WHERE id = ?');
    $stmt->execute([$id]);
    $stmt->execute([$user_id]);
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
  }