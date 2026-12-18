<?php
/**
 * RESTful JSON API for Dynamic Portfolio
 * Supports GET, POST, PUT, DELETE, and PATCH methods
 */

header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, PATCH, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With, X-HTTP-Method-Override');
header('Content-Type: application/json; charset=utf-8');

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'OPTIONS') {
    http_response_code(200);
    exit;
}

require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/functions.php';

function sendResponse($status, $message, $data = null, $statusCode = 200) {
    http_response_code($statusCode);
    $response = ['status' => $status, 'message' => $message];
    if ($data !== null) {
        $response['data'] = $data;
    }
    echo json_encode($response, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

function sendSuccess($message, $data = null, $statusCode = 200) {
    sendResponse('success', $message, $data, $statusCode);
}

function sendError($message, $statusCode = 400, $data = null) {
    sendResponse('error', $message, $data, $statusCode);
}

/**
 * Shared CRUD handler for ordered portfolio tables
 */
function handleOrderedCrud($db, $table, $label, $method, $id, $requestData, $schema) {
    if ($method === 'GET') {
        if ($id) {
            $stmt = $db->prepare("SELECT * FROM {$table} WHERE id = ?");
            $stmt->execute([$id]);
            $item = $stmt->fetch();
            if (!$item) {
                sendError("{$label} not found", 404);
            }
            sendSuccess("{$label} fetched successfully", $item);
        } else {
            $onlyActive = isset($_GET['active']) && $_GET['active'] == '1';
            $sql = "SELECT * FROM {$table}" . ($onlyActive ? ' WHERE is_active = 1' : '') . ' ORDER BY sort_order ASC, id ASC';
            sendSuccess("{$label} list fetched", $db->query($sql)->fetchAll());
        }
    } elseif ($method === 'POST') {
        $values = [];
        foreach ($schema as $col => $cfg) {
            $val = $requestData[$col] ?? $cfg['default'];
            $val = $cfg['type'] === 'int' ? (int)$val : trim((string)$val);
            if (!empty($cfg['required']) && $val === '') {
                sendError("Field \"{$col}\" is required");
            }
            $values[$col] = $val;
        }
        $cols = array_keys($values);
        $placeholders = implode(', ', array_fill(0, count($cols), '?'));
        $stmt = $db->prepare("INSERT INTO {$table} (" . implode(', ', $cols) . ") VALUES ({$placeholders})");
        $stmt->execute(array_values($values));
        $newId = getLastInsertId($table);
        sendSuccess("{$label} created successfully", array_merge(['id' => $newId], $values), 201);
    } elseif ($method === 'PUT' || $method === 'PATCH') {
        if (!$id) {
            sendError("{$label} ID is required for update");
        }
        $stmt = $db->prepare("SELECT * FROM {$table} WHERE id = ?");
        $stmt->execute([$id]);
        $existing = $stmt->fetch();
        if (!$existing) {
            sendError("{$label} not found", 404);
        }

        $updates = [];
        $params = [];
        foreach ($schema as $col => $cfg) {
            if (array_key_exists($col, $requestData)) {
                $val = $cfg['type'] === 'int' ? (int)$requestData[$col] : trim((string)$requestData[$col]);
            } else {
                $val = $existing[$col];
            }
            $updates[] = "{$col} = ?";
            $params[] = $val;
        }
        $params[] = $id;
        $upd = $db->prepare("UPDATE {$table} SET " . implode(', ', $updates) . " WHERE id = ?");
        $upd->execute($params);
        sendSuccess("{$label} updated successfully", ['id' => $id]);
    } elseif ($method === 'DELETE') {
        if (!$id) {
            sendError("{$label} ID is required for deletion");
        }
        $del = $db->prepare("DELETE FROM {$table} WHERE id = ?");
        $del->execute([$id]);
        if ($del->rowCount() === 0) {
            sendError("{$label} not found", 404);
        }
        sendSuccess("{$label} deleted successfully", ['deleted_id' => $id]);
    } else {
        sendError('Method not allowed', 405);
    }
}

$method = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');
if ($method === 'POST') {
    if (isset($_SERVER['HTTP_X_HTTP_METHOD_OVERRIDE'])) {
        $method = strtoupper($_SERVER['HTTP_X_HTTP_METHOD_OVERRIDE']);
    } elseif (isset($_POST['_method'])) {
        $method = strtoupper($_POST['_method']);
    }
}

$rawBody = file_get_contents('php://input');
$jsonBody = json_decode($rawBody, true) ?: [];
$requestData = array_merge($_POST, $jsonBody);
if (in_array($method, ['PUT', 'DELETE', 'PATCH'], true) && empty($requestData) && !empty($rawBody)) {
    parse_str($rawBody, $parsed);
    if (is_array($parsed)) {
        $requestData = array_merge($requestData, $parsed);
    }
}

$resource = $_GET['resource'] ?? '';
$id = isset($_GET['id']) ? (int)$_GET['id'] : null;

if (empty($resource) && !empty($_SERVER['PATH_INFO'])) {
    $parts = explode('/', trim($_SERVER['PATH_INFO'], '/'));
    if (!empty($parts[0])) {
        $resource = $parts[0];
    }
    if (isset($parts[1]) && is_numeric($parts[1])) {
        $id = (int)$parts[1];
    }
}

$resource = strtolower(trim($resource));
$action = strtolower(trim($_GET['action'] ?? $requestData['action'] ?? ''));

if ($id === null && isset($requestData['id']) && is_numeric($requestData['id'])) {
    $id = (int)$requestData['id'];
}

try {
    $db = getDb();
} catch (Exception $e) {
    sendError('Database connection failed: ' . $e->getMessage(), 500);
}

switch ($resource) {
    case '':
    case 'all':
    case 'portfolio':
        if ($method !== 'GET') {
            sendError('Method not allowed on root endpoint', 405);
        }
        sendSuccess('Complete portfolio data loaded successfully', [
            'settings'     => getAllSettings(),
            'sections'     => $db->query("SELECT * FROM portfolio_sections WHERE is_active = 1 ORDER BY sort_order ASC")->fetchAll(),
            'skills'       => $db->query("SELECT * FROM skills WHERE is_active = 1 ORDER BY sort_order ASC")->fetchAll(),
            'education'    => $db->query("SELECT * FROM education WHERE is_active = 1 ORDER BY sort_order ASC")->fetchAll(),
            'experience'   => $db->query("SELECT * FROM experience WHERE is_active = 1 ORDER BY sort_order ASC")->fetchAll(),
            'projects'     => $db->query("SELECT * FROM projects WHERE is_active = 1 ORDER BY sort_order ASC")->fetchAll(),
            'social_links' => $db->query("SELECT * FROM social_links WHERE is_active = 1 ORDER BY sort_order ASC")->fetchAll(),
            '_endpoints_guide' => [
                'skills'     => 'api.php?resource=skills',
                'education'  => 'api.php?resource=education',
                'experience' => 'api.php?resource=experience',
                'projects'   => 'api.php?resource=projects',
                'social'     => 'api.php?resource=social',
                'sections'   => 'api.php?resource=sections',
                'settings'   => 'api.php?resource=settings',
                'messages'   => 'api.php?resource=messages',
            ],
        ]);
        break;

    case 'skills':
        handleOrderedCrud($db, 'skills', 'Skill category', $method, $id, $requestData, [
            'category'   => ['type' => 'str', 'default' => '', 'required' => true],
            'items'      => ['type' => 'str', 'default' => '', 'required' => true],
            'sort_order' => ['type' => 'int', 'default' => 0],
            'is_active'  => ['type' => 'int', 'default' => 1],
        ]);
        break;

    case 'education':
        handleOrderedCrud($db, 'education', 'Education entry', $method, $id, $requestData, [
            'period'      => ['type' => 'str', 'default' => '', 'required' => true],
            'title'       => ['type' => 'str', 'default' => '', 'required' => true],
            'description' => ['type' => 'str', 'default' => '', 'required' => true],
            'sort_order'  => ['type' => 'int', 'default' => 0],
            'is_active'   => ['type' => 'int', 'default' => 1],
        ]);
        break;

    case 'experience':
        handleOrderedCrud($db, 'experience', 'Experience entry', $method, $id, $requestData, [
            'period'      => ['type' => 'str', 'default' => '', 'required' => true],
            'title'       => ['type' => 'str', 'default' => '', 'required' => true],
            'description' => ['type' => 'str', 'default' => '', 'required' => true],
            'sort_order'  => ['type' => 'int', 'default' => 0],
            'is_active'   => ['type' => 'int', 'default' => 1],
        ]);
        break;

    case 'projects':
        handleOrderedCrud($db, 'projects', 'Project', $method, $id, $requestData, [
            'title'         => ['type' => 'str', 'default' => '', 'required' => true],
            'description'   => ['type' => 'str', 'default' => ''],
            'language'      => ['type' => 'str', 'default' => 'Other'],
            'tech_stack'    => ['type' => 'str', 'default' => ''],
            'updated_label' => ['type' => 'str', 'default' => ''],
            'code_url'      => ['type' => 'str', 'default' => ''],
            'live_url'      => ['type' => 'str', 'default' => ''],
            'image'         => ['type' => 'str', 'default' => ''],
            'sort_order'    => ['type' => 'int', 'default' => 0],
            'is_active'     => ['type' => 'int', 'default' => 1],
        ]);
        break;

    case 'social':
    case 'social_links':
        handleOrderedCrud($db, 'social_links', 'Social link', $method, $id, $requestData, [
            'platform'   => ['type' => 'str', 'default' => '', 'required' => true],
            'url'        => ['type' => 'str', 'default' => '', 'required' => true],
            'sort_order' => ['type' => 'int', 'default' => 0],
            'is_active'  => ['type' => 'int', 'default' => 1],
        ]);
        break;

    case 'sections':
        if ($method === 'GET') {
            sendSuccess('Portfolio sections list', $db->query("SELECT * FROM portfolio_sections ORDER BY sort_order ASC")->fetchAll());
        } elseif ($method === 'PUT' || $method === 'PATCH') {
            if ($action === 'reorder' && isset($requestData['sections']) && is_array($requestData['sections'])) {
                $upd = $db->prepare("UPDATE portfolio_sections SET sort_order = ? WHERE section_key = ?");
                foreach ($requestData['sections'] as $orderIndex => $key) {
                    $upd->execute([(int)$orderIndex + 1, $key]);
                }
                sendSuccess('Sections reordered successfully');
            } elseif ($id) {
                $stmt = $db->prepare("SELECT * FROM portfolio_sections WHERE id = ?");
                $stmt->execute([$id]);
                $sec = $stmt->fetch();
                if (!$sec) {
                    sendError('Section not found', 404);
                }

                $title     = isset($requestData['title']) ? trim($requestData['title']) : $sec['title'];
                $navLabel  = isset($requestData['nav_label']) ? trim($requestData['nav_label']) : $sec['nav_label'];
                $sortOrder = isset($requestData['sort_order']) ? (int)$requestData['sort_order'] : $sec['sort_order'];
                $isActive  = isset($requestData['is_active']) ? (int)$requestData['is_active'] : $sec['is_active'];

                $upd = $db->prepare("UPDATE portfolio_sections SET title = ?, nav_label = ?, sort_order = ?, is_active = ? WHERE id = ?");
                $upd->execute([$title, $navLabel, $sortOrder, $isActive, $id]);

                sendSuccess('Section updated', ['id' => $id, 'title' => $title, 'is_active' => $isActive]);
            } else {
                sendError('Section ID or reorder payload required');
            }
        } else {
            sendError('Method not allowed', 405);
        }
        break;

    case 'settings':
        if ($method === 'GET') {
            $key = $_GET['key'] ?? null;
            if ($key) {
                $val = getSetting($key, null);
                if ($val === null) {
                    sendError('Setting key not found', 404);
                }
                sendSuccess("Setting '{$key}' fetched", ['key' => $key, 'value' => $val]);
            } else {
                sendSuccess('All settings fetched', getAllSettings());
            }
        } elseif (in_array($method, ['POST', 'PUT', 'PATCH'], true)) {
            if (isset($requestData['key']) && isset($requestData['value'])) {
                upsertSetting($requestData['key'], $requestData['value']);
                sendSuccess('Setting updated', ['key' => $requestData['key'], 'value' => $requestData['value']]);
            } else {
                $updatedKeys = [];
                foreach ($requestData as $k => $v) {
                    if (!in_array($k, ['_method', 'action', 'resource'], true)) {
                        $vStr = is_array($v) ? json_encode($v) : (string)$v;
                        upsertSetting($k, $vStr);
                        $updatedKeys[] = $k;
                    }
                }
                sendSuccess('Settings updated successfully', ['updated_keys' => $updatedKeys]);
            }
        } else {
            sendError('Method not allowed', 405);
        }
        break;

    case 'messages':
        if ($method === 'GET') {
            if ($id) {
                $stmt = $db->prepare("SELECT * FROM contact_messages WHERE id = ?");
                $stmt->execute([$id]);
                $msg = $stmt->fetch();
                if (!$msg) {
                    sendError('Message not found', 404);
                }
                sendSuccess('Message fetched', $msg);
            } else {
                sendSuccess('Messages fetched', $db->query("SELECT * FROM contact_messages ORDER BY created_at DESC")->fetchAll());
            }
        } elseif ($method === 'POST') {
            $name    = trim($requestData['name'] ?? '');
            $email   = trim($requestData['email'] ?? '');
            $message = trim($requestData['message'] ?? '');

            if ($name === '' || $email === '' || $message === '') {
                sendError('Fields "name", "email", and "message" are required');
            }
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                sendError('Invalid email format');
            }

            $stmt = $db->prepare("INSERT INTO contact_messages (name, email, message, created_at) VALUES (?, ?, ?, NOW())");
            $stmt->execute([$name, $email, $message]);
            $newId = getLastInsertId('contact_messages');
            sendSuccess('Your message has been sent successfully', ['id' => $newId], 201);
        } elseif ($method === 'PATCH' || $method === 'PUT') {
            if (!$id) {
                sendError('Message ID is required');
            }
            $isRead = isset($requestData['is_read']) ? (int)$requestData['is_read'] : 1;
            $upd = $db->prepare("UPDATE contact_messages SET is_read = ? WHERE id = ?");
            $upd->execute([$isRead, $id]);
            sendSuccess('Message read status updated', ['id' => $id, 'is_read' => $isRead]);
        } elseif ($method === 'DELETE') {
            if (!$id) {
                sendError('Message ID is required for deletion');
            }
            $del = $db->prepare("DELETE FROM contact_messages WHERE id = ?");
            $del->execute([$id]);
            if ($del->rowCount() === 0) {
                sendError('Message not found', 404);
            }
            sendSuccess('Message deleted successfully', ['deleted_id' => $id]);
        } else {
            sendError('Method not allowed', 405);
        }
        break;

    default:
        sendError("Unknown resource '{$resource}'. Available: all, skills, education, experience, projects, social, sections, settings, messages", 404);
        break;
}
