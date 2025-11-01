<?php
include("nav.html");
include("database.php");

$avgQuery = mysqli_query($conn, "SELECT ROUND(AVG(score), 1) as avg_rating FROM reviews");
$avgRating = mysqli_fetch_assoc($avgQuery)['avg_rating'] ?? 0;

$countQuery = mysqli_query($conn, "SELECT COUNT(*) as total_reviews FROM reviews");
$totalReviews = mysqli_fetch_assoc($countQuery)['total_reviews'] ?? 0;

$recentReviewsQuery = mysqli_query($conn, "SELECT feedback, score, DATE_FORMAT(NOW(), '%d/%m/%Y') as review_date FROM reviews ORDER BY id DESC LIMIT 10");
$recentReviews = [];
while ($row = mysqli_fetch_assoc($recentReviewsQuery)) {
  $recentReviews[] = $row;
}

$specialitiesQuery = mysqli_query($conn, "SELECT * FROM specialities");
$specialities = [];

while ($speciality = mysqli_fetch_assoc($specialitiesQuery)) {

  $consultantsQuery = mysqli_query($conn, "
    SELECT consultants.name, clinics.name as clinic_name
    FROM consultants
    JOIN clinics ON consultants.clinic_id = clinics.id
    WHERE consultants.speciality_id = {$speciality['id']}
  ");
  $consultants = [];
  while ($row = mysqli_fetch_assoc($consultantsQuery)) {
    $consultants[] = $row;
  }

  $consultantIdsQuery = mysqli_query($conn, "
    SELECT id FROM consultants WHERE speciality_id = {$speciality['id']}
  ");
  $ids = [];
  while ($row = mysqli_fetch_assoc($consultantIdsQuery)) {
    $ids[] = $row['id'];
  }

  $avgScore = 0;
  if (!empty($ids)) {
    $idList = implode(',', $ids);
    $avgResult = mysqli_query($conn, "
      SELECT ROUND(AVG(score),1) as avg_score FROM reviews WHERE consultant_id IN ($idList)
    ");
    $avgScore = mysqli_fetch_assoc($avgResult)['avg_score'] ?? 0;
  }

  $speciality['consultants'] = $consultants;
  $speciality['avg_score'] = $avgScore;
  
  $specialities[] = $speciality;
}

$specialityDescriptions = [
  'Otology' => 'Our Otology department specialises in the treatment of ear conditions such as hearing loss, tinnitus, and balance disorders, using advanced surgical and non-surgical techniques.',
  'Rhinology' => 'Our Rhinology consultants offer expert care for sinus problems, nasal obstructions, allergies, and smell disorders, providing both medical and surgical management.',
  'Laryngology' => 'Our Laryngology specialists focus on voice, airway, and swallowing disorders, offering state-of-the-art diagnostic and therapeutic options.',
  'Paediatric ENT' => 'Our Paediatric ENT team cares for children with ear, nose, and throat problems, ensuring family-centred care tailored to young patients.',
  'Allergy' => 'Our Allergy team provides testing and treatment for a wide range of ENT-related allergies, helping patients manage symptoms effectively.',
  'Head and Neck Surgery' => 'Our Head and Neck Surgery consultants are experts in managing benign and malignant tumours, as well as reconstructive procedures following cancer treatment.'
];

?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Our Specialities | ENT Care Hub</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
</head>

<style>
.carousel-control-prev-icon,
.carousel-control-next-icon {
  background-color: #0b1d42;
  background-size: 50% 50%;
  border-radius: 50%;
  padding: 10px;
}
</style>

<body>

<section style="background-color: #0b1d42; padding: 60px 0 0 0; color: white; position: relative; overflow: hidden;">
  <div class="container d-flex flex-column align-items-start" style="padding-bottom: 100px;">
    <h1 class="fw-bold mb-4" style="font-size: 3rem;">Our Specialities</h1>
    <p class="lead" style="max-width: 600px;">
      At ENT Care Hub, we are proud to offer a wide range of specialised services led by expert consultants. 
      From advanced diagnostics to personalised treatments, our clinics are committed to providing outstanding care across every aspect of ear, nose, and throat health.
    </p>
  </div>

  <svg viewBox="0 0 1440 100" style="position: absolute; bottom: 0; left: 0; width: 100%; height: 100px;" preserveAspectRatio="none">
    <path d="M0,0 C480,100 960,0 1440,100 L1440,100 L0,100 Z" fill="#ffffff"></path>
  </svg>
</section>

<section class="py-5 bg-light">
  <div class="container">
    <div class="row align-items-center">
      
      <div class="col-md-4 text-center mb-4 mb-md-0">
        <h3 class="fw-bold">Specialist Consultant Reviews</h3>
        <p class="mb-1"><?= $totalReviews ?> patient reviews</p>
      </div>

      <div class="col-md-8 position-relative">
        <div id="reviewCarousel" class="carousel slide" data-bs-ride="carousel">

          <div class="carousel-inner">
            <?php foreach ($recentReviews as $index => $review): ?>
              <div class="carousel-item <?= $index === 0 ? 'active' : '' ?>">
                <div class="card shadow-sm p-4 mx-3">
                  <div class="mb-3 text-center">
                    <?php for ($i = 1; $i <= 5; $i++): ?>
                      <?php if ($i <= $review['score']): ?>
                        <i class="bi bi-star-fill" style="color: #38b6ff; font-size: 1.2rem;"></i>
                      <?php else: ?>
                        <i class="bi bi-star" style="color: #ccc; font-size: 1.2rem;"></i>
                      <?php endif; ?>
                    <?php endfor; ?>
                  </div>

                  <p class="mb-2 text-center"><?= htmlspecialchars($review['feedback']) ?></p>

                  <p class="text-muted small text-center"><?= $review['review_date'] ?> | Verified Patient</p>
                </div>
              </div>
            <?php endforeach; ?>
          </div>

          <button class="carousel-control-prev" type="button" data-bs-target="#reviewCarousel" data-bs-slide="prev" style="width: 5%;">
            <span class="carousel-control-prev-icon"></span>
          </button>
          <button class="carousel-control-next" type="button" data-bs-target="#reviewCarousel" data-bs-slide="next" style="width: 5%;">
            <span class="carousel-control-next-icon"></span>
          </button>

        </div>
      </div>

<?php foreach ($specialities as $index => $speciality): 
  $isEven = $index % 2 === 0;
  $backgroundColor = $isEven ? '#f8f9fa' : '#e6f0fa'; 
?>
<section class="py-5 text-center" style="background-color: <?= $backgroundColor ?>;">
    <h2 class="fw-bold text-deepblue mb-3"><?= htmlspecialchars($speciality['speciality']) ?></h2>
    <h5 class="text-muted mb-4"><?= htmlspecialchars($speciality['description']) ?></h5>
    
    <p class="lead mb-4" style="max-width: 700px; margin: 0 auto;">
      <?= htmlspecialchars($specialityDescriptions[$speciality['speciality']] ?? 'Our dedicated team provides exceptional care in this speciality.') ?>
    </p>

    <div class="mt-4">
      <h6 class="fw-bold mb-2">Overall <?= htmlspecialchars($speciality['speciality']) ?> Rating</h6>
      <div>
        <?php for ($i = 1; $i <= 5; $i++): ?>
          <?php if ($i <= round($speciality['avg_score'])): ?>
            <i class="bi bi-star-fill" style="color: #38b6ff; font-size: 1.5rem;"></i>
          <?php else: ?>
            <i class="bi bi-star" style="color: #ccc; font-size: 1.5rem;"></i>
          <?php endif; ?>
        <?php endfor; ?>
        <span class="ms-2"><?= $speciality['avg_score'] ?>/5</span>
      </div>
    </div>

    
    <div class="mt-5">
      <h6 class="fw-bold text-deepblue mb-2"><?= htmlspecialchars($speciality['speciality']) ?> Consultants & Locations</h6>
      <ul class="list-unstyled small">
        <?php foreach ($speciality['consultants'] as $consultant): ?>
          <li><?= htmlspecialchars($consultant['name']) ?> - <?= htmlspecialchars($consultant['clinic_name']) ?></li>
        <?php endforeach; ?>
      </ul>
    </div>
</section>
<?php endforeach; ?>

    




<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
