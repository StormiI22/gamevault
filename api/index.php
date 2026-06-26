<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, DELETE');
echo htmlspecialchars($jeu['nom'], ENT_QUOTES, 'UTF-8');

$pdo = new PDO(
  'mysql:host=' . getenv('DB_HOST') . ';dbname=' . getenv('DB_NAME') . ';charset=utf8',
  getenv('DB_USER'),
  getenv('DB_PASS')
);

$method = $_SERVER['REQUEST_METHOD'];
$action = $_GET['action'] ?? 'list';

if ($method === 'GET' && $action === 'list') {
    $stmt = $pdo->query('SELECT * FROM jeux');
    $jeux = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo json_encode($jeux);
    exit;
}
if ($method === 'POST' && $action === 'add') {
    if (empty($_POST['id'])) {
        http_response_code(400);
        echo json_encode(['error' => 'id manquant']);
        exit;
    }
    $data = json_decode(
        file_get_contents('https://jsonplaceholder.typicode.com/todos/' . $_POST['id']),
        true
    );
    $pdo->prepare(
        'INSERT INTO jeux (nom, genre, note, annee) VALUES (?, ?, ?, ?)'
    )->execute([
        $data['title'],
        $data['completed'] ? 10 : 5,
        date('Y')
    ]);
    echo json_encode([
        'message' => 'Jeu ajouté',
        'data' => $data
    ]);
    exit;
}
if ($method === 'GET' && $action === 'get' && isset($_GET['id'])) {
    $stmt = $pdo->prepare('SELECT * FROM jeux WHERE id = ?');
    $stmt->execute([$id]);
    $stmt->execute([$_GET['id']]);
    echo json_encode($stmt->fetch(PDO::FETCH_ASSOC));
    exit;
}

if ($method === 'POST' && $action === 'add') {
  $data = json_decode(file_get_contents('php://input'), true);
  $stmt = $pdo->prepare(
    'INSERT INTO jeux (nom, genre, note, annee) VALUES (?, ?, ?, ?)'
  );
  $stmt->execute([$data['nom'], $data['genre'], $data['note'], $data['annee']]);
  echo json_encode(['success' => true, 'id' => $pdo->lastInsertId()]);
}

if ($method === 'POST' && $action === 'add') {
  $data = json_decode(file_get_contents('php://input'), true);
  if (empty($data['nom']) || strlen($data['nom']) > 255) {
    http_response_code(400);
    echo json_encode(['error' => 'Nom invalide']);
    exit;
  }
  $note = (int)$data['note'];
  if ($note < 1 || $note > 10) {
    http_response_code(400);
    echo json_encode(['error' => 'Note invalide (1-10)']);
    exit;
  }
}


// TODO : ajoute ici les routes de ton API
// Route GET ?action=list  → retourner tous les jeux
// Route POST ?action=add  → ajouter un jeu
// Route GET ?action=get&id=X → retourner un jeu par son id
