<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>JOBS | PMDL</title>

  <link rel="stylesheet" href="styles/jobs.css">
  <link rel="stylesheet" href="styles/global/global.css">
  <link rel="stylesheet" href="styles/global/header.css">
  <link rel="stylesheet" href="styles/global/footer.css">
  <!-- logo -->
   <link rel="stylesheet" href="styles/logopmdl.css" />

  <link rel="stylesheet" href="styles/user-dashboard/job-cards-details.css">

  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />

</head>

<body>
  <header class="header">
    <div class="left">
      <img src="images/pmdl-logo.png" alt="logo-pmdl" class="logo-image" />
      <span class="logo-text">PMDL</span>
    </div>

    <nav class="center navbar">
      <ul>
        <li><a href="home.php">Home</a></li>
        <li><a href="jobs.php">Jobs</a></li>
        <li><a href="services.html">Services</a></li>
        <li><a href="abtus.html">About Us</a></li>
      </ul>
    </nav>

    <div class="right">
      <a href="registerlog.php" class="btn2 login">Log In</a>
    </div>
  </header>

  <div class="search-section">
    <input type="text" class="search-input" placeholder="Search jobs by title, skill or keyword">

    <select class="location-select">
      <option value="">All Locations</option>
      <option value="japan">Japan</option>
      <option value="taiwan">Taiwan</option>
      <option value="singapore">Singapore</option>
    </select>

    <button class="btn-search" onclick="searchJobs()">Search Jobs</button>
  </div>


  <!-- Featured Jobs Section -->
  <div class="subtitle">
    <h2>Featured Job Opportunities</h2>
    <h3>Discover the latest job openings with competitive salaries and benefits for Filipino <br>workers abroad</h3>
  </div>


  <!--Boxes on last-->
  <section class="job-section">
    <?php include("php/joborder_cards.php"); ?>
  </section>

  <!-- ------------------------MODAL JOB VIEW--------------------------- -->
   <div class="view-job-card" id="view-jobcard">

        <div class="view-job-body">

          <div class="job-card-header">
            <h5 class="job-card-title-head">JOB DETAILS</h5>
            <p>Explore job details that will suit to your skills</p>
            <button type="button" id="closeModalcard" class="modal-close-card">✕</button>
          </div>

          <div class="job--card-body">
            <div class="job-card-details">

              <div class="top-info-card">
                <h5 id="modalPositionTitle" class="top-info-title">Register Nurse</h5>
                <h6 id="job-status" class="top-info-status">Status</h6>
              </div>

              <div class="job-info-card">
                <p id="modalLocation">Japan</p>
                <p id="modalEmployer">Kento</p>
                <p id="modalDeadline">01/12/25</p>
                <p id="jobPostedDate">11/22/25</p>
              </div>

              <div class="card-three-box">
                <div class="job-card-box">
                  <h4>Vacancies</h4>
                  <h5 id="number-vacancies">-</h5>
                </div>

                <div class="job-card-box">
                  <h4>Applicants</h4>
                  <h5 id="number-applicant">-</h5>
                </div>

                <div class="job-card-box">
                  <h4>Salary</h4>
                  <h5 id="job-salary">-</h5>
                </div>
              </div>

              <div class="job-desc-card">
                <h5 class="job-desc-title-card">Job Description</h5>
                <p id="jobDescription">-</p>
              </div>

              <div class="job-needs-card">
                <section class="job-needs-section-jar">

                  <h5 class="job-desc-info">Requirements</h5>

                  <div class="job-needs-list">
                    <p id="jobRequirements">-</p>
                  </div>
                </section>

                <section class="job-needs-section-jar">

                  <h5 class="job-desc-info">Benefits</h5>

                  <div class="job-needs-list">
                    <p id="jobBenefits">-</p>
                  </div>

                </section>
              </div>

              <div class="job-contact-card">
                <div class="contact-card">
                  <h5 class="contact-title-card">Contacts</h5>

                  <div class="contact-info-card">
                    <p class="contact-info-sub-card">Contact Person</p>
                    <p class="contact-info-sub-card">Contact Email</p>
                    <p class="contact-info-sub-card">Contact Phone</p>
                  </div>
                  <div class="contact-info-card">
                    <h6 id="modalContactPerson">-</h6>
                    <h6 id="modalContactEmail">-</h6>
                    <h6 id="modalContactPhone">-</h6>
                  </div>

                </div>
              </div>

            </div>
          </div>


        </div>
      </div>

  <script src="jsfile/user-dashboard/view-card-job.js"></script>
    <footer class="footer">
      <div class="footer-container">
        <!-- Column 1 -->
        <div class="footer-col">
          <h3>PMDL</h3>
          <p>
            Your trusted partner in finding overseas employment opportunities
            for Filipino workers.
          </p>
          <div class="social-icons">
            <a href="#"><i class="fab fa-facebook-f"></i></a>
            <a href="#"><i class="fab fa-twitter"></i></a>
            <a href="#"><i class="fab fa-instagram"></i></a>
          </div>
        </div>

        <!-- Column 2 -->
        <div class="footer-col">
          <h4>Quick Links</h4>
          <ul>
            <li><a href="home.php">Home</a></li>
            <li><a href="jobs.php">Job Listings</a></li>
            <li><a href="services.html">Our Services</a></li>
            <li><a href="abtus.html">About Us</a></li>
          </ul>
        </div>

        <!-- Column 3 -->
        <div class="footer-col">
          <h4>For Job Seekers</h4>
          <ul>
            <li><a href="registerlog.php">Create Account</a></li>
            <li><a href="registerlog.php">Login</a></li>
            <li><a href="jobs.php">Browse Jobs</a></li>
            <li><a href="services.html">Application Guide</a></li>
          </ul>
        </div>

        <!-- Column 4 -->
        <div class="footer-col">
          <h4>Contact Us</h4>
          <p><i class="fas fa-phone"></i> +63 (2) 8123 4567</p>
          <p><i class="fas fa-envelope"></i> info@pmdl.com</p>
          <p>
            <i class="fas fa-map-marker-alt"></i> 123 Recruitment Plaza, Makati
            City, Philippines
          </p>
        </div>
      </div>

      <div class="lastfooter">
        <h4>© 2025 PMDL Recruitment Agency. All rights reserved.</h4>
      </div>
    </footer>
</body>

</html>