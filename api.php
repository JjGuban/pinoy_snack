<?php
header('Content-Type: application/json');

$prices = [
    'chocnut' => 15,
    'pompoms' => 10,
    'chickadees' => 12
];

$action = $_GET['action'] ?? '';

$input = json_decode(file_get_contents('php://input'), true);
if (!$input) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid or missing JSON input']);
    exit;
}

switch ($action) {
    case 'placeOrder':
        $cash = filter_var($input['cash'] ?? null, FILTER_VALIDATE_FLOAT);
        if ($cash === false || $cash < 0) {
            http_response_code(400);
            echo json_encode(['error' => 'Invalid cash input.']);
            exit;
        }

        $total = 0;
        foreach ($prices as $snack => $price) {
            $qty = filter_var($input[$snack] ?? 0, FILTER_VALIDATE_INT);
            if ($qty > 0) {
                $total += $qty * $price;
            }
        }

        if ($total === 0) {
            http_response_code(400);
            echo json_encode(['error' => 'Please order at least one item.']);
            exit;
        }

        if ($cash < $total) {
            http_response_code(400);
            echo json_encode(['error' => 'Insufficient cash. Total is ₱' . $total]);
            exit;
        }

        $change = $cash - $total;

        echo json_encode([
            'success' => true,
            'total' => $total,
            'change' => $change
        ]);
        exit;

    default:
        http_response_code(400);
        echo json_encode(['error' => 'Invalid action']);
        exit;
}
?>
