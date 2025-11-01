<?php
include("nav.html");
include("database.php");

$specialities = mysqli_query($conn, "SELECT * FROM specialities");
$clinics = mysqli_query($conn, "SELECT * FROM clinics");
$consultants = mysqli_query($conn, "SELECT * FROM consultants");

$selectedSpeciality = $_GET['speciality_id'] ?? '';
$selectedClinic = $_GET['clinic_id'] ?? '';
$selectedConsultant = $_GET['consultant_id'] ?? '';
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Book an Appointment | ENT Care Hub</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.css' rel='stylesheet' />
  <style>
    .text-deepblue { color: #0b1d42; }
    #calendar {
      background-color: white;
      padding: 20px;
      border-radius: 10px;
      box-shadow: 0 0 10px rgba(0,0,0,0.05);
    }
    .fc .fc-daygrid-day-number { color:rgb(24, 49, 99) !important; }
    .fc .fc-col-header-cell-cushion {
      color: rgb(24, 49, 99) !important;
      font-weight: bold;
    }
  </style>
</head>
<body class="bg-light">
<div class="container py-5">
  <h1 class="mb-4 text-center text-deepblue">Book an Appointment</h1>

  <form method="GET" class="row g-3 mb-4">
    <div class="col-md-4">
      <label class="form-label">Speciality</label>
      <select name="speciality_id" class="form-select" required>
        <option value="" disabled selected>Select Speciality</option>
        <?php while ($s = mysqli_fetch_assoc($specialities)): ?>
          <option value="<?= $s['id'] ?>" <?= $s['id'] == $selectedSpeciality ? 'selected' : '' ?>>
            <?= $s['speciality'] ?>
          </option>
        <?php endwhile; ?>
      </select>
    </div>
    <div class="col-md-4">
      <label class="form-label">Clinic</label>
      <select name="clinic_id" class="form-select" required>
        <option value="" disabled selected>Select Clinic</option>
        <?php while ($c = mysqli_fetch_assoc($clinics)): ?>
          <option value="<?= $c['id'] ?>" <?= $c['id'] == $selectedClinic ? 'selected' : '' ?>>
            <?= $c['name'] ?>
          </option>
        <?php endwhile; ?>
      </select>
    </div>
    <div class="col-md-4">
      <label class="form-label">Consultant</label>
      <select name="consultant_id" class="form-select" required>
        <option value="" disabled selected>Select Consultant</option>
        <?php while ($c = mysqli_fetch_assoc($consultants)): ?>
          <option value="<?= $c['id'] ?>" <?= $c['id'] == $selectedConsultant ? 'selected' : '' ?>>
            <?= $c['name'] ?>
          </option>
        <?php endwhile; ?>
      </select>
    </div>
    <div class="col-12">
      <button type="submit" class="btn btn-outline-secondary btn-sm px-4">Check Availability</button>
    </div>
    <p class="mb-2">Select an appointment date</p>
  </form>

  <?php if ($selectedConsultant && $selectedSpeciality && $selectedClinic): ?>
    <div id='calendar'></div>
    <form id="bookingForm" class="mt-5">
      <h4 class="text-deepblue">Patient Details</h4>
      <div class="row g-3">
        <div class="col-md-6">
          <label class="form-label">First Name</label>
          <input type="text" name="first_name" class="form-control" required>
        </div>
        <div class="col-md-6">
          <label class="form-label">Last Name</label>
          <input type="text" name="last_name" class="form-control" required>
        </div>
        <div class="col-md-6">
          <label class="form-label">Email</label>
          <input type="email" name="email" class="form-control" required>
        </div>
        <div class="col-md-6">
          <label class="form-label">Phone</label>
          <input type="text" name="phone" class="form-control" required>
        </div>
        <div class="col-md-12">
          <label class="form-label">Appointment Details</label>
          <textarea id="appointment_date" name="appointment_details" class="form-control" rows="6" readonly required></textarea>
        </div>
        <div class="col-12">
          <button type="submit" class="btn btn-primary" style="background-color: #0b1d42;">Confirm Booking</button>
        </div>
      </div>
    </form>
  <?php else: ?>
    <div class="alert alert-info">Please select a consultant, clinic, and speciality to view availability and book.</div>
  <?php endif; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.js'></script>
<script>
  document.addEventListener('DOMContentLoaded', function () {
    <?php if ($selectedConsultant && $selectedSpeciality && $selectedClinic): ?>
      var calendarEl = document.getElementById('calendar');
      var calendar = new FullCalendar.Calendar(calendarEl, {
        initialView: 'dayGridMonth',
        height: 'auto',
        selectable: true,
        events: [
          <?php
            $query = "SELECT booking_date FROM bookings WHERE consultant_id = $selectedConsultant AND booking_date >= CURDATE() ORDER BY booking_date ASC";
            $result = mysqli_query($conn, $query);
            while ($row = mysqli_fetch_assoc($result)) {
              echo "{ title: 'Booked', start: '" . $row['booking_date'] . "' },";
            }
          ?>
        ],
        dateClick: function(info) {
          const selectedDate = info.dateStr;
          const bookedDates = calendar.getEvents().map(e => e.startStr);
          if (bookedDates.includes(selectedDate)) {
            alert('This date is already booked. Please select an available appointment.');
            return;
          }
          const details = `Date: ${selectedDate}

Speciality: <?= addslashes(mysqli_fetch_assoc(mysqli_query($conn, "SELECT speciality FROM specialities WHERE id = $selectedSpeciality"))['speciality']) ?>

Clinic: <?= addslashes(mysqli_fetch_assoc(mysqli_query($conn, "SELECT name FROM clinics WHERE id = $selectedClinic"))['name']) ?>

Consultant: <?= addslashes(mysqli_fetch_assoc(mysqli_query($conn, "SELECT name FROM consultants WHERE id = $selectedConsultant"))['name']) ?>`;
          document.getElementById('appointment_date').value = details;
        }
      });
      calendar.render();
    <?php endif; ?>
  });
</script>
</body>
</html>
