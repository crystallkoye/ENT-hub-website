<?php
include("nav.html");
include("database.php");

$clinicAddresses = [
  1 => "Vaughan Way, Leicester, LE1 4AY",
  2 => "Willoughby Road, Ashby Magna, LE17 5NN",
  3 => "Beaumanor House Drive, Woodhouse, LE11 2UA",
  4 => "Corporation Street, Derby, DE1 2AW",
  5 => "Devonshire Avenue, Derby, DE22 2AU",
  6 => "33 Derby Road, Nottingham, NG1 5AW",
  7 => "15 Eltham Close, Bulwell, NG8 6BS",
  8 => "Atlas Street, Nottingham, NG2 2AA"
];


$clinicsQuery = mysqli_query($conn, "SELECT * FROM clinics");
$clinics = [];

while ($clinic = mysqli_fetch_assoc($clinicsQuery)) {
  $consultantIds = [];
  $consultants = mysqli_query($conn, "SELECT id FROM consultants WHERE clinic_id = {$clinic['id']}");
  while ($c = mysqli_fetch_assoc($consultants)) {
    $consultantIds[] = $c['id'];
  }

  $consultantList = implode(',', $consultantIds);

  $avgScore = 0;
  if (!empty($consultantList)) {
    $avgResult = mysqli_query($conn, "SELECT ROUND(AVG(score),1) as avg_score FROM reviews WHERE consultant_id IN ($consultantList)");
    $avgScore = mysqli_fetch_assoc($avgResult)['avg_score'] ?? 0;
  }

  $specialitiesQuery = mysqli_query($conn, "
    SELECT DISTINCT specialities.speciality
    FROM consultants
    JOIN specialities ON consultants.speciality_id = specialities.id
    WHERE consultants.clinic_id = {$clinic['id']}
  ");
  $specialities = [];
  while ($s = mysqli_fetch_assoc($specialitiesQuery)) {
    $specialities[] = $s['speciality'];
  }

  $clinic['avg_score'] = $avgScore;
  $clinic['specialities'] = $specialities;
  $clinics[] = $clinic;
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Clinics | ENT Care Hub</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <style>
.text-deepblue {
  color: #0b1d42;
}
section img {
  width: 100%;
  max-height: 400px;
  object-fit: cover;
}
</style>

</head>
<body>

<section class="text-white d-flex flex-column justify-content-center align-items-center" style="background-color: #0b1d42; height: 300px; text-align: center; padding: 20px;">
  <div class="container">
    <h1 class="fw-bold mb-3" style="font-size: 2.5rem;">Specialist Clinics</h1>
    <p class="lead" style="max-width: 700px; margin: 0 auto;">
      Explore our network of leading ENT clinics across the East Midlands, offering exceptional care, advanced treatments, and a team of highly skilled consultants across various specialities.
    </p>
  </div>
</section>


<?php foreach ($clinics as $index => $clinic): 
  $isEven = $index % 2 === 0;
?>
<section style="background-color: <?= $isEven ? '#ffffff' : '#e6f0fa' ?>; padding: 50px 0;">
  <div class="container d-flex align-items-center <?= $isEven ? '' : 'flex-row-reverse' ?>">
    <div class="col-md-6">
      <img src="clinic<?= $clinic['id'] ?>.jpg" class="img-fluid rounded shadow" alt="<?= $clinic['name'] ?>">
    </div>
    <div class="col-md-6 ps-4 pe-4">
      <h2 class="text-deepblue fw-bold mb-3"><?= htmlspecialchars($clinic['name']) ?></h2>
      <ul class="list-unstyled">
      <li><strong>Location:</strong> 
        <?= htmlspecialchars($clinicAddresses[$clinic['id']] ?? 'Location unavailable') ?> <br>
        <a href="https://www.google.com/maps?q=<?= $clinic['latitude'] ?>,<?= $clinic['longitude'] ?>" target="_blank" class="text-decoration-none"> 
            View on Map </a></li>
        <li><strong>Parking Available:</strong> <?= $clinic['car_parking'] ?></li>
        <li><strong>Disabled Access:</strong> <?= $clinic['disabled_access'] ?></li>
        <li><strong>Specialities:</strong> <?= implode(', ', $clinic['specialities']) ?></li>
        <li><strong>Average Consultant Score:</strong> <?= $clinic['avg_score'] ?>/5</li>
      </ul>
    </div>
  </div>
</section>
<?php endforeach; ?>



<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>