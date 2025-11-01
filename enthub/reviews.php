<?php
include("nav.html");
include("database.php");

$avgQuery = mysqli_query($conn, "SELECT ROUND(AVG(score), 1) as avg_rating FROM reviews");
$avgScore = mysqli_fetch_assoc($avgQuery)['avg_rating'];

$countQuery = mysqli_query($conn, "SELECT COUNT(*) as total_reviews FROM reviews");
$totalReviews = mysqli_fetch_assoc($countQuery)['total_reviews'];

$recQuery = mysqli_query($conn, "SELECT COUNT(*) as recommends FROM reviews WHERE recommend = 'Yes'");
$recommended = mysqli_fetch_assoc($recQuery)['recommends'];

$recommendPercent = $totalReviews > 0 ? round(($recommended / $totalReviews) * 100, 1) : 0;

$scores = [1 => 0, 2 => 0, 3 => 0, 4 => 0, 5 => 0];
$distResult = mysqli_query($conn, "SELECT score, COUNT(*) as count FROM reviews GROUP BY score");
while ($row = mysqli_fetch_assoc($distResult)) {
  $scores[$row['score']] = $row['count'];
}

$topConsultantsQuery = mysqli_query($conn, "
  SELECT consultants.name AS consultant_name, specialities.speciality AS speciality_name, ROUND(AVG(reviews.score), 2) as avg_score
  FROM reviews
  JOIN consultants ON reviews.consultant_id = consultants.id
  JOIN specialities ON consultants.speciality_id = specialities.id
  GROUP BY consultants.id
  ORDER BY avg_score DESC
  LIMIT 10
");

$topConsultantNames = [];
$topConsultantScores = [];

while ($row = mysqli_fetch_assoc($topConsultantsQuery)) {
  $topConsultantNames[] = $row['consultant_name'] . ' (' . $row['speciality_name'] . ')';
  $topConsultantScores[] = $row['avg_score'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Consultant Reviews | ENT Care Hub</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <style>
    .text-deepblue { color: #0b1d42; }
  </style>
</head>
<body>

<section class="position-relative text-white">
  <img src="Entreviews.jpg" alt="Review Banner" class="img-fluid w-100" style="max-height: 600px; object-fit: cover;">
  <div class="position-absolute bottom-0 start-0 m-4 p-4 bg-white text-dark rounded shadow" style="max-width: 600px;">
    <h2 class="fw-bold" style="color: #064669;">What Patients Say</h2>
    <p class="mb-0">Real feedback from patients who have experienced ENT Care Hub consultations.</p>
  </div>
</section>

<div class="container py-5">
  <h1 class="text-deepblue fw-bold mb-4 text-center">Patient Reviews & Consultant Insights</h1>
  <div class="row mb-5">
    <div class="col-lg-8">
      <p class="lead">
        This page provides insights based on real patient reviews to help you make informed choices.
        You’ll find average scores, feedback trends, and recommendation rates for our ENT consultants.
      </p>
    </div>
    <div class="col-lg-4">
      <div class="p-4 bg-light rounded shadow-sm">
        <h5 class="text-deepblue fw-bold mb-3">Quick Review Stats</h5>
        <ul class="list-unstyled mb-0">
          <li><strong>Average Rating:</strong> <?= $avgScore ?>/5</li>
          <li><strong>Total Reviews:</strong> <?= $totalReviews ?></li>
          <li><strong>Would Recommend:</strong> <?= $recommendPercent ?>%</li>
        </ul>
      </div>
    </div>
  </div>
</div>


<section class="py-4 px-3 px-md-5" style="background-color: #e6f0fa;">
  <div class="container">
    <div class="row mb-4">
      <div class="col text-center">
        <h4 class="fw-bold text-deepblue">Visual Review Insights</h4>
        <p class="text-muted mb-0">Gain a deeper understanding of patient experiences across our ENT specialists.</p>
      </div>
    </div>

    <div class="row justify-content-center">
      <div class="col-md-5 mb-4">
        <div class="card shadow-sm h-100">
          <div class="card-body">
            <h5 class="card-title text-center">Average Consultant Scores</h5>
            <canvas id="scoreChart" height="150"></canvas>
          </div>
        </div>
      </div>

      <div class="col-md-5 mb-4">
        <div class="card shadow-sm h-100">
          <div class="card-body">
            <h5 class="card-title text-center">Overall Recommendation Rate</h5>
            <canvas id="recommendChart" height="100"></canvas>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="row justify-content-center my-5">
  <div class="col-md-8">
    <div class="card shadow-sm h-100">
      <div class="card-body">
        <h5 class="card-title text-center">Top 10 Rated Consultants</h5>
        <canvas id="topConsultantsChart" height="150"></canvas>
      </div>
    </div>
  </div>
</div>


</section>

<section class="py-4 px-3 px-md-5 bg-white">
  <div class="container">
    <h2 class="fw-bold text-deepblue mb-4 text-center">Patient Reviews</h2>

    <form id="filterForm" method="GET" class="row g-3 mb-4">
    <div class="col-md-4">
        <label class="form-label">Filter by Consultant</label>
        <select name="consultant_id" class="form-select">
          <option value="">All Consultants</option>
          <?php 
          $consultants = mysqli_query($conn, "SELECT id, name FROM consultants");
          while ($c = mysqli_fetch_assoc($consultants)): ?>
            <option value="<?= $c['id'] ?>" <?= (isset($_GET['consultant_id']) && $_GET['consultant_id'] == $c['id']) ? 'selected' : '' ?>>
              <?= $c['name'] ?>
            </option>
          <?php endwhile; ?>
        </select>
      </div>
      <div class="col-md-4">
        <label class="form-label">Minimum Score</label>
        <select name="min_score" class="form-select">
          <option value="">Any</option>
          <?php for ($i = 1; $i <= 5; $i++): ?>
            <option value="<?= $i ?>" <?= (isset($_GET['min_score']) && $_GET['min_score'] == $i) ? 'selected' : '' ?>><?= $i ?>+</option>
          <?php endfor; ?>
        </select>
      </div>

      <div class="col-md-4">
      <label class="form-label">Filter by Speciality</label>
       <select name="speciality_id" class="form-select">
      <option value="">All Specialities</option>
    <?php 
    $specialities = mysqli_query($conn, "SELECT id, speciality FROM specialities");
    while ($s = mysqli_fetch_assoc($specialities)): ?>
      <option value="<?= $s['id'] ?>" <?= (isset($_GET['speciality_id']) && $_GET['speciality_id'] == $s['id']) ? 'selected' : '' ?>>
        <?= $s['speciality'] ?>
      </option>
    <?php endwhile; ?>
  </select>
</div>

      <div class="col-md-4">
        <label class="form-label">Recommendation</label>
        <select name="recommend" class="form-select">
          <option value="">All</option>
          <option value="Yes" <?= (isset($_GET['recommend']) && $_GET['recommend'] == 'Yes') ? 'selected' : '' ?>>Recommended</option>
          <option value="No" <?= (isset($_GET['recommend']) && $_GET['recommend'] == 'No') ? 'selected' : '' ?>>Not Recommended</option>
        </select>
      </div>
      <div class="col-12 text-center">
        <button type="submit" class="btn btn-outline-secondary">Apply Filters</button>
      </div>
    </form>

    <div id="reviewsContainer" class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
    <?php
    $reviews = mysqli_query($conn, "SELECT * FROM reviews ORDER BY id DESC");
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
    </div>

  </div>
</section>


<script>
const scoreData = {
  labels: ['1 Star', '2 Stars', '3 Stars', '4 Stars', '5 Stars'],
  datasets: [{
    label: 'Number of Reviews',
    backgroundColor: '#0b1d42',
    data: [<?= $scores[1] ?>, <?= $scores[2] ?>, <?= $scores[3] ?>, <?= $scores[4] ?>, <?= $scores[5] ?>]
  }]
};

const recommendData = {
  labels: ['Recommended', 'Not Recommended'],
  datasets: [{
    data: [<?= $recommended ?>, <?= $totalReviews - $recommended ?>],
    backgroundColor: ['#0b1d42', '#ccc']
  }]
};

new Chart(document.getElementById('scoreChart'), {
  type: 'bar',
  data: scoreData,
  options: {
    responsive: true,
    plugins: {
      legend: { display: false }
    }
  }
});

new Chart(document.getElementById('recommendChart'), {
  type: 'pie',
  data: recommendData,
  options: {
    responsive: true
  }
});
</script>

<script>
const topConsultantsData = {
  labels: <?= json_encode($topConsultantNames) ?>,
  datasets: [{
    label: 'Average Rating',
    data: <?= json_encode($topConsultantScores) ?>,
    backgroundColor: [
      '#0b1d42', '#163165', '#1f4787', '#295daa', '#3373cc',
      '#4c84d9', '#6695e5', '#80a6f2', '#99b8ff', '#b3c9ff'
    ] 
  }]
};

new Chart(document.getElementById('topConsultantsChart'), {
  type: 'bar',
  data: topConsultantsData,
  options: {
    indexAxis: 'y', 
    responsive: true,
    plugins: {
      legend: { display: false },
      tooltip: { callbacks: { label: context => `Rating: ${context.raw}/5` } }
    },
    scales: {
      x: { min: 0, max: 5 }
    }
  }
});
</script>


<script>
const form = document.getElementById('filterForm');
const reviewsContainer = document.getElementById('reviewsContainer');

form.addEventListener('submit', function(event) {
  event.preventDefault(); 

  const formData = new FormData(form);
  const params = new URLSearchParams(formData);

  fetch('ajax_reviews.php?' + params.toString())
    .then(response => response.text())
    .then(html => {
      reviewsContainer.innerHTML = html;
    })
    .catch(error => {
      console.error('Error fetching reviews:', error);
    });
});

window.addEventListener('DOMContentLoaded', function() {
  const formData = new FormData(form);
  const params = new URLSearchParams(formData);

  fetch('ajax_reviews.php?' + params.toString())
    .then(response => response.text())
    .then(html => {
      reviewsContainer.innerHTML = html;
    })
    .catch(error => {
      console.error('Error fetching initial reviews:', error);
    });
});
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
