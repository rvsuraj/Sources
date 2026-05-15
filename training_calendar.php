<?php
session_start();
include("includes/config.php");

// Fetch upcoming birthdays
$birthday_list = [];
$birthday_sql = "SELECT name, date_of_birth FROM employees 
                 WHERE MONTH(date_of_birth) = MONTH(CURDATE()) 
                 AND DAY(date_of_birth) >= DAY(CURDATE()) 
                 ORDER BY DAY(date_of_birth) LIMIT 5";
$birthday_result = $conn->query($birthday_sql);
if ($birthday_result && $birthday_result->num_rows > 0) {
    while ($row = $birthday_result->fetch_assoc()) {
        $birthday_list[] = $row;
    }
}

// Fetch news updates
$news_updates = [];
$result = $conn->query("SELECT * FROM news_updates WHERE status='active'");
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $news_updates[] = $row;
    }
}

// Fetch training events
$events = [];
$eventSql = "SELECT * FROM training_events";
$eventResult = $conn->query($eventSql);
if ($eventResult && $eventResult->num_rows > 0) {
    while ($row = $eventResult->fetch_assoc()) {
        $events[] = [
            'id' => $row['id'],
            'title' => $row['title'],
            'description' => $row['description'],
            'trainer' => $row['trainer'],
            'department' => $row['department'],
            'place' => $row['place'],
            'start' => $row['event_date'] . 'T' . $row['start_time'],
            'end' => $row['event_date'] . 'T' . $row['end_time']
        ];
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>The Insider - Training Calendar</title>
    <link rel="stylesheet" href="assets/bootstrap.min.css">
    <link rel="stylesheet" href="assets/fullcalendar.min.css">
    <link rel="stylesheet" href="css/style.css">
    <style>
        body {
            background: #f5f8fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .header {
            background: linear-gradient(45deg, #007bff, #00c6ff);
            color: white;
            padding: 30px;
            text-align: center;
            border-radius: 12px;
            margin-bottom: 30px;
        }
        .sidebar, .content-area {
            background: #ffffff;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            margin-bottom: 20px;
        }
        #calendar {
            background: #ffffff;
            padding: 10px;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
            min-height: 600px;
        }
        .fc-toolbar-title {
            font-size: 1.5rem;
            color: #007bff;
            font-weight: 600;
        }
        .fc-button {
            border-radius: 8px !important;
            background-color: #007bff !important;
            border: none;
        }
        .fc-button:hover {
            background-color: #0056b3 !important;
        }
        .fc-event {
            background-color: #00c6ff !important;
            border: none;
            border-radius: 8px;
            padding: 4px 6px;
            color: white;
            font-weight: 500;
            font-size: 0.85rem;
            transition: transform 0.2s ease;
        }
        .fc-event:hover {
            transform: scale(1.05);
            background-color: #007bff !important;
        }
        .fc-day-today {
            background-color: #e0f0ff !important;
            border-radius: 8px;
        }
        #departmentFilter {
            padding: 8px;
            border-radius: 8px;
            border: 1px solid #ced4da;
        }
    </style>
</head>
<body>

<div class="container">
    <?php include("includes/header.php"); ?>
    <?php include("includes/menu.php"); ?>
    <div class="row">
        <div class="col-md-3 sidebar">
            <?php include("includes/sidebar-left.php"); ?>
        </div>
        <div class="col-md-9">
            <h4 class="text-center mb-4 text-primary">📅 Training Calendar</h4>
            <div class="row mb-3">
                <div class="col-md-4 offset-md-4">
                    <select id="departmentFilter" class="form-select">
                        <option value="">📌 All Departments</option>
                        <?php
                        $deptSql = "SELECT DISTINCT department FROM training_events";
                        $deptResult = $conn->query($deptSql);
                        if ($deptResult && $deptResult->num_rows > 0) {
                            while ($dept = $deptResult->fetch_assoc()) {
                                echo "<option value='" . htmlspecialchars($dept['department']) . "'>" . htmlspecialchars($dept['department']) . "</option>";
                            }
                        }
                        ?>
                    </select>
                </div>
            </div>
            <div id='calendar'></div>
        </div>
    </div>
</div>

<!-- Event Modal -->
<div class="modal fade" id="eventModal" tabindex="-1" aria-labelledby="eventModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content shadow-lg border-0 rounded-4">
            <div class="modal-header bg-primary text-white rounded-top-4">
                <h5 class="modal-title fw-bold" id="eventModalLabel">Event Details</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4 bg-light">
                <div class="row g-3">
                    <div class="col-md-6">
                        <p><strong>Title:</strong> <span id="modalTitle"></span></p>
                        <p><strong>Trainer:</strong> <span id="modalTrainer"></span></p>
                        <p><strong>Department:</strong> <span id="modalDept"></span></p>
                        <p><strong>Place:</strong> <span id="modalPlace"></span></p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>Start:</strong> <span id="modalStart"></span></p>
                        <p><strong>End:</strong> <span id="modalEnd"></span></p>
                        <p><strong>Description:</strong> <span id="modalDesc"></span></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Scripts -->
<script src="assets/jquery-3.7.1.min.js"></script>
<script src="assets/bootstrap.bundle.min.js"></script>
<script src="assets/index.global.min.js"></script> <!-- FullCalendar -->

<script>
document.addEventListener('DOMContentLoaded', function () {
    const calendarEl = document.getElementById('calendar');
    const eventsData = <?php echo json_encode($events); ?>;

    if (!calendarEl) {
        console.error("Calendar element not found!");
        return;
    }

    const calendar = new FullCalendar.Calendar(calendarEl, {
        initialView: 'dayGridMonth',
        headerToolbar: {
            left: 'prev,next today',
            center: 'title',
            right: 'dayGridMonth,timeGridWeek,timeGridDay'
        },
        events: eventsData,
        eventClick: function(info) {
            const event = info.event.extendedProps;
            document.getElementById('modalTitle').textContent = info.event.title;
            document.getElementById('modalTrainer').textContent = event.trainer;
            document.getElementById('modalDept').textContent = event.department;
            document.getElementById('modalPlace').textContent = event.place;
            document.getElementById('modalDesc').textContent = event.description;
            document.getElementById('modalStart').textContent = info.event.start.toLocaleString();
            document.getElementById('modalEnd').textContent = info.event.end.toLocaleString();
            new bootstrap.Modal(document.getElementById('eventModal')).show();
        }
    });

    calendar.render();

    document.getElementById('departmentFilter').addEventListener('change', function () {
        let selectedDept = this.value;
        let filteredEvents = selectedDept 
            ? eventsData.filter(e => e.department === selectedDept) 
            : eventsData;
        calendar.removeAllEvents();
        calendar.addEventSource(filteredEvents);
    });
});
</script>

<?php include("includes/footer.php"); ?>
</body>
</html>
