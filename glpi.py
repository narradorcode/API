define( 'host', 'localhost' );
define( 'DB_USER', 'name' );
define( 'DB_PASS', '' );
define( 'USUÁRIO', 'usuario' );

$conn = postgres_connect(host, DB_USER, DB_PASS);

try {
    $smtp = new PHPMailer(true);
    $tasks = $smtp->getTasks();
    header('Content-Type: application/json');
    echo json_encode($tasks);
}

catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
} else {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $smtp = new PHPMailer(true);
        $smtp->sendEmail($_POST['to'], $_POST['subject'], $_POST['body']);
        http_response_code(200);
        echo json_encode(['message' => 'Email sent successfully']);
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['error' => $e->getMessage()]);
    }
} else {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
}

function getTasks() {
    $db = new Database(); 
    $query = "SELECT * FROM tasks";
    $result = $db->query($query);
    return $result;
}