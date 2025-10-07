<?php
// root/calender.php
include __DIR__ . '/connection.php';
header('Content-Type: application/json');

$action = $_GET['action'] ?? $_POST['action'] ?? 'fetch';

if ($action === 'fetch') {
    $events = [];
    $sql = "SELECT * FROM events ORDER BY start_date, start_time";
    $res = $conn->query($sql);
    if ($res) {
        while ($row = $res->fetch_assoc()) {
            $start = new DateTime($row['start_date']);
            $end = new DateTime($row['end_date']);
            while ($start <= $end) {
                $events[] = [
                    'id' => (int)$row['id'],
                    'title' => "{$row['event_name']} - {$row['organiser_name']}",
                    'date' => $start->format('Y-m-d'),
                    'start' => $row['start_date'],
                    'end' => $row['end_date'],
                    'start_time' => $row['start_time'],
                    'end_time' => $row['end_time'],
                    'location' => $row['location'],
                    'category' => $row['category'],
                    'event_type' => $row['event_type'],
                    'description' => $row['description'],
                    'registration_link' => $row['registration_link'],
                    'contact_info' => $row['contact_info']
                ];
                $start->modify('+1 day');
            }
        }
    }
    echo json_encode($events);
    exit;
}

// The following actions (add/edit/delete) are intended for admin. They expect POST.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['error' => 'POST required for this action']);
    exit;
}

if ($action === 'add' || $action === 'edit') {
    // required fields (basic)
    $eventName = trim($_POST['event_name'] ?? '');
    $organiser = trim($_POST['organiser_name'] ?? '');
    $category = trim($_POST['category'] ?? '');
    $eventType = trim($_POST['event_type'] ?? '');
    $location = trim($_POST['location'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $registrationLink = trim($_POST['registration_link'] ?? '');
    $contactInfo = trim($_POST['contact_info'] ?? '');
    $startDate = $_POST['start_date'] ?? '';
    $endDate = $_POST['end_date'] ?? '';
    $startTime = $_POST['start_time'] ?? '';
    $endTime = $_POST['end_time'] ?? '';

    if (!$eventName || !$organiser || !$startDate || !$endDate) {
        echo json_encode(['error' => 'Missing required fields']);
        exit;
    }

    if ($action === 'add') {
        $stmt = $conn->prepare("INSERT INTO events (event_name, organiser_name, category, event_type, location, description, registration_link, contact_info, start_date, end_date, start_time, end_time) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssssssssss", $eventName, $organiser, $category, $eventType, $location, $description, $registrationLink, $contactInfo, $startDate, $endDate, $startTime, $endTime);
    } else {
        $id = intval($_POST['event_id'] ?? 0);
        if (!$id) { echo json_encode(['error' => 'Missing event id']); exit; }
        $stmt = $conn->prepare("UPDATE events SET event_name=?, organiser_name=?, category=?, event_type=?, location=?, description=?, registration_link=?, contact_info=?, start_date=?, end_date=?, start_time=?, end_time=? WHERE id=?");
        $stmt->bind_param("ssssssssssssi", $eventName, $organiser, $category, $eventType, $location, $description, $registrationLink, $contactInfo, $startDate, $endDate, $startTime, $endTime, $id);
    }

    if (!$stmt->execute()) {
        echo json_encode(['error' => $stmt->error]);
        exit;
    }
    echo json_encode(['success' => true]);
    exit;
}

if ($action === 'delete') {
    $id = intval($_POST['event_id'] ?? 0);
    if (!$id) { echo json_encode(['error' => 'Missing event id']); exit; }
    $stmt = $conn->prepare("DELETE FROM events WHERE id=?");
    $stmt->bind_param("i", $id);
    if (!$stmt->execute()) {
        echo json_encode(['error' => $stmt->error]);
        exit;
    }
    echo json_encode(['deleted' => true]);
    exit;
}

// fallback
echo json_encode(['error' => 'Unknown action']);
exit;
