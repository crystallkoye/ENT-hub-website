<?php
include("database.php");
include("nav.html");

$specialities = mysqli_query($conn, "SELECT * FROM specialities");
$clinics = mysqli_query($conn, "SELECT * FROM clinics");
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Consultants | ENT Care Hub</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    .star { color: gold; }
    .text-deepblue { color: #0b1d42 !important; }
    .btn-deepblue {
      background-color: #0b1d42;
      color: white;
    }
    .btn-deepblue:hover {
      background-color: #09233d;
    }
    .next-appointment {
      background-color: #e6f0fa;
      border-left: 4px solid #0b1d42;
      padding: 0.75rem;
      font-size: 0.95rem;
      margin-top: 1rem;
    }
  </style>
</head>
<body class="bg-light">

<section class="position-relative text-white">
  <img src="Entconsultant.png" alt="Consultant Welcome" class="img-fluid w-100" style="max-height: 600px; object-fit: cover;">
  <div class="position-absolute bottom-0 start-0 m-4 p-4 bg-white text-dark rounded shadow" style="max-width: 600px;">
    <h2 class="fw-bold" style="color: 064669;">Meet Our Expert Consultants</h2>
    <p>
      ENT Care Hub is home to a diverse and experienced team of specialists. Whether you're seeking support for ears, nose, or throat conditions, our consultants are here to help.
      <br><br>
      You can search and filter consultants based on speciality, clinic location, availability, and consultation fees.
      <br><br> 
      Additionally you can click <a href="reviews.php" class="fw-bold text-danger text-decoration-underline">here</a>
      for ENT Consultant reviews and care hub insights.
    </p>
  </div>
</section>

<div class="container py-5">
  <h1 class="mb-4 text-center text-deepblue">Find an ENT Consultant</h1>
<form method="GET" class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-3 mb-5" id="filterForm">
  
<div class="col">
    <label class="form-label">Consultant Name</label>
    <input type="text" name="search" class="form-control" placeholder="Enter consultant name..." value="<?= $_GET['search'] ?? '' ?>">
  </div>

  <div class="col">
    <label class="form-label">Speciality</label>
    <select name="speciality" class="form-select">
      <option value="">All</option>
      <?php mysqli_data_seek($specialities, 0); while ($s = mysqli_fetch_assoc($specialities)): ?>
        <option value="<?= $s['id'] ?>" <?= isset($_GET['speciality']) && $_GET['speciality'] == $s['id'] ? 'selected' : '' ?>>
          <?= $s['speciality'] ?>
        </option>
      <?php endwhile; ?>
    </select>
  </div>

  <div class="col">
    <label class="form-label">Clinic</label>
    <select name="clinic" class="form-select">
      <option value="">All</option>
      <?php mysqli_data_seek($clinics, 0); while ($c = mysqli_fetch_assoc($clinics)): ?>
        <option value="<?= $c['id'] ?>" <?= isset($_GET['clinic']) && $_GET['clinic'] == $c['id'] ? 'selected' : '' ?>>
          <?= $c['name'] ?>
        </option>
      <?php endwhile; ?>
    </select>
  </div>

  <div class="col">
    <label class="form-label">Min Fee</label>
    <input type="number" name="min_fee" class="form-control" value="<?= $_GET['min_fee'] ?? '' ?>">
  </div>

  <div class="col">
    <label class="form-label">Max Fee</label>
    <input type="number" name="max_fee" class="form-control" value="<?= $_GET['max_fee'] ?? '' ?>">
  </div>

  <div class="col">
    <label class="form-label">Sort by</label>
    <select name="sort" class="form-select">
      <option value="">Default</option>
      <option value="speciality" <?= ($_GET['sort'] ?? '') === 'speciality' ? 'selected' : '' ?>>Speciality</option>
      <option value="clinic" <?= ($_GET['sort'] ?? '') === 'clinic' ? 'selected' : '' ?>>Clinic</option>
      <option value="rating" <?= ($_GET['sort'] ?? '') === 'rating' ? 'selected' : '' ?>>Highest Rated</option>
      <option value="price_low" <?= ($_GET['sort'] ?? '') === 'price_low' ? 'selected' : '' ?>>Lowest Fee</option>
      <option value="price_high" <?= ($_GET['sort'] ?? '') === 'price_high' ? 'selected' : '' ?>>Highest Fee</option>
      <option value="best_value" <?= ($_GET['sort'] ?? '') === 'best_value' ? 'selected' : '' ?>>Best Value</option>
    </select>
  </div>
  
  <div class="col d-flex justify-content-start gap-2">
    <button type="submit" class="btn btn-deepblue btn-sm px-4">Search</button>
    <button type="button" id="resetFilters" class="btn btn-outline-secondary btn-sm px-4">Reset Filters</button>
  </div>
</form>


  <div id="consultant-results">
    <?php include("ajax_consultants.php"); ?>
  </div>
</div>

<script>
  document.getElementById("filterForm").addEventListener("submit", function(e) {
    e.preventDefault();
    const form = e.target;
    const formData = new FormData(form);
    const params = new URLSearchParams(formData).toString();

    fetch("ajax_consultants.php?" + params)
      .then(res => res.text())
      .then(data => {
        document.getElementById("consultant-results").innerHTML = data;
      })
      .catch(err => {
        console.error("Failed to load consultants:", err);
      });
  });

  document.querySelector("input[name='search']").addEventListener("keyup", () => {
    clearTimeout(window.liveSearchDelay);
    window.liveSearchDelay = setTimeout(() => {
      document.getElementById("filterForm").dispatchEvent(new Event("submit"));
    }, 150);
  });

  document.querySelectorAll("#filterForm select, #filterForm input[type='number']").forEach(el => {
    el.addEventListener("change", () => {
      document.getElementById("filterForm").dispatchEvent(new Event("submit"));
    });
  });

  document.getElementById("resetFilters").addEventListener("click", () => {
  const form = document.getElementById("filterForm");
  form.reset();

  form.querySelectorAll("select").forEach(select => {
    select.selectedIndex = 0;
  });

  form.querySelector("input[name='search']").value = "";

  form.dispatchEvent(new Event("submit"));
});
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
