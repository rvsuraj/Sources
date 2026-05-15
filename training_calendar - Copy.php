<?php
session_start();
include("includes/config.php"); // Connect to DB

// Fetch upcoming birthdays
$birthday_sql = "SELECT name, date_of_birth FROM employees 
                 WHERE MONTH(date_of_birth) = MONTH(CURDATE()) 
                 AND DAY(date_of_birth) >= DAY(CURDATE()) 
                 ORDER BY DAY(date_of_birth) LIMIT 5";
$birthday_result = $conn->query($birthday_sql);
$birthday_list = [];

if ($birthday_result && $birthday_result->num_rows > 0) {
    while ($row = $birthday_result->fetch_assoc()) {
        $birthday_list[] = $row;
    }
}

$news_updates = [];

$result = mysqli_query($conn, "SELECT * FROM news_updates WHERE status='active'");
if ($result && mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        $news_updates[] = $row;
    }
}

?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>The Insider - Training Calendar</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.css' rel='stylesheet' />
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
    .birthday-item, .news_updates-item {
      padding: 10px 0;
      border-bottom: 1px solid #eaeaea;
    }
    .birthday-item:last-child, .news_updates-item:last-child {
      border-bottom: none;
    }
    .slider-container img {
      border-radius: 12px;
    }
    .footer {
      background: linear-gradient(45deg, #007bff, #00c6ff);
      color: white;
      padding: 20px 0;
      border-radius: 12px;
      font-size: 14px;
      margin-top: 40px;
    }
    .news-scroll {
      overflow: hidden;
      height: 300px;
      position: relative;
    }
    .news-scroll .inner {
      display: flex;
      flex-direction: column;
      animation: scroll-up 15s linear infinite;
    }
    @keyframes scroll-up {
      0% { transform: translateY(0); }
      100% { transform: translateY(-100%); }
    }
    .news-scroll.stopped .inner {
      animation: none;
    }
.fc {
  background: #ffffff;
  padding: 10px;
  border-radius: 12px;
  box-shadow: 0 4px 12px rgba(0,0,0,0.05);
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

.modal-body p span {
  color: #007bff;
  font-weight: 500;
}
    </style>
</head>
<body>

<div class="container">

  <!-- Header -->
  <div class="header mb-4">
    <h1>🩺 The Insider - Medical Trust Hospital</h1>
    <p class="mb-0">Internal portal for hospital updates and management</p>
  </div>

    <?php include("includes/menu.php"); ?>

    <div class="row">
        <!-- Left Sidebar -->
        <div class="col-md-3 sidebar">
            
            <?php include("includes/sidebar-left.php"); ?>
        </div>

        <!-- Main Content -->
        <div class="col-md-9 ">
            <h4 class="text-center mb-4 text-primary">📅 Training Calendar</h4>
            <div class="row mb-3">
                <div class="col-md-4 offset-md-4">
                    <select id="departmentFilter" class="form-select">
                       <option value="">📌 All Departments</option>

                        <?php
                        $deptSql = "SELECT DISTINCT department FROM training_events";
                        $deptResult = $conn->query($deptSql);
                        while($dept = $deptResult->fetch_assoc()) {
                            echo "<option value='" . htmlspecialchars($dept['department']) . "'>" . htmlspecialchars($dept['department']) . "</option>";
                        }
                        ?>
                    </select>
                </div>
            </div>
            <div id='calendar'></div>
        </div>








<!-- Modal -->
<!-- Stylish Event Details Modal -->
<div class="modal fade" id="eventModal" tabindex="-1" aria-labelledby="eventModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content shadow-lg border-0 rounded-4">
            <div class="modal-header bg-gradient bg-primary text-white rounded-top-4">
                <h5 class="modal-title fw-bold" id="eventModalLabel">
                    <i class="bi bi-calendar-event me-2"></i>Event Details
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4 bg-light">
                <div class="row g-3">
                    <div class="col-md-6">
                        <p class="mb-1"><strong><i class="bi bi-card-text me-2"></i>Title:</strong> <span id="modalTitle"></span></p>
                        <p class="mb-1"><strong><i class="bi bi-person-badge me-2"></i>Trainer:</strong> <span id="modalTrainer"></span></p>
                        <p class="mb-1"><strong><i class="bi bi-building me-2"></i>Department:</strong> <span id="modalDept"></span></p>
                        <p class="mb-1"><strong><i class="bi bi-geo-alt me-2"></i>Place:</strong> <span id="modalPlace"></span></p>
                    </div>
                    <div class="col-md-6">
                        <p class="mb-1"><strong><i class="bi bi-clock-history me-2"></i>Start:</strong> <span id="modalStart"></span></p>
                        <p class="mb-1"><strong><i class="bi bi-clock me-2"></i>End:</strong> <span id="modalEnd"></span></p>
                        <p class="mb-1"><strong><i class="bi bi-info-circle me-2"></i>Description:</strong> <span id="modalDesc"></span></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>



<!-- Scripts -->
<script src='https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js'></script>
<script src='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.js'></script>
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

<script>
document.addEventListener('DOMContentLoaded', function () {
    let calendarEl = document.getElementById('calendar');
    let eventsData = [
        <?php
        $eventSql = "SELECT * FROM training_events";
        $eventResult = $conn->query($eventSql);
        while($row = $eventResult->fetch_assoc()) {
            echo json_encode([
                'id' => $row['id'],
                'title' => $row['title'],
                'description' => $row['description'],
                'trainer' => $row['trainer'],
                'department' => $row['department'],
                'place' => $row['place'],
                'start' => $row['event_date'] . 'T' . $row['start_time'],
                'end' => $row['event_date'] . 'T' . $row['end_time']
            ]) . ",\n";
        }
        $conn->close();
        ?>
    ];

    let calendar = new FullCalendar.Calendar(calendarEl, {
        initialView: 'dayGridMonth',
        headerToolbar: {
            left: 'prev,next today',
            center: 'title',
            right: 'dayGridMonth,timeGridWeek,timeGridDay'
        },
        events: eventsData,
        eventClick: function(info) {
            let event = info.event.extendedProps;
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
        let filteredEvents = selectedDept ? eventsData.filter(e => e.department === selectedDept) : eventsData;
        calendar.removeAllEvents();
        calendar.addEventSource(filteredEvents);
    });
});
</script>

<!-- Footer -->
<div class="container">
  <div class="footer bg-dark text-white text-center py-3">
    &copy; <?php echo date('Y'); ?> Medical Trust Hospital | Powered by IT Department
  </div>
</div>


</body>
</html>
