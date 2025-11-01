<?php
include("nav.html");
include("database.php");

$avg_query = "SELECT AVG(score) as avg_score FROM reviews";
$avg_result = mysqli_query($conn, $avg_query);
$avg_row = mysqli_fetch_assoc($avg_result);

$avg_score = round($avg_row['avg_score'], 1);

$clinicQuery = "SELECT COUNT(*) as total FROM clinics";
$clinicResult = mysqli_query($conn, $clinicQuery);
$clinicRow = mysqli_fetch_assoc($clinicResult);
$totalClinics = $clinicRow['total'];

$carQuery = "SELECT COUNT(*) as car_parking FROM clinics WHERE car_parking = 'Yes'";
$carResult = mysqli_query($conn, $carQuery);
$carRow = mysqli_fetch_assoc($carResult);
$withParking = $carRow['car_parking'];

$accessQuery = "SELECT COUNT(*) as access FROM clinics WHERE disabled_access = 'Yes'";
$accessResult = mysqli_query($conn, $accessQuery);
$accessRow = mysqli_fetch_assoc($accessResult);
$withAccess = $accessRow['access'];

$clinicMapQuery = "SELECT name, latitude, longitude FROM clinics";
$clinicMapResult = mysqli_query($conn, $clinicMapQuery);

$clinics = [];
while ($row = mysqli_fetch_assoc($clinicMapResult)) {
  $clinics[] = $row;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home page | ENT Care Hub</title>

    <style>
  .navbar-nav .nav-link:hover {
    color: #003251 !important;
    text-decoration: underline;
  }
    </style>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

</head>

<body>

<section class="position-relative text-white">
  <img src="EntHomefamily.jpg" alt="Family Picture" class="img-fluid w-100" style="max-height: 600px; object-fit: cover; object-position: center;">
  <div class="position-absolute bottom-0 start-0 m-4 p-4 bg-white text-dark rounded shadow" style="max-width: 600px;">
    <h2 class="fw-bold" style="color: #064669;">Leading Private healthcare</h2>
    <p class="mb-0">Your wellbeing, on your terms. Highly skilled consultants providing high-quality healthcare.</p>
  </div>
</section>

<section class="py-3" style="background-color: #e6f0fa;">
  <div class="container d-flex flex-column flex-md-row justify-content-between align-items-center gap-4">
        <div class="flex-grow-1 pe-md-5">
      <h5 class="fw-bold mb-2">Be ready for expert ENT care from just £120.00</h5>
      <p class="mb-0" style="font-size: 1rem;">
        Consultant fees at ENT Care Hub start from <u>£120.00</u>. Whether you're experiencing issues with your ears, nose, or throat, our top-rated specialists are here to help. 
        Personalised private care that fits your needs and your budget.
      </p>
    </div>
    <div>
      <a href="consultants.php" class="btn btn-primary fw-bold px-4 py-2" style="background-color: #0b1d42; border: none;">
        Search for Consultants &nbsp;›
      </a>
    </div>
  </div>
</section>

<section class="py-5 px-3 px-md-5 bg-white text-dark">
  <div class="container text-center text-md-start">
    <div class="row align-items-center">
      <div class="col-lg-10 mx-auto">
        <h2 class="fw-bold display-5 mb-4" style="color: #0b1d42;">
          Leading ENT care, recommended by patients
        </h2>
        <p style="font-size: 1.1rem;">
  Welcome to ENT Care Hub, we're committed to delivering high quality, consultant led care tailored to each patient. 
  From complex ear, nose, and throat conditions to everyday treatments, our network of specialists is trusted 
  by patients across the East Midlands. Our consultants hold an average rating of 
  <strong><?php echo $avg_score; ?>/5</strong> based on real patient reviews.
        </p>
        <a href="reviews.php" class="btn btn-primary mt-4 px-4 py-2 rounded-pill fw-semibold" style="background-color: #0b1d42; border: none;">
          → Gain insights about ENT Care Hub
        </a>
      </div>
    </div>
  </div>
</section>

<section class="py-5 px-3 px-md-5" style="background-color: #e6f0fa;">
  <div class="container">
    <div class="row mb-4">
      <div class="col-md-6">
        <h6 class="text-uppercase text-muted fw-bold">Our Services</h6>
        <h2 class="display-5 fw-bold" style="color: #0b1d42;">Access Specialised ENT Care</h2>
        <p class="text-muted fs-5">
          We offer dedicated care across all areas of ENT. Our specialists work together to provide amazing, 
          expert led diagnosis and treatment for ear, nose, and throat conditions tailored specifically to each patient by our consultants.
        </p>
    
      </div>
    </div>

    <div class="row g-4">
      <div class="col-sm-6 col-lg-4">
        <div class="card text-white border-0 shadow" style="height: 100%;">
          <img src="EntOtologyy.jpg" class="card-img" alt="Otology">
          <div class="card-img-overlay d-flex flex-column justify-content-end bg-dark bg-opacity-25">
            <h5 class="card-title">Otology</h5>
            <a href="specialities.php" class="text-white text-decoration-underline">Learn more</a>
          </div>
        </div>
      </div>

      <div class="col-sm-6 col-lg-4">
        <div class="card text-white border-0 shadow" style="height: 100%;">
          <img src="EntRhinology.jpg" class="card-img" alt="Rhinology">
          <div class="card-img-overlay d-flex flex-column justify-content-end bg-dark bg-opacity-25">
            <h5 class="card-title">Rhinology</h5>
            <a href="specialities.php" class="text-white text-decoration-underline">Learn more</a>
          </div>
        </div>
      </div>

      <div class="col-sm-6 col-lg-4">
        <div class="card text-white border-0 shadow" style="height: 100%;">
          <img src="EntLaryngology.jpg" class="card-img" alt="Laryngology">
          <div class="card-img-overlay d-flex flex-column justify-content-end bg-dark bg-opacity-25">
            <h5 class="card-title">Laryngology</h5>
            <a href="specialities.php" class="text-white text-decoration-underline">Learn more</a>
          </div>
        </div>
      </div>

<div class="col-sm-6 col-lg-4">
  <div class="card text-white border-0 shadow" style="height: 100%;">
    <img src="EntPaediatric.jpg" class="card-img" alt="Paediatric ENT">
    <div class="card-img-overlay d-flex flex-column justify-content-end bg-dark bg-opacity-25">
      <h5 class="card-title">Paediatric ENT</h5>
      <a href="specialities.php" class="text-white text-decoration-underline">Learn more</a>
    </div>
  </div>
</div>

<div class="col-sm-6 col-lg-4">
  <div class="card text-white border-0 shadow" style="height: 100%;">
    <img src="EntAllergy.jpg" class="card-img" alt="Allergy">
    <div class="card-img-overlay d-flex flex-column justify-content-end bg-dark bg-opacity-25">
      <h5 class="card-title">Allergy</h5>
      <a href="specialities.php" class="text-white text-decoration-underline">Learn more</a>
    </div>
  </div>
</div>
 
<div class="col-sm-6 col-lg-4">
  <div class="card text-white border-0 shadow" style="height: 100%;">
    <img src="EntHeadandneck.jpg" class="card-img" alt="Head and Neck Surgery">
    <div class="card-img-overlay d-flex flex-column justify-content-end bg-dark bg-opacity-25">
      <h5 class="card-title">Head and Neck Surgery</h5>
      <a href="specialities.php" class="text-white text-decoration-underline">Learn more</a>
    </div>
  </div>
</div>
    </div>
  </div>
</section>

<section class="py-5 px-3 px-md-5 bg-light text-dark">
  <div class="container">
    <h2 class="fw-bold display-6 mb-4" style="color: #0b1d42;">
      Where you're treated matters and you have options.
    </h2>
    <p class="fs-5">
      ENT Care Hub operates across <strong><?php echo $totalClinics; ?></strong> clinics in the East Midlands,
      giving you access to quality care closer to home.
    </p>
    <p class="fs-5">
      <strong><?php echo $withParking; ?></strong> of our clinics offer on-site car parking, and
      <strong><?php echo $withAccess; ?></strong> provide full disabled access , because comfort and convenience should come standard.
    </p>
    <p class="fs-5 mb-0">
      Click <a href = "clinics.php" class="fw-bold text-danger text-decoration-underline"  >here</a> to view expert ENT care in a location that is suitable for you
    </p>
  </div>
</section>

<section class="container my-5">
  <h3 class="mb-4 text-center" style="color: #0b1d42;">Find an ENT Care Hub Near You</h3>
  <div id="clinicMap" style="height: 500px; border-radius: 10px;"></div>
</section>



<script>
  var map = L.map('clinicMap').setView([52.6369, -1.1398], 8);

  L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    attribution: '&copy; OpenStreetMap contributors'
  }).addTo(map);

  const clinics = <?php echo json_encode($clinics); ?>;
  clinics.forEach(clinic => {
    L.marker([clinic.latitude, clinic.longitude])
      .addTo(map)
      .bindPopup(`<strong>${clinic.name}</strong>`);
  });
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>