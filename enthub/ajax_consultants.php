<?php
include("database.php");

$where = "1";
$order = "id ASC";

if (!empty($_GET['speciality'])) {
  $speciality = intval($_GET['speciality']);
  $where .= " AND speciality_id = $speciality";
}
if (!empty($_GET['clinic'])) {
  $clinic = intval($_GET['clinic']);
  $where .= " AND clinic_id = $clinic";
}
if (!empty($_GET['min_fee']) && is_numeric($_GET['min_fee'])) {
  $min = floatval($_GET['min_fee']);
  $where .= " AND consultation_fee >= $min";
}
if (!empty($_GET['max_fee']) && is_numeric($_GET['max_fee'])) {
  $max = floatval($_GET['max_fee']);
  $where .= " AND consultation_fee <= $max";
}
if (!empty($_GET['search'])) {
  $search = mysqli_real_escape_string($conn, $_GET['search']);
  $where .= " AND name LIKE '%$search%'";
}
if (!empty($_GET['sort'])) {
  switch ($_GET['sort']) {
    case 'speciality': $order = "speciality_id ASC"; break;
    case 'clinic': $order = "clinic_id ASC"; break;
    case 'rating':
      $order = "(SELECT AVG(score) FROM reviews WHERE consultant_id = consultants.id) DESC";
      break;
    case 'price_low': $order = "consultation_fee ASC"; break;
    case 'price_high': $order = "consultation_fee DESC"; break;
    case 'best_value':
      $order = "(
        SELECT IFNULL(AVG(score)/consultation_fee, 0)
        FROM reviews WHERE consultant_id = consultants.id
      ) DESC";
      break;
  }
}

$query = "SELECT * FROM consultants WHERE $where ORDER BY $order";
$result = mysqli_query($conn, $query);

if (!$result || mysqli_num_rows($result) === 0): ?>
  <div class="alert alert-danger w-100 text-center">
    <strong>No consultants found.</strong><br>
    Please try changing your filters, check your spelling, or expand your search criteria.
  </div>
<?php else: ?>

<div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
<?php while ($consultant = mysqli_fetch_assoc($result)): ?>
  <div class="col">
    <div class="card shadow-sm h-100">
      <div class="card-body">
        <h5 class="card-title text-deepblue fw-bold"> <?= htmlspecialchars($consultant['name']) ?> </h5>
        <p class="mb-1"><strong>Speciality:</strong> <?php
          $spec = mysqli_fetch_assoc(mysqli_query($conn, "SELECT speciality FROM specialities WHERE id = " . $consultant['speciality_id']));
          echo htmlspecialchars($spec['speciality']);
        ?></p>
        <p class="mb-1"><strong>Clinic:</strong> <?php
          $cl = mysqli_fetch_assoc(mysqli_query($conn, "SELECT name FROM clinics WHERE id = " . $consultant['clinic_id']));
          echo htmlspecialchars($cl['name']);
        ?></p>
        <p class="mb-1"><strong>Fee:</strong> £<?= number_format($consultant['consultation_fee'], 2) ?></p>

        <p class="mb-1"><strong>Rating:</strong> <?php
          $cid = $consultant['id'];
          $r = mysqli_query($conn, "SELECT AVG(score) as avg FROM reviews WHERE consultant_id = $cid");
          $avg = round(mysqli_fetch_assoc($r)['avg'], 1);
          for ($i = 1; $i <= 5; $i++) {
            echo $i <= round($avg) ? "<span class='star'>&#9733;</span>" : "<span class='star text-secondary'>&#9733;</span>";
          }
          echo " ($avg/5)";
        ?></p>

        <div class="next-appointment">
          <?php
          $apt = mysqli_query($conn, "SELECT booking_date FROM bookings WHERE consultant_id = $cid AND booking_date >= CURDATE() ORDER BY booking_date ASC LIMIT 1");
          if ($apt && mysqli_num_rows($apt) > 0) {
            $next = mysqli_fetch_assoc($apt)['booking_date'];
            echo "<i class='bi bi-clock'></i> Next appointment on <strong>" . date("D, M j", strtotime($next)) . "</strong><br>";
          } else {
            echo "No upcoming appointments.<br>";
          }

          $daysOfWeek = ['Sun','Mon','Tue','Wed','Thu','Fri','Sat'];
          $scheduleResult = mysqli_query($conn, "SELECT weekday FROM consultant_schedule WHERE consultant_id = $cid");
          $availableDays = [];
          while ($row = mysqli_fetch_assoc($scheduleResult)) {
            $availableDays[] = $daysOfWeek[$row['weekday']];
          }

          if (!empty($availableDays)) {
            echo "<small class='text-muted'>Available: " . implode(', ', $availableDays) . "</small>";
          } else {
            echo "<small class='text-muted'>No scheduled days.</small>";
          }
          ?>
        </div>

        <div class="mt-3">
        <a href="bookings.php?consultant_id=<?= $cid ?>&speciality_id=<?= $consultant['speciality_id'] ?>&clinic_id=<?= $consultant['clinic_id'] ?>"
        style="color: #0b1d42; text-decoration: underline; font-weight: 500;"> Book Now </a>

        </div>

      </div>
    </div>
  </div>
<?php endwhile; ?>
</div>
<?php endif; ?>
