<?php
ob_start(); // Start output buffering immediately
header("Content-Type: application/json; charset=utf-8");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization");

// 3.1 Blindagem global (JSON Firewall)
ini_set('display_errors', 0);
ini_set('log_errors', 1);
error_reporting(E_ALL);

// Generate Trace ID
$traceId = bin2hex(random_bytes(8));

function jsonResponse($data, $code = 200) {
    ob_clean(); // Clear any previous output
    http_response_code($code);
    echo json_encode($data);
    exit;
}

// Error Handler
set_error_handler(function($errno, $errstr, $errfile, $errline) use ($traceId) {
    if (!(error_reporting() & $errno)) return;
    $msg = "[{$traceId}] Error: {$errstr} | {$errfile}:{$errline}";
    error_log($msg);
    jsonResponse([
        'success' => false,
        'error_code' => 'INTERNAL_ERROR',
        'message' => 'Ocorreu um erro interno. Contacte o suporte.',
        'trace_id' => $traceId,
        'debug_msg' => $errstr // Optional: remove in production
    ], 500);
});

// Exception Handler
set_exception_handler(function($e) use ($traceId) {
    $msg = "[{$traceId}] Exception: " . $e->getMessage() . " | " . $e->getFile() . ":" . $e->getLine();
    error_log($msg);
    jsonResponse([
        'success' => false,
        'error_code' => 'EXCEPTION',
        'message' => $e->getMessage(),
        'trace_id' => $traceId
    ], 500);
});

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0);
}

// Database Connection
require_once '../config/database.php';
try {
    $conn = Database::connect();
} catch (Exception $e) {
    throw new Exception("Database Connection Failed: " . $e->getMessage());
}

$action = $_GET['action'] ?? '';
error_log("API Request: Method=" . $_SERVER['REQUEST_METHOD'] . " Action=" . $action);

// --- HELPER FUNCTIONS ---

function validateToken($conn) {
    $headers = getallheaders();
    $authHeader = $headers['Authorization'] ?? '';
    if (preg_match('/Bearer\s(\S+)/', $authHeader, $matches)) {
        $token = $matches[1];
        // Check token validity AND reservation status
        $stmt = $conn->prepare("
            SELECT rt.reservation_id 
            FROM reservation_tokens rt
            JOIN reservations r ON rt.reservation_id = r.id
            WHERE rt.token = ? 
              AND rt.expires_at > NOW()
              AND r.status != 'checked_out'
        ");
        $stmt->execute([$token]);
        $resId = $stmt->fetchColumn();
        if ($resId) return $resId;
    }
    jsonResponse(['success' => false, 'error_code' => 'AUTH_REQUIRED', 'message' => 'Sessão expirada ou inválida'], 401);
}

function getHotelConfig($id, $name) {
    // Basic Config Map
    $configs = [
        15 => ['logo' => 'https://app.fusioncore.com.br/assets/clients/logo.png', 'background' => 'https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?q=80&w=2070'],
        20 => ['logo' => 'https://app.fusioncore.com.br/assets/clients/logo.png', 'background' => 'https://images.unsplash.com/photo-1551882547-ff40c63fe5fa?q=80&w=2070']
    ];
    $defaults = ['logo' => 'https://app.fusioncore.com.br/assets/clients/logo.png', 'background' => 'https://images.unsplash.com/photo-1542314831-068cd1dbfeeb?q=80&w=2070'];
    
    $config = $configs[$id] ?? $defaults;
    return array_merge(['name' => $name, 'id' => $id], $config);
}

function ensureGuestRequestTraceColumn($conn) {
    static $checked = false;
    if ($checked) return;
    $checked = true;
    try {
        $stmt = $conn->query("SHOW COLUMNS FROM guest_requests LIKE 'trace_id'");
        if ($stmt->rowCount() === 0) {
            $conn->exec("ALTER TABLE guest_requests ADD COLUMN trace_id VARCHAR(32) NULL AFTER channel");
        }
    } catch (Exception $e) {
        // ignore, best effort
    }
}

function fetchActiveStayId($conn, $reservationId) {
    $stmt = $conn->prepare("SELECT id FROM stays WHERE reservation_id = ? AND status != 'checked_out' ORDER BY id DESC LIMIT 1");
    $stmt->execute([$reservationId]);
    $stayId = $stmt->fetchColumn();
    return $stayId ?: null;
}

function getSpaServiceDetails($conn, $serviceId) {
    $stmt = $conn->prepare("SELECT id, name, price, duration_minutes, resource_type FROM spa_services WHERE id = ? AND active = 1");
    $stmt->execute([$serviceId]);
    $service = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$service) return null;
    if (!$service['resource_type']) {
        $service['resource_type'] = 'cama_massagem';
    }
    return $service;
}

function getSpaResourcesByType($conn, $filialId, $resourceType) {
    $stmt = $conn->prepare("SELECT id, name, type, capacity FROM spa_resources WHERE filial_id = ? AND type = ? AND status = 'active' ORDER BY name");
    $stmt->execute([$filialId, $resourceType]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function fetchSpaBookingsForDate($conn, $filialId, $date, $resourceType) {
    $stmt = $conn->prepare("
        SELECT b.resource_id, b.start_time, b.end_time, b.status
        FROM spa_bookings b
        JOIN spa_resources r ON b.resource_id = r.id
        WHERE b.filial_id = ? AND DATE(b.start_time) = ? AND r.type = ? AND b.status != 'cancelled'
    ");
    $stmt->execute([$filialId, $date, $resourceType]);
    $bookings = [];
    while ($booking = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $bookings[$booking['resource_id']][] = $booking;
    }
    return $bookings;
}

function isOverlap($startA, $endA, $startB, $endB) {
    return ($startA < $endB) && ($endA > $startB);
}

function allocateSpaResource($conn, $filialId, $resourceType, DateTimeImmutable $slotStart, DateTimeImmutable $slotEnd) {
    $resources = getSpaResourcesByType($conn, $filialId, $resourceType);
    if (!$resources) {
        return null;
    }

    $slotStartStr = $slotStart->format('Y-m-d H:i:s');
    $slotEndStr = $slotEnd->format('Y-m-d H:i:s');
    $stmt = $conn->prepare("
        SELECT COUNT(*) as booking_count
        FROM spa_bookings
        WHERE resource_id = ? 
          AND filial_id = ? 
          AND status != 'cancelled'
          AND start_time < ?
          AND end_time > ?
    ");

    foreach ($resources as $resource) {
        $stmt->execute([$resource['id'], $filialId, $slotEndStr, $slotStartStr]);
        $count = (int)$stmt->fetchColumn();
        $capacity = max(1, (int)$resource['capacity']);
        if ($count < $capacity) {
            return $resource;
        }
    }

    return null;
}

// --- ACTIONS ---

if ($action === 'hotel_info') {
    $config = getHotelConfig(20, 'Fusion Resort');
    jsonResponse(['success' => true, 'data' => $config]);

} elseif ($action === 'log_event') {
    // Logger placeholder
    jsonResponse(['success' => true]);

} elseif ($action === 'chat_messages') {
    $resId = validateToken($conn);
    $stmt = $conn->prepare("SELECT sender, message, created_at FROM guest_chat_messages WHERE reservation_id = ? ORDER BY created_at ASC");
    $stmt->execute([$resId]);
    $msgs = $stmt->fetchAll(PDO::FETCH_ASSOC);
    jsonResponse(['success' => true, 'data' => $msgs]);

} elseif ($action === 'send_message' || $action === 'send_chat_message') {
    $resId = validateToken($conn);
    $input = json_decode(file_get_contents('php://input'), true);
    $message = $input['message'] ?? '';
    if (trim($message) === '') jsonResponse(['success' => false, 'error' => 'Mensagem vazia'], 400);

    // 1. Get Reservation Details (filial_id, guest_id)
    $stmtRes = $conn->prepare("SELECT filial_id, guest_id FROM reservations WHERE id = ?");
    $stmtRes->execute([$resId]);
    $resDetails = $stmtRes->fetch(PDO::FETCH_ASSOC);
    
    if (!$resDetails) jsonResponse(['success' => false, 'error' => 'Reserva não encontrada'], 404);

    // 2. Find or Create Thread
    $stmtThread = $conn->prepare("SELECT id FROM guest_chat_threads WHERE reservation_id = ?");
    $stmtThread->execute([$resId]);
    $threadId = $stmtThread->fetchColumn();

    if (!$threadId) {
        $stmtCreate = $conn->prepare("INSERT INTO guest_chat_threads (filial_id, reservation_id, guest_id, status, created_at, updated_at) VALUES (?, ?, ?, 'open', NOW(), NOW())");
        $stmtCreate->execute([$resDetails['filial_id'], $resId, $resDetails['guest_id']]);
        $threadId = $conn->lastInsertId();
    } else {
        // Update timestamp
        $conn->prepare("UPDATE guest_chat_threads SET updated_at = NOW() WHERE id = ?")->execute([$threadId]);
    }

    // 3. Insert Message linked to Thread
    $stmt = $conn->prepare("INSERT INTO guest_chat_messages (thread_id, reservation_id, sender, message, created_at) VALUES (?, ?, 'guest', ?, NOW())");
    $stmt->execute([$threadId, $resId, $message]);
    
    jsonResponse(['success' => true]);

} elseif ($action === 'login') {
    $data = json_decode(file_get_contents("php://input"), true);
    $resId = $data['reservation_id'] ?? '';
    $surname = $data['surname'] ?? '';

    if (!$resId || !$surname) {
        jsonResponse(['success' => false, 'message' => 'Dados incompletos'], 400);
    }

    $stmt = $conn->prepare("SELECT r.id, g.name FROM reservations r JOIN guests g ON r.guest_id = g.id WHERE r.id = ?");
    $stmt->execute([$resId]);
    $reservation = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($reservation) {
        $guestName = mb_strtolower($reservation['name']);
        $searchSurname = mb_strtolower($surname);
        if (strpos($guestName, $searchSurname) !== false) {
            $token = bin2hex(random_bytes(32));
            $expiresAt = date('Y-m-d H:i:s', strtotime('+7 days'));
            $stmtToken = $conn->prepare("INSERT INTO reservation_tokens (reservation_id, token, type, expires_at) VALUES (?, ?, 'guest_app', ?)");
            $stmtToken->execute([$reservation['id'], $token, $expiresAt]);
            jsonResponse(['success' => true, 'token' => $token, 'guest_name' => $reservation['name']]);
        }
    }
    jsonResponse(['success' => false, 'error_code' => 'INVALID_CREDENTIALS', 'message' => 'Reserva não encontrada ou sobrenome incorreto'], 401);

} elseif ($action === 'debug_db') {
    $cfg = Database::getConfig();
    jsonResponse([
        'success' => true,
        'host' => $cfg['host'],
        'database' => $cfg['db_name']
    ]);

} elseif ($action === 'requests') {
    $resId = validateToken($conn);
    $stmt = $conn->prepare("SELECT id, type, title, description, status, metadata_json, unavailable_reason, proposed_alternative, created_at FROM guest_requests WHERE reservation_id = ? ORDER BY created_at DESC");
    $stmt->execute([$resId]);
    $requests = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Map status for display
    foreach ($requests as &$req) {
        $s = $req['status'];
        $t = $req['type'];
        
        $label = ucfirst($s);
        
        if ($s === 'pending' || $s === 'a_confirmar') {
            $label = 'A Confirmar';
        } elseif ($s === 'in_progress' || $s === 'em_andamento') {
            if (in_array($t, ['restaurant', 'room_service'])) {
                $label = 'Preparando';
            } else {
                $label = 'Em Andamento';
            }
        } elseif ($s === 'completed' || $s === 'concluido') {
            $label = 'Concluído';
        } elseif ($s === 'cancelled' || $s === 'cancelado') {
            $label = 'Cancelado';
        }
        
        $req['status_label'] = $label;
    }
    
    jsonResponse(['success' => true, 'data' => $requests]);

} elseif ($action === 'tours') {
    // Static Tours for now
    $tours = [
        ['id' => 1, 'name' => 'City Tour', 'description' => 'Conheça os principais pontos turísticos.', 'image' => 'https://images.unsplash.com/photo-1542314831-068cd1dbfeeb?q=80&w=500'],
        ['id' => 2, 'name' => 'Mergulho', 'description' => 'Explore a vida marinha local.', 'image' => 'https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?q=80&w=500']
    ];
    jsonResponse(['success' => true, 'data' => $tours]);

} elseif ($action === 'partners') {
    // Static Partners
    $partners = [
        ['id' => 1, 'name' => 'Restaurante Local', 'benefit' => '10% de desconto', 'image' => 'https://cdn-icons-png.flaticon.com/512/3003/3003984.png']
    ];
    jsonResponse(['success' => true, 'data' => $partners]);

} elseif ($action === 'hotels') {
    // Static Hotels
    $hotels = [
        ['id' => 20, 'name' => 'Fusion Resort', 'location' => 'Bahia', 'image' => 'https://images.unsplash.com/photo-1551882547-ff40c63fe5fa?q=80&w=500']
    ];
    jsonResponse(['success' => true, 'data' => $hotels]);

} elseif ($action === 'reservation') {
    $resId = validateToken($conn);
    // Logic similar to original but simplified/safe
    $stmt = $conn->prepare("
        SELECT r.id, r.check_in, r.check_out, r.total_price, r.filial_id,
               g.name as guest_name, h.name as hotel_name,
               hrt.name as room_type, hr.number as room_number
        FROM reservations r
        JOIN guests g ON r.guest_id = g.id
        LEFT JOIN hotel_rooms hr ON r.room_id = hr.id
        LEFT JOIN hotel_room_types hrt ON hr.room_type_id = hrt.id
        LEFT JOIN hotels h ON r.filial_id = h.id
        WHERE r.id = ?
    ");
    $stmt->execute([$resId]);
    $data = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($data) {
        $data['hotel_details'] = getHotelConfig($data['filial_id'], $data['hotel_name']);
        
        // Financials
        $stmtCons = $conn->prepare("SELECT SUM(total) FROM stay_items WHERE reservation_id = ?");
        $stmtCons->execute([$resId]);
        $consumptions = $stmtCons->fetchColumn() ?: 0;
        
        $stmtPaid = $conn->prepare("SELECT SUM(amount) FROM reservation_payments WHERE reservation_id = ?");
        $stmtPaid->execute([$resId]);
        $paid = $stmtPaid->fetchColumn() ?: 0;
        
        $total = $data['total_price'] + $consumptions;
        $data['financials'] = [
            'room_price' => $data['total_price'],
            'consumptions' => $consumptions,
            'total' => $total,
            'paid' => $paid,
            'balance' => $total - $paid
        ];
    }
    jsonResponse(['success' => true, 'data' => $data]);

} elseif ($action === 'amenities') {
    // Static Amenities List
    $amenities = [
        'Banho' => [
            ['id' => 'toalha_banho', 'name' => 'Toalha de Banho', 'description' => 'Toalha de banho extra macia', 'price' => 0],
            ['id' => 'toalha_rosto', 'name' => 'Toalha de Rosto', 'description' => 'Toalha de rosto extra', 'price' => 0],
            ['id' => 'piso_banheiro', 'name' => 'Piso de Banheiro', 'description' => 'Toalha de piso para banheiro', 'price' => 0],
            ['id' => 'roupao', 'name' => 'Roupão', 'description' => 'Roupão de piquet tamanho único', 'price' => 0],
        ],
        'Cama' => [
            ['id' => 'travesseiro', 'name' => 'Travesseiro Extra', 'description' => 'Travesseiro de plumas sintéticas', 'price' => 0],
            ['id' => 'cobertor', 'name' => 'Cobertor', 'description' => 'Cobertor de microfibra', 'price' => 0],
            ['id' => 'lencol', 'name' => 'Jogo de Lençol', 'description' => 'Troca de roupa de cama completa', 'price' => 0],
        ],
        'Higiene' => [
            ['id' => 'sabonete', 'name' => 'Sabonete', 'description' => 'Sabonete em barra 50g', 'price' => 0],
            ['id' => 'shampoo', 'name' => 'Shampoo', 'description' => 'Shampoo 2 em 1 30ml', 'price' => 0],
            ['id' => 'kit_dental', 'name' => 'Kit Dental', 'description' => 'Escova e pasta de dente', 'price' => 0],
            ['id' => 'papel_higienico', 'name' => 'Papel Higiênico', 'description' => 'Rolo de papel higiênico folha dupla', 'price' => 0],
        ]
    ];
    
    $flatList = [];
    foreach ($amenities as $cat => $items) {
        foreach ($items as $item) {
            $item['category'] = $cat;
            $flatList[] = $item;
        }
    }
    jsonResponse(['success' => true, 'data' => $flatList]);

} elseif ($action === 'create_request' || $action === 'place_request') {
    $resId = validateToken($conn);
    $input = json_decode(file_get_contents('php://input'), true);

    if (!$input || empty($input['type'])) {
        jsonResponse(['success' => false, 'error_code' => 'INVALID_INPUT', 'message' => 'Tipo de solicitação inválido'], 400);
    }

    $providedReservationId = intval($input['reservation_id'] ?? 0);
    if (!$providedReservationId) {
        jsonResponse(['success' => false, 'error_code' => 'RESERVATION_REQUIRED', 'message' => 'reservation_id é obrigatório'], 400);
    }
    if ($providedReservationId !== intval($resId)) {
        jsonResponse(['success' => false, 'error_code' => 'RESERVATION_MISMATCH', 'message' => 'Reserva inválida para este token'], 403);
    }

    $validTypes = ['restaurant', 'room_service', 'spa', 'beauty_salon', 'taxi', 'laundry', 'amenities', 'cleaning', 'maintenance', 'special_request', 'checkout', 'pool_bar', 'bar', 'cafe', 'nautica', 'equipments'];
    if (!in_array($input['type'], $validTypes)) {
        jsonResponse(['success' => false, 'error_code' => 'INVALID_REQUEST_TYPE', 'message' => 'Tipo desconhecido'], 400);
    }

    $metadata = $input['metadata'] ?? [];
    $items = $input['items'] ?? ($metadata['items'] ?? []);
    if (!is_array($items)) {
        $items = [];
    }
    if (in_array($input['type'], ['restaurant', 'pool_bar', 'bar', 'cafe']) && empty($items)) {
        jsonResponse(['success' => false, 'error_code' => 'EMPTY_ITEMS', 'message' => 'Adicione ao menos um item ao pedido'], 400);
    }

    $stmtRes = $conn->prepare("SELECT guest_id, filial_id, room_id FROM reservations WHERE id = ?");
    $stmtRes->execute([$resId]);
    $resData = $stmtRes->fetch(PDO::FETCH_ASSOC);

    if (!$resData) {
        jsonResponse(['success' => false, 'error_code' => 'RESERVATION_NOT_FOUND', 'message' => 'Reserva não encontrada'], 404);
    }

    $filialId = $resData['filial_id'] ?: 20;
    $guestId = $resData['guest_id'];
    $roomId = $resData['room_id'];

    $title = $input['title'] ?? ucfirst(str_replace('_', ' ', $input['type']));
    $description = trim($input['description'] ?? '');
    if (!$description && !empty($input['notes'])) {
        $description = $input['notes'];
    }

    if (!empty($items)) {
        $metadata['items'] = $items;
    }
    if (!empty($input['notes'])) {
        $metadata['notes'] = $input['notes'];
    }
    $metadata['origin'] = $input['origin'] ?? ($metadata['origin'] ?? 'guest_app');

    // Auto-detect 'cafe' type based on items content to ensure correct KDS routing
    if ($input['type'] === 'restaurant' && !empty($items)) {
        $tempItemIds = [];
        foreach ($items as $itm) {
            $tId = $itm['id'] ?? 0;
            $tName = $itm['name'] ?? '';
            if ((!$tId || $tId == 0) && $tName) {
                $stmtFind = $conn->prepare("SELECT id FROM restaurant_items WHERE name = ? AND filial_id = ? LIMIT 1");
                $stmtFind->execute([$tName, $filialId]);
                $fId = $stmtFind->fetchColumn();
                if ($fId) $tId = $fId;
            }
            if ($tId) $tempItemIds[] = $tId;
        }

        if (!empty($tempItemIds)) {
            $placeholders = implode(',', array_fill(0, count($tempItemIds), '?'));
            $stmtCheckCafe = $conn->prepare("
                SELECT COUNT(*) FROM restaurant_items 
                WHERE id IN ($placeholders) 
                AND (
                    FIND_IN_SET('cafe', pdv) 
                    OR FIND_IN_SET('cafe', station) 
                    OR category IN ('Café', 'Cafe', 'Lanches', 'Salgados', 'Sobremesas', 'Petiscos', 'Doces', 'Bolos', 'Tortas')
                )
            ");
            $stmtCheckCafe->execute($tempItemIds);
            $cafeCount = $stmtCheckCafe->fetchColumn();

            // If all resolved items are Cafe items, switch type to 'cafe'
            if ($cafeCount > 0 && $cafeCount == count($tempItemIds)) {
                $input['type'] = 'cafe';
                // Update title if it was generated by default
                if (!isset($input['title'])) {
                    $title = 'Cafe';
                }
            }
        }
    }

    $metadataJson = json_encode($metadata);

    $traceId = bin2hex(random_bytes(8));
    $payloadLog = json_encode($input, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    $startTime = microtime(true);

    $orderId = null;
    $conn->beginTransaction();
    try {
        if ($input['type'] === 'taxi') {
            if (empty($metadata['destination']) || empty($metadata['date']) || (empty($metadata['time']) && empty($metadata['pickup_time']))) {
                throw new Exception("Destino, Data e Horário são obrigatórios para Táxi.");
            }

            $pickup = $metadata['pickup_time'] ?? ($metadata['date'] . ' ' . $metadata['time']);
            $description .= " [Destino: {$metadata['destination']} | Horário: {$pickup}]";
        }

        ensureGuestRequestTraceColumn($conn);

        $stmtReq = $conn->prepare("
            INSERT INTO guest_requests (reservation_id, guest_id, filial_id, type, title, description, metadata_json, status, trace_id, created_at, updated_at)
            VALUES (?, ?, ?, ?, ?, ?, ?, 'pending', ?, NOW(), NOW())
        ");
        $stmtReq->execute([$resId, $guestId, $filialId, $input['type'], $title, $description, $metadataJson, $traceId]);
        $requestId = $conn->lastInsertId();
        $verifyStmt = $conn->prepare("SELECT id FROM guest_requests WHERE id = ? AND trace_id = ?");
        $verifyStmt->execute([$requestId, $traceId]);
        if (!$verifyStmt->fetchColumn()) {
            throw new Exception("Falha ao confirmar a solicitação");
        }

        if (in_array($input['type'], ['restaurant', 'room_service', 'pool_bar', 'bar', 'cafe'])) {
            $itemsToInsert = $metadata['items'] ?? [];
            
            // Validate Availability and Fix Item IDs
            $itemIds = [];
            foreach ($itemsToInsert as &$itm) {
                $iId = $itm['id'] ?? 0;
                $iName = $itm['name'] ?? '';
                
                // If ID is missing but Name exists, try to find the item ID
                if ((!$iId || $iId == 0) && $iName) {
                    $stmtFind = $conn->prepare("SELECT id FROM restaurant_items WHERE name = ? AND filial_id = ? LIMIT 1");
                    $stmtFind->execute([$iName, $filialId]);
                    $foundId = $stmtFind->fetchColumn();
                    if ($foundId) {
                        $itm['id'] = $foundId;
                        $iId = $foundId;
                    }
                }
                
                if ($iId) $itemIds[] = $iId;
            }
            unset($itm); // break reference

            if (!empty($itemIds)) {
                $placeholders = implode(',', array_fill(0, count($itemIds), '?'));
                $stmtCheck = $conn->prepare("SELECT name FROM restaurant_items WHERE id IN ($placeholders) AND is_unavailable = 1");
                $stmtCheck->execute($itemIds);
                $unavailableItems = $stmtCheck->fetchAll(PDO::FETCH_COLUMN);
                
                if (!empty($unavailableItems)) {
                     throw new Exception("Os seguintes itens não estão disponíveis: " . implode(', ', $unavailableItems));
                }
            }

            $total = 0;
            foreach ($itemsToInsert as $item) {
                $qty = $item['qty'] ?? $item['quantity'] ?? 1;
                $price = $item['price'] ?? 0;
                $total += ($qty * $price);
            }
            $pdv = $metadata['pdv'] ?? 'Room Service';

            $stmtRoomNum = $conn->prepare("SELECT number FROM hotel_rooms WHERE id = ?");
            $stmtRoomNum->execute([$roomId]);
            $roomNum = $stmtRoomNum->fetchColumn() ?: 'Q-APP';
            $tableIdentifier = "UH " . $roomNum;

            $stmtOrd = $conn->prepare("
                INSERT INTO restaurant_orders (filial_id, empresa_id, table_number, status, total_amount, notes, created_at, updated_at, guest_request_id, type)
                VALUES (?, ?, ?, 'pending', ?, ?, NOW(), NOW(), ?, ?)
            ");
            $stmtOrd->execute([$filialId, $filialId, $tableIdentifier, $total, $input['notes'] ?? '', $requestId, $input['type']]);
            $orderId = $conn->lastInsertId();

            $stmtItem = $conn->prepare("INSERT INTO restaurant_order_items (order_id, item_id, item_name, quantity, unit_price, total_price, notes, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, NOW())");
            
            // Prepare stay_items insertion for instant financial sync
            $stayId = fetchActiveStayId($conn, $resId);
            $stmtStayItem = null;
            if ($stayId) {
                $stmtStayItem = $conn->prepare("
                    INSERT INTO stay_items (stay_id, reservation_id, type, description, amount, quantity, total, created_at)
                    VALUES (?, ?, 'restaurant_order', ?, ?, ?, ?, NOW())
                ");
            }

            foreach ($itemsToInsert as $item) {
                $iId = $item['id'] ?? 0;
                $iName = $item['name'] ?? 'Item'; // Ensure name is available
                $qty = $item['qty'] ?? $item['quantity'] ?? 1;
                $price = $item['price'] ?? 0;
                $notes = $item['notes'] ?? '';
                $iTotal = $qty * $price;
                
                // 1. Add to restaurant order
                // Note: Modified schema to include item_name in case item_id is 0 or invalid
                $stmtItem->execute([$orderId, $iId, $iName, $qty, $price, $iTotal, $notes]);

                // 2. Add to stay_items (Financial Account)
                if ($stmtStayItem) {
                    // Description format: "Restaurante: Nome do Item" or "Bar: Nome do Item"
                    $prefix = ucfirst(str_replace('_', ' ', $input['type']));
                    $desc = "{$prefix}: " . $iName;
                    // amount = unit price, total = total price
                    $stmtStayItem->execute([$stayId, $resId, $desc, $price, $qty, $iTotal]);
                }
            }

            $metadata['pdv_order_id'] = $orderId;
            if ($stayId) {
                $metadata['stay_id'] = $stayId;
                $metadata['synced_financial'] = true;
            }
            
            $stmtUpd = $conn->prepare("UPDATE guest_requests SET metadata_json = ? WHERE id = ?");
            $stmtUpd->execute([json_encode($metadata), $requestId]);
        }

        if (in_array($input['type'], ['spa', 'nautica', 'equipments', 'beauty_salon'])) {
            $serviceId = $metadata['service_id'] ?? 0;
            $date = $metadata['date'] ?? date('Y-m-d');
            $time = $metadata['time'] ?? date('H:i');
            
            // Check availability and allocate resource
            $start = DateTimeImmutable::createFromFormat('Y-m-d H:i', "{$date} {$time}");
            if (!$start) throw new Exception("Data/Hora inválida");
            
            $serviceDetails = getSpaServiceDetails($conn, $serviceId);
            if (!$serviceDetails) throw new Exception("Serviço não encontrado");
            
            $end = $start->add(new DateInterval("PT{$serviceDetails['duration_minutes']}M"));
            
            $resource = allocateSpaResource($conn, $filialId, $serviceDetails['resource_type'], $start, $end);
            if (!$resource) {
                throw new Exception("Não há disponibilidade para este horário.");
            }

            $price = $serviceDetails['price'] ?? 0;

            $stmtSpa = $conn->prepare("
                INSERT INTO spa_bookings (filial_id, reservation_id, guest_id, service_id, resource_id, start_time, end_time, status, price, created_at)
                VALUES (?, ?, ?, ?, ?, ?, ?, 'a_confirmar', ?, NOW())
            ");
            $stmtSpa->execute([
                $filialId, 
                $resId, 
                $guestId, 
                $serviceId, 
                $resource['id'],
                $start->format('Y-m-d H:i:s'), 
                $end->format('Y-m-d H:i:s'), 
                $price
            ]);
            $metadata['spa_booking_id'] = $conn->lastInsertId();
            $metadata['resource_name'] = $resource['name'];

            // Financial Sync (Stay Items)
            $stayId = fetchActiveStayId($conn, $resId);
            
            $stmtStayItem = $conn->prepare("
                INSERT INTO stay_items (stay_id, reservation_id, type, description, amount, quantity, total, created_at)
                VALUES (?, ?, 'spa_booking', ?, ?, 1, ?, NOW())
            ");
            $desc = "Agendamento: " . $serviceDetails['name'];
            $stmtStayItem->execute([$stayId ?: null, $resId, $desc, $price, $price]);
            
            if ($stayId) {
                $metadata['stay_id'] = $stayId;
            }
            $metadata['synced_financial'] = true;

            $conn->prepare("UPDATE guest_requests SET metadata_json = ? WHERE id = ?")->execute([json_encode($metadata), $requestId]);
        }

        if ($input['type'] === 'laundry') {
            $itemsToInsert = $metadata['items'] ?? [];
            $total = 0;
            foreach ($itemsToInsert as $item) {
                $qty = $item['qty'] ?? $item['quantity'] ?? 1;
                $price = $item['price'] ?? 0;
                $total += ($qty * $price);
            }

            $stmtLaund = $conn->prepare("
                INSERT INTO laundry_orders (filial_id, guest_id, reservation_id, guest_request_id, status, total_estimated, created_at, updated_at)
                VALUES (?, ?, ?, ?, 'solicitado', ?, NOW(), NOW())
            ");
            $stmtLaund->execute([$filialId, $guestId, $resId, $requestId, $total]);
            $orderId = $conn->lastInsertId();

            $stmtLItem = $conn->prepare("INSERT INTO laundry_order_items (order_id, item_id, item_name, quantity, unit_price, total_price, created_at) VALUES (?, ?, ?, ?, ?, ?, NOW())");
            foreach ($itemsToInsert as $item) {
                $iId = $item['id'] ?? 0;
                $iName = $item['name'] ?? 'Item';
                $qty = $item['qty'] ?? $item['quantity'] ?? 1;
                $price = $item['price'] ?? 0;
                $iTotal = $qty * $price;
                $stmtLItem->execute([$orderId, $iId, $iName, $qty, $price, $iTotal]);
            }
            
            $metadata['laundry_order_id'] = $orderId;
            $conn->prepare("UPDATE guest_requests SET metadata_json = ? WHERE id = ?")->execute([json_encode($metadata), $requestId]);
        }

        if ($input['type'] === 'checkout') {
            // Idempotency: Check if there is already an open task for this room
            $stmtCheck = $conn->prepare("SELECT id FROM housekeeping_tasks WHERE filial_id = ? AND room_id = ? AND status != 'liberado'");
            $stmtCheck->execute([$filialId, $roomId]);
            $existingTask = $stmtCheck->fetchColumn();

            if ($existingTask) {
                // Update existing task to 'saida' (checkout) and link request
                $stmtUpd = $conn->prepare("UPDATE housekeeping_tasks SET type = 'saida', priority = 'alta', guest_request_id = ?, updated_at = NOW() WHERE id = ?");
                $stmtUpd->execute([$requestId, $existingTask]);
                $taskId = $existingTask;
            } else {
                // Create new 'saida' task
                $stmtGov = $conn->prepare("
                    INSERT INTO housekeeping_tasks (filial_id, room_id, type, priority, status, guest_request_id, created_at, updated_at)
                    VALUES (?, ?, 'saida', 'alta', 'sujo', ?, NOW(), NOW())
                ");
                $stmtGov->execute([$filialId, $roomId, $requestId]);
                $taskId = $conn->lastInsertId();
            }

            $metadata['housekeeping_task_id'] = $taskId;
            $conn->prepare("UPDATE guest_requests SET metadata_json = ? WHERE id = ?")->execute([json_encode($metadata), $requestId]);
        }

        $conn->commit();
        $stayId = fetchActiveStayId($conn, $resId);
        $duration = round((microtime(true) - $startTime) * 1000);
        error_log(sprintf('[GUEST_REQ] trace=%s reservation=%s type=%s request_id=%s order_id=%s stay_id=%s duration=%dms payload=%s',
            $traceId,
            $resId,
            $input['type'],
            $requestId,
            $orderId ?? 'null',
            $stayId ?? 'null',
            $duration,
            $payloadLog
        ));
        jsonResponse([
            'success' => true,
            'trace_id' => $traceId,
            'request_id' => $requestId,
            'reservation_id' => $resId,
            'stay_id' => $stayId,
            'restaurant_order_id' => $orderId,
            'stay_item_id' => null
        ]);
    } catch (Throwable $e) {
        if ($conn->inTransaction()) {
            $conn->rollBack();
        }
        error_log("API Error: " . $e->getMessage() . "\n" . $e->getTraceAsString());
        jsonResponse(['success' => false, 'error_code' => 'INTERNAL_ERROR', 'message' => 'Erro interno ao processar solicitação: ' . $e->getMessage()], 500);
    }

} elseif ($action === 'services') {
    // Return static list + dynamic availability if needed
    $services = [
        ['id' => 'room_service', 'name' => 'Room Service', 'icon' => 'room_service'],
        ['id' => 'bar', 'name' => 'Bar', 'icon' => 'local_bar'],
        ['id' => 'poolbar', 'name' => 'Pool Bar', 'icon' => 'pool'],
        ['id' => 'nautica', 'name' => 'Náutica', 'icon' => 'anchor'],
        ['id' => 'beauty_salon', 'name' => 'Salão de Beleza', 'icon' => 'content_cut'],
        ['id' => 'cafe', 'name' => 'Café', 'icon' => 'coffee'],
        ['id' => 'spa', 'name' => 'SPA', 'icon' => 'spa'],
        ['id' => 'laundry', 'name' => 'Lavanderia', 'icon' => 'local_laundry_service'],
        ['id' => 'taxi', 'name' => 'Táxi / Transfer', 'icon' => 'local_taxi'],
        ['id' => 'amenities', 'name' => 'Amenities', 'icon' => 'soap'],
        ['id' => 'cleaning', 'name' => 'Limpeza', 'icon' => 'cleaning_services'],
        ['id' => 'maintenance', 'name' => 'Manutenção', 'icon' => 'build']
    ];
    jsonResponse(['success' => true, 'data' => $services]);

} elseif ($action === 'get_menu') {
    $resId = validateToken($conn);
    
    // Get filial_id from reservation
    $stmtRes = $conn->prepare("SELECT filial_id FROM reservations WHERE id = ?");
    $stmtRes->execute([$resId]);
    $filialId = $stmtRes->fetchColumn();
    
    if (!$filialId) {
        jsonResponse(['success' => false, 'message' => 'Reserva sem filial associada'], 400);
    }

    $pdv = $_GET['pdv'] ?? 'restaurante';
    $params = [$filialId];
    $sql = "SELECT id, name, description, price, COALESCE(category, 'Geral') as category FROM restaurant_items WHERE is_active = 1 AND filial_id = ? AND (is_unavailable = 0 OR is_unavailable IS NULL)";
    
    // Filter by PDV
    if ($pdv === 'bar') {
        $sql .= " AND (pdv = 'bar' OR category IN ('Bebidas', 'Drinks', 'Bar') OR station = 'bar')";
    } elseif ($pdv === 'cafe') {
        $sql .= " AND (pdv = 'cafe' OR station = 'cafe' OR category IN ('Café', 'Cafe', 'Lanches', 'Salgados'))";
    } elseif ($pdv === 'pool_bar') {
        $sql .= " AND (pdv = 'pool_bar' OR station = 'pool_bar' OR category IN ('Pool Bar', 'Piscina', 'Drinks Piscina'))";
    } elseif ($pdv) {
        $sql .= " AND pdv = ?";
        $params[] = $pdv;
    }
    
    // Specific exclusions for Restaurant
    if ($pdv === 'restaurante') {
        $sql .= " AND category NOT LIKE 'spa%' AND category != 'SPA' AND category != 'Promotion' AND category != 'Testes' AND category != 'testes'";
    }
    
    $sql .= " ORDER BY category, name";
    
    $stmt = $conn->prepare($sql);
    $stmt->execute($params);
    $items = $stmt->fetchAll(PDO::FETCH_ASSOC);
    jsonResponse(['success' => true, 'data' => $items]);

} elseif ($action === 'get_spa_menu') {
            $resId = validateToken($conn);
            
            // Get filial_id from reservation
            $stmtRes = $conn->prepare("SELECT filial_id FROM reservations WHERE id = ?");
            $stmtRes->execute([$resId]);
            $filialId = $stmtRes->fetchColumn();
            
            if (!$filialId) {
                jsonResponse(['success' => false, 'message' => 'Reserva não encontrada'], 404);
            }

            $type = $_GET['type'] ?? '';
            
            $sql = "SELECT id, name, description, price, duration_minutes, COALESCE(resource_type, 'cama_massagem') as resource_type FROM spa_services WHERE active = 1 AND filial_id = ?";
            
            if ($type === 'nautica') {
                $sql .= " AND resource_type = 'nautica'";
            } elseif ($type === 'equipments') {
                $sql .= " AND resource_type = 'equipment'";
            } elseif ($type === 'beauty_salon') {
                $sql .= " AND resource_type IN ('cabeleireiro', 'manicure', 'pedicure')";
            } else {
                $sql .= " AND resource_type NOT IN ('nautica', 'equipment', 'cabeleireiro', 'manicure', 'pedicure')";
            }
            
            $sql .= " ORDER BY name";
            $stmt = $conn->prepare($sql);
            $stmt->execute([$filialId]);
            $items = $stmt->fetchAll(PDO::FETCH_ASSOC);
            jsonResponse(['success' => true, 'data' => $items]);

} elseif ($action === 'get_spa_availability') {
    try {
        $resId = validateToken($conn);
        $serviceId = intval($_GET['service_id'] ?? 0);
        $date = $_GET['date'] ?? date('Y-m-d');

        // Validate Date
        $d = DateTime::createFromFormat('Y-m-d', $date);
        if (!$d || $d->format('Y-m-d') !== $date) {
            jsonResponse(['success' => false, 'message' => 'Data inválida'], 400);
        }

        if (!$serviceId) {
            jsonResponse(['success' => false, 'message' => 'Serviço é obrigatório'], 400);
        }

        $service = getSpaServiceDetails($conn, $serviceId);
        if (!$service) {
            jsonResponse(['success' => false, 'message' => 'Serviço não encontrado'], 404);
        }

        $stmtRes = $conn->prepare("SELECT filial_id FROM reservations WHERE id = ?");
        $stmtRes->execute([$resId]);
        $filialId = $stmtRes->fetchColumn();
        if (!$filialId) {
            jsonResponse(['success' => false, 'message' => 'Reserva sem filial válida'], 400);
        }

        $slotIntervalMinutes = 30;
        $startHour = 8;
        $endHour = 22;

        $slots = [];
        $slotStart = new DateTimeImmutable("{$date} {$startHour}:00:00");
        $closingTime = new DateTimeImmutable("{$date} {$endHour}:00:00");
        
        // Fix: ensure duration is integer and valid
        $duration = max(15, (int)($service['duration_minutes'] ?? 30));
        $durationInterval = new DateInterval("PT{$duration}M");

        $resources = getSpaResourcesByType($conn, $filialId, $service['resource_type']);
        if (empty($resources)) {
            // No resources = no availability
            jsonResponse(['success' => true, 'data' => []]);
        }

        $bookingsByResource = fetchSpaBookingsForDate($conn, $filialId, $date, $service['resource_type']);

        while (true) {
            $slotEnd = $slotStart->add($durationInterval);
            if ($slotEnd > $closingTime) break;

            $available = false;
            foreach ($resources as $resource) {
                $existing = $bookingsByResource[$resource['id']] ?? [];
                $capacity = max(1, (int)($resource['capacity'] ?? 1));
                $overlaps = 0;
                foreach ($existing as $booking) {
                    try {
                        $start = new DateTimeImmutable($booking['start_time']);
                        $end = new DateTimeImmutable($booking['end_time']);
                        if (isOverlap($start->getTimestamp(), $end->getTimestamp(), $slotStart->getTimestamp(), $slotEnd->getTimestamp())) {
                            $overlaps++;
                        }
                    } catch (Exception $e) {
                        // Ignore invalid booking dates in DB
                        continue;
                    }
                    if ($overlaps >= $capacity) {
                        break;
                    }
                }
                if ($overlaps < $capacity) {
                    $available = true;
                    break;
                }
            }

            if ($available) {
                $slots[] = $slotStart->format('H:i');
            }

            $slotStart = $slotStart->add(new DateInterval("PT{$slotIntervalMinutes}M"));
        }

        jsonResponse(['success' => true, 'data' => $slots]);
    } catch (Exception $e) {
        error_log("[SPA_AVAILABILITY_ERROR] {$e->getMessage()}");
        jsonResponse(['success' => false, 'message' => 'Erro ao verificar disponibilidade.'], 500);
    }

} elseif ($action === 'book_spa') {
    $resId = validateToken($conn);
    $input = json_decode(file_get_contents('php://input'), true);
    $serviceId = intval($input['service_id'] ?? 0);
    $date = $input['date'] ?? '';
    $time = $input['time'] ?? '';

    if (!$serviceId || !$date || !$time) {
        jsonResponse(['success' => false, 'message' => 'Serviço, data e horário são obrigatórios'], 400);
    }

    $service = getSpaServiceDetails($conn, $serviceId);
    if (!$service) {
        jsonResponse(['success' => false, 'message' => 'Serviço não encontrado'], 404);
    }

    // Check if it is a Salon service
    $isSalon = in_array($service['resource_type'], ['cabeleireiro', 'manicure', 'pedicure']);
    $requestType = $isSalon ? 'beauty_salon' : 'spa';
    $titlePrefix = $isSalon ? 'Salão de Beleza' : 'SPA';
    $financialPrefix = $isSalon ? 'Salão' : 'SPA';

    $reservationStmt = $conn->prepare("SELECT guest_id, filial_id, room_id FROM reservations WHERE id = ?");
    $reservationStmt->execute([$resId]);
    $reservation = $reservationStmt->fetch(PDO::FETCH_ASSOC);
    if (!$reservation) {
        jsonResponse(['success' => false, 'message' => 'Reserva inválida'], 404);
    }

    $startDateTime = DateTimeImmutable::createFromFormat('Y-m-d H:i', "{$date} {$time}");
    if (!$startDateTime) {
        jsonResponse(['success' => false, 'message' => 'Horário inválido'], 400);
    }

    $durationMinutes = max(15, (int)$service['duration_minutes']);
    $slotEnd = $startDateTime->add(new DateInterval('PT' . $durationMinutes . 'M'));

    $resource = allocateSpaResource($conn, $reservation['filial_id'], $service['resource_type'], $startDateTime, $slotEnd);
    if (!$resource) {
        jsonResponse(['success' => false, 'message' => 'Nenhuma vaga disponível para este horário'], 409);
    }

    $traceId = bin2hex(random_bytes(8));
    $metadata = [
        'service_id' => $service['id'],
        'service_name' => $service['name'],
        'price' => $service['price'],
        'duration_minutes' => $durationMinutes,
        'date' => $date,
        'time' => $time,
        'resource_id' => $resource['id'],
        'resource_name' => $resource['name'] ?? null
    ];

    $conn->beginTransaction();
    try {
        ensureGuestRequestTraceColumn($conn);

        $stmtReq = $conn->prepare("
            INSERT INTO guest_requests (reservation_id, guest_id, filial_id, type, title, description, metadata_json, status, trace_id, created_at, updated_at)
            VALUES (?, ?, ?, ?, ?, ?, ?, 'pending', ?, NOW(), NOW())
        ");
        $title = "Agendamento {$titlePrefix}: {$service['name']}";
        $description = "Agendamento para {$date} às {$time}";
        $stmtReq->execute([
            $resId,
            $reservation['guest_id'],
            $reservation['filial_id'],
            $requestType,
            $title,
            $description,
            json_encode($metadata, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
            $traceId
        ]);
        $requestId = $conn->lastInsertId();

        $stmtBooking = $conn->prepare("
            INSERT INTO spa_bookings (filial_id, reservation_id, guest_id, service_id, resource_id, start_time, end_time, status, price, created_at)
            VALUES (?, ?, ?, ?, ?, ?, ?, 'confirmed', ?, NOW())
        ");
        $stmtBooking->execute([
            $reservation['filial_id'],
            $resId,
            $reservation['guest_id'],
            $service['id'],
            $resource['id'],
            $startDateTime->format('Y-m-d H:i:s'),
            $slotEnd->format('Y-m-d H:i:s'),
            $service['price']
        ]);
        $bookingId = $conn->lastInsertId();

        // Financial Sync: Add to stay_items
        $stayId = fetchActiveStayId($conn, $resId);
        $stayItemId = null;
        if ($stayId) {
            $stmtStayItem = $conn->prepare("
                INSERT INTO stay_items (stay_id, reservation_id, type, description, amount, quantity, total, created_at)
                VALUES (?, ?, 'spa_booking', ?, ?, 1, ?, NOW())
            ");
            $desc = "{$financialPrefix}: " . ($service['name'] ?? 'Serviço');
            $price = (float)($service['price'] ?? 0);
            $stmtStayItem->execute([$stayId, $resId, $desc, $price, $price]);
            $stayItemId = $conn->lastInsertId();
        }

        $conn->commit();

        error_log(sprintf('[SPA_BOOKING] trace=%s reservation=%s request=%s booking=%s resource=%s stay_item=%s', 
            $traceId, $resId, $requestId, $bookingId, $resource['id'], $stayItemId ?? 'null'));

        jsonResponse([
            'success' => true,
            'trace_id' => $traceId,
            'request_id' => $requestId,
            'booking_id' => $bookingId,
            'reservation_id' => $resId,
            'stay_id' => $stayId,
            'stay_item_id' => $stayItemId,
            'resource_id' => $resource['id']
        ]);
    } catch (Exception $e) {
        $conn->rollBack();
        error_log("[SPA_BOOKING_ERROR] {$e->getMessage()} | trace={$traceId}");
        jsonResponse(['success' => false, 'message' => 'Erro ao agendar: ' . $e->getMessage()], 500);
    }

} elseif ($action === 'get_laundry_menu') {
    $resId = validateToken($conn);
    $stmt = $conn->prepare("SELECT id, name, category, price FROM guest_laundry_items WHERE active = 1 ORDER BY category, name");
    $stmt->execute();
    $items = $stmt->fetchAll(PDO::FETCH_ASSOC);
    jsonResponse(['success' => true, 'data' => $items]);

} elseif ($action === 'account') {
    $resId = validateToken($conn);

    // Debug log for Res 163
    $headers = getallheaders();
    $authHeader = $headers['Authorization'] ?? '';
    if (preg_match('/Bearer\s(\S+)/', $authHeader, $matches)) {
         $token = $matches[1];
         $stmt = $conn->prepare("SELECT reservation_id FROM reservation_tokens WHERE token = ?");
         $stmt->execute([$token]);
         $rId = $stmt->fetchColumn();
         if ($rId == 163) {
             $stmt = $conn->prepare("SELECT description, total FROM stay_items WHERE reservation_id = ?");
             $stmt->execute([$rId]);
             $debugItems = $stmt->fetchAll(PDO::FETCH_ASSOC);
             $debugTotal = 0;
             foreach($debugItems as $di) $debugTotal += $di['total'];
             error_log("[DEBUG RES 163] Account Total: $debugTotal Items Count: " . count($debugItems));
         }
    }
    
    // Get Confirmed Items (Stay Items)
    $stmt = $conn->prepare("SELECT description, amount, quantity, total, created_at, 'confirmed' as status FROM stay_items WHERE reservation_id = ? ORDER BY created_at DESC");
    $stmt->execute([$resId]);
    $items = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // NOTE: We no longer fetch 'pending' restaurant orders here because:
    // 1. New orders are now instantly synced to stay_items upon creation (Instant Financial Sync).
    // 2. Fetching them here would cause double-counting for new orders.
    // 3. Old pending orders that are not in stay_items are effectively "ghost" orders not in PMS, so we shouldn't show them to avoid confusion (App vs PMS discrepancy).
    
    // Summary
    $stmtTotal = $conn->prepare("SELECT total_price FROM reservations WHERE id = ?");
    $stmtTotal->execute([$resId]);
    $roomTotal = $stmtTotal->fetchColumn() ?: 0;
    
    $stmtPaid = $conn->prepare("SELECT SUM(amount) FROM reservation_payments WHERE reservation_id = ?");
    $stmtPaid->execute([$resId]);
    $paid = $stmtPaid->fetchColumn() ?: 0;
    
    $consumptionTotal = 0;
    foreach ($items as $i) $consumptionTotal += $i['total'];
    
    $grandTotal = $roomTotal + $consumptionTotal;
    
    jsonResponse([
        'success' => true,
        'items' => $items,
        'summary' => [
            'total' => $grandTotal,
            'room_total' => $roomTotal,
            'consumptions_total' => $consumptionTotal,
            'paid' => $paid,
            'balance' => $grandTotal - $paid
        ]
    ]);
}

// Fallback
jsonResponse(['success' => false, 'message' => 'Action not found'], 404);
