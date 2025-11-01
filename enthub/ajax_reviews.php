<?php
include("database.php");

$filter = "WHERE 1";
if (!empty($_GET['consultant_id'])) {
  $cid = intval($_GET['consultant_id']);
  $filter .= " AND consultant_id = $cid";
}
if (!empty($_GET['min_score'])) {
  $min = intval($_GET['min_score']);
  $filter .= " AND score >= $min";
}
if (!empty($_GET['recommend'])) {
  $rec = $_GET['recommend'] === 'Yes' ? 'Yes' : 'No';
  $filter .= " AND recommend = '$rec'";
}

if (!empty($_GET['speciality_id'])) {
    $sid = intval($_GET['speciality_id']);
    $filter .= " AND consultant_id IN (SELECT id FROM consultants WHERE speciality_id = $sid)";
  }


$reviewQuery = "SELECT * FROM reviews $filter ORDER BY id DESC";
$reviews = mysqli_query($conn, $reviewQuery);

while ($r = mysqli_fetch_assoc($reviews)):
  $consultantName = mysqli_fetch_assoc(mysqli_query($conn, "SELECT name FROM consultants WHERE id = {$r['consultant_id']}"))['name'];
?>
  <div class="col">
    <div class="card h-100 shadow-sm">
      <div class="card-body">
        <h6 class="fw-bold text-deepblue">Consultant: <?= htmlspecialchars($consultantName) ?></h6>
        <p class="mb-2">"<?= htmlspecialchars($r['feedback']) ?>"</p>
        <p class="mb-1">
          <?php for ($i = 1; $i <= 5; $i++): ?>
            <span class="text-warning">&#9733;</span>
          <?php endfor; ?>
          <span class="ms-2">(<?= $r['score'] ?>/5)</span>
        </p>
        <span class="badge <?= $r['recommend'] === 'Yes' ? 'bg-success' : 'bg-danger' ?>">
          <?= $r['recommend'] === 'Yes' ? 'Recommended' : 'Not Recommended' ?>
        </span>
      </div>
    </div>
  </div>
<?php endwhile; ?>
