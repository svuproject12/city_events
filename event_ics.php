<?php
require_once __DIR__ . '/db.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
    http_response_code(400);
    exit('Invalid');
}

$stmt = $conn->prepare('SELECT title, description, location, event_date FROM events WHERE id = ? LIMIT 1');
$stmt->bind_param('i', $id);
$stmt->execute();
$ev = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$ev) {
    http_response_code(404);
    exit('Not found');
}

$uid = uniqid('cityevents-');

// Create DateTime object for event start
$dt = new DateTime($ev['event_date']);
$dtEnd = (clone $dt)->modify('+2 hours');

// Helper function to format DateTime as iCalendar UTC string
$fmt = function(DateTime $d) {
    return $d->format('Ymd\THis\Z');
};

// Set headers to force download as .ics calendar file
header('Content-Type: text/calendar; charset=utf-8');
header('Content-Disposition: attachment; filename="event-'.$id.'.ics"');

// Output iCalendar (.ics) content
echo "BEGIN:VCALENDAR\r\n";
echo "VERSION:2.0\r\n";
echo "PRODID:-//City Events Guide//EN\r\n";
echo "BEGIN:VEVENT\r\n";
echo "UID:$uid\r\n";
echo "DTSTAMP:".gmdate('Ymd\THis\Z')."\r\n";
echo "DTSTART:".$fmt(new DateTime($ev['event_date']))."\r\n";
echo "DTEND:".$fmt($dtEnd)."\r\n";
// Remove newlines from summary, description, and location for iCalendar compatibility
echo "SUMMARY:".str_replace(["\n","\r"],' ', $ev['title'])."\r\n";
echo "DESCRIPTION:".str_replace(["\n","\r"],' ', $ev['description'])."\r\n";
echo "LOCATION:".str_replace(["\n","\r"],' ', $ev['location'])."\r\n";
echo "END:VEVENT\r\n";
echo "END:VCALENDAR\r\n";
