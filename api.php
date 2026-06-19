<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, DELETE');

// Connexion à la base de données
$pdo = new PDO(
  'mysql:host=' . getenv('DB_HOST') . ';dbname=' . getenv('DB_NAME') . ';charset=utf8',
  getenv('DB_USER'),
  getenv('DB_PASS')
);

$method = $_SERVER['REQUEST_METHOD'];
$action = $_GET['action'] ?? 'list';

if ($method === 'GET' && $action === 'list') {
    $stmt = $pdo->query('SELECT * FROM jeux');
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
    exit;
}
if ($method === 'GET' && $action === 'get' && isset($_GET['id'])) {
    $stmt = $pdo->prepare('SELECT * FROM jeux WHERE id = ?');
    $stmt->execute([$_GET['id']]);
    echo json_encode($stmt->fetch(PDO::FETCH_ASSOC));
    exit;
}
if ($method === 'POST' && $action === 'add') {
    $id = $_POST['id'] ?? null;
    if (!$id) {
        http_response_code(400);
        echo json_encode(['error' => 'id manquant']);
        exit;
    }
    $json = file_get_contents('https://jsonplaceholder.typicode.com/todos/' . $id);
    $data = json_decode($json, true);
    $stmt = $pdo->prepare(
        'INSERT INTO jeux (nom, genre, note, annee) VALUES (?, ?, ?, ?)'
        );
    $stmt->execute([
        $data['title'],
        $data['completed'],
        date('Y')
    ]);
    echo json_encode([
        'message' => 'Jeu ajouté',
        'data' => $data
    ]);
    exit;
}
// TODO : ajoute ici les routes de ton API o
// Route GET ?action=list  → retourner tous les jeux o
// Route POST ?action=add  → ajouter un jeu o
// Route GET ?action=get&id=X → retourner un jeu par son id o
