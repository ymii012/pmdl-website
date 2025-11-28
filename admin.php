<?php
session_start();

// Check if admin is logged in
if (!isset($_SESSION['admin_email'])) {
  header("Location: registerlog.php"); // back to login if not logged in
  exit();
}

$userEmail = $_SESSION['admin_email'];
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>ADMIN | PMDL</title>
  <link rel="stylesheet" href="styles/admin-dashboard/admin.css" />
  <link rel="stylesheet" href="styles/admin-dashboard/job-order-view.css" />
  <link rel="stylesheet" href="styles/global/global.css" />
  <link rel="stylesheet" href="styles/admin-dashboard/ofw-view.css" />
  <!-- ADMIN JOBORDER MODALS-->
  <link rel="stylesheet" href="styles/admin-dashboard/joborder_add.css" />
  <link rel="stylesheet" href="styles/admin-dashboard/job-edit-modal.css" />
  <link rel="stylesheet" href="styles/admin-dashboard/view-applicant.css" />
  <link rel="stylesheet" href="styles/admin-dashboard/applicant-details.css" />
  <link rel="stylesheet" href="styles/admin-dashboard/applicant-status.css" />
  <link rel="stylesheet" href="styles/admin-dashboard/view-documents.css" />

  <!-- Messages Section CSS -->
  <link rel="stylesheet" href="styles/admin-dashboard/messages/messages-list.css" />
  <link rel="stylesheet" href="styles/admin-dashboard/messages/messages-conversation.css" />
  <link rel="stylesheet" href="styles/admin-dashboard/messages/messages-conversation-error.css" />
  <link rel="stylesheet" href="styles/admin-dashboard/messages/messages-list-error.css" />
  <link rel="stylesheet" href="styles/admin-dashboard/messages/messages-conversation-new.css" />
  <!-- Settings Section CSS -->
  <link rel="stylesheet" href="styles/admin-dashboard/settings.css" />
  <link rel="stylesheet" href="styles/admin-dashboard/settings/content-areas.css" />
  <link rel="stylesheet" href="styles/admin-dashboard/settings/account.css" />
  <link rel="stylesheet" href="styles/admin-dashboard/settings/security.css" />
  <link rel="stylesheet" href="styles/admin-dashboard/settings/notifications.css" />
  <link rel="stylesheet" href="styles/admin-dashboard/settings/system.css" />
  <link rel="stylesheet" href="styles/admin-dashboard/settings/access-required.css" />
  <link rel="stylesheet" href="styles/admin-dashboard/settings/advance.css" />
  <!-- notifications Section CSS -->
  <link rel="stylesheet" href="styles/admin-dashboard/notifications.css" />
  <link rel="stylesheet" href="styles/admin-dashboard/notifications/header.css" />
  <link rel="stylesheet" href="styles/admin-dashboard/notifications/list.css" />
  <link rel="stylesheet" href="styles/admin-dashboard/notifications/content.css" />
  <link rel="stylesheet" href="styles/admin-dashboard/notifications/contents/profile.css" />
  <link rel="stylesheet" href="styles/admin-dashboard/notifications/contents/messages.css" />
  <link rel="stylesheet" href="styles/admin-dashboard/notifications/contents/account-request.css" />
  <link rel="stylesheet" href="styles/admin-dashboard/notifications/contents/documents.css" />

  <!-- icon -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>

<body>
  <!-- sidebar -->
  <aside class="sidebr" aria-label="Sidebr">
    <div class="sidebr-header">PMDL Admin</div>
    <!-- co -->
    <nav class="anav">
      <ul class="Alist" role="menu">
        <li><a href="#home" data-page="home" role="menuitem"><i class="fa-regular fa-house"></i> Home</a></li>
        <li>
          <a href="#messages" data-page="messages" role="menuitem"><i class="fa-regular fa-message"></i> Messages</a>
        </li>
        <li>
          <a href="#jobs" data-page="jobs" role="menuitem"><i class="fa-regular fa-folder-open"></i> Jobs Orders</a>
        </li>
        <li>
          <a href="#notifications" data-page="notifications" role="menuitem"><i class="fa-regular fa-bell"></i> Notifications</a>
        </li>
        <li>
          <a href="#settings" data-page="settings" role="menuitem"><i class="fa-solid fa-gear"></i> Settings</a>
        </li>
      </ul>
    </nav>

    <div class="logout">
      <a href="php/logout.php" data-page="logout">Logout <i class="fa-solid fa-arrow-right-from-bracket"></i></a>
    </div>
  </aside>

  <div class="main">
    <header class="topbar">
      <div class="user1"><i class="fa-solid fa-user" style="color: #000000;"></i>
        <?php echo htmlspecialchars($userEmail); ?>
      </div>
    </header>

    <main class="content" id="content">
      <!-- Pages -->
      <section id="home" class="page">
        <!-- <div class="container">
          <h2>Country Distribution</h2>
          <div class="charts-row">
            <div id="piechart"></div>
            <div id="piechart1"></div>
          </div>
        </div>

        <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
        <script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>
        <script src="jsfile/admin-dashboard/homechart.js"></script> -->

        <!-- -----------------------------------OFW TABLE------------------------------------ -->
        <section class="home-dash">
          <h2 class="home_title">OFW Dashboard</h2>

          <div class="info1">
            <h4>OFW Records</h4>
            <a>List of OFW's and their documents status</a>
          </div>

          <div class="cnA">
            <div class="filters">
              <button class="filter-btn active" data-filter="all">All</button>
              <button class="filter-btn" data-filter="complete">Complete</button>
              <button class="filter-btn" data-filter="pending">Pending</button>
              <button class="filter-btn" data-filter="incomplete">Incomplete</button>

              <!--searchbar inside home-->
              <div class="searchh1">
                <input type="text" id="search" placeholder="Search OFWs..." />
              </div>
            </div>

            <table id="ofwTable" class="table">
              <thead>
                <tr>
                  <th>Name</th>
                  <th>Destination</th>
                  <th>Job Title</th>
                  <th>Status</th>
                  <th>Date Applied</th>
                  <th>Action</th>
                </tr>
              </thead>
              <tbody id="recordTable">
                <?php include('php/admin/ofw_record_fetch.php'); ?>
              </tbody>
            </table>

            <!-- View Details Modal -->
            <div id="viewModal" class="custom-modal">
              <div class="modal-dialog">
                <div class="modal-content">
                  <div class="modal-header">
                    <button type="button" class="modal-close">✕</button>
                  </div>

                  <div class="second-head">
                    <h5 id="modalName">OFW Name</h5>
                    <button id="editProfileBtn" class="editProf">Edit Profile</button>
                  </div>

                  <div class="modal-body">
                    <div class="summary">
                      <div>
                        <p>Destination</p>
                        <h6 id="modalDestination">—</h6>
                      </div>

                      <div>
                        <p>Job Title</p>
                        <h6 id="modalPosition">—</h6>
                      </div>

                      <div>
                        <p>Status</p>
                        <h6 id="modalStatus">—</h6>
                      </div>
                    </div>

                    <div class="tabs">
                      <button class="tab-button active" data-tab="documents">Documents</button>
                      <button class="tab-button" data-tab="personal">Personal Info</button>
                      <button class="tab-button" data-tab="employment">Employment</button>
                    </div>

                    <div class="tab-content">
                      <div id="documents" class="tab-pane active">
                        <div id="documentsContent">
                          <p>Loading documents...</p>
                        </div>
                        <div class="document-card">
                          <h3 class="section-title">Required Documents</h3>

                          <div class="doc-item">
                            <div class="doc-info">
                              <span class="doc-icon"><i class="fa-regular fa-file"></i></span>
                              <div>
                                <p class="doc-title">Passport</p>
                                <p class="doc-date">Updated: 2023-11-20</p>
                              </div>
                            </div>

                            <div class="doc-actions">
                              <span class="verified">✔ Verified</span>
                              <span class="upload-icon"><i class="fa-solid fa-upload"></i></span>
                            </div>
                          </div>

                          <div class="doc-item">
                            <div class="doc-info">
                              <span class="doc-icon"><i class="fa-regular fa-file"></i></span>
                              <div>
                                <p class="doc-title">Visa</p>
                                <p class="doc-date">Updated: 2023-12-05</p>
                              </div>
                            </div>
                            <div class="doc-actions">
                              <span class="verified">✔ Verified</span>
                              <span class="upload-icon"><i class="fa-solid fa-upload"></i></span>
                            </div>
                          </div>

                          <div class="doc-item">
                            <div class="doc-info">
                              <span class="doc-icon"><i class="fa-regular fa-file"></i></span>
                              <div>
                                <p class="doc-title">NBI Clearance</p>
                                <p class="doc-date">Updated: 2023-11-15</p>
                              </div>
                            </div>
                            <div class="doc-actions">
                              <span class="verified">✔ Verified</span>
                              <span class="upload-icon"><i class="fa-solid fa-upload"></i></span>
                            </div>
                          </div>

                          <div class="doc-item">
                            <div class="doc-info">
                              <span class="doc-icon"><i class="fa-regular fa-file"></i></span>
                              <div>
                                <p class="doc-title">Birth Certificate</p>
                                <p class="doc-date">Updated: 2023-10-30</p>
                              </div>
                            </div>
                            <div class="doc-actions">
                              <span class="verified">✔ Verified</span>
                              <span class="upload-icon"><i class="fa-solid fa-upload"></i></span>
                            </div>
                          </div>

                          <div class="doc-item">
                            <div class="doc-info">
                              <span class="doc-icon"><i class="fa-regular fa-file"></i></span>
                              <div>
                                <p class="doc-title">Professional License</p>
                                <p class="doc-date">Updated: 2023-11-28</p>
                              </div>
                            </div>
                            <div class="doc-actions">
                              <span class="verified">✔ Verified</span>
                              <span class="upload-icon"><i class="fa-solid fa-upload"></i></span>
                            </div>
                          </div>

                          <div class="doc-item">
                            <div class="doc-info">
                              <span class="doc-icon"><i class="fa-regular fa-file"></i></span>
                              <div>
                                <p class="doc-title">Employment Contract</p>
                                <p class="doc-date">Updated: 2023-12-10</p>
                              </div>
                            </div>
                            <div class="doc-actions">
                              <span class="verified">✔ Verified</span>
                              <span class="upload-icon"><i class="fa-solid fa-upload"></i></span>
                            </div>
                          </div>
                        </div>

                      </div>
                      <div id="personal" class="tab-pane">
                        <div id="personalContent">
                          <p>Loading personal information...</p>
                        </div>
                      </div>
                      <div id="employment" class="tab-pane">
                        <div id="employmentContent">
                          <p>Loading employment details...</p>
                        </div>
                      </div>
                    </div>
                  </div>

                  <div class="modal-footer-ofw">
                    <button type="button" class="btn-close-footer">Close</button>
                  </div>
                </div>
              </div>
            </div>

            <!-- Edit Profile Modal -->
            <div id="editProfileModal" class="custom-modal">
              <div class="modal-dialog">
                <div class="modal-content">
                  <div class="modal-header-ofw">
                    <h5>Edit OFW Profile</h5>
                    <button type="button" class="modal-close">✕</button>
                  </div>

                  <div class="modal-body">
                    <form id="editProfileForm">
                      <input type="hidden" id="editOfwId" name="ofw_id">



                      <!-- Personal Information (Read-only) -->
                      <div class="form-section">
                        <h6>Personal Information</h6>
                        <div class="form-row">
                          <div class="form-group">
                            <label for="editLastName">Last Name</label>
                            <input type="text" id="editLastName" class="form-control" readonly>
                          </div>
                          <div class="form-group">
                            <label for="editFirstName">First Name</label>
                            <input type="text" id="editFirstName" class="form-control" readonly>
                          </div>
                        </div>

                        <div class="form-row">
                          <div class="form-group">
                            <label for="editMiddleName">Middle Name</label>
                            <input type="text" id="editMiddleName" class="form-control" readonly>
                          </div>
                          <div class="form-group">
                            <label for="editExtensionName">Extension Name</label>
                            <input type="text" id="editExtensionName" class="form-control" readonly>
                          </div>
                        </div>

                        <div class="form-row">
                          <div class="form-group">
                            <label for="editSex">Sex</label>
                            <input type="text" id="editSex" class="form-control" readonly>
                          </div>
                          <div class="form-group">
                            <label for="editCivilStatus">Civil Status</label>
                            <input type="text" id="editCivilStatus" class="form-control" readonly>
                          </div>
                        </div>

                        <div class="form-row">
                          <div class="form-group">
                            <label for="editDateOfBirth">Date of Birth</label>
                            <input type="text" id="editDateOfBirth" class="form-control" readonly>
                          </div>
                          <div class="form-group">
                            <label for="editNationality">Nationality</label>
                            <input type="text" id="editNationality" class="form-control" readonly>
                          </div>
                        </div>
                      </div>

                      <!-- Employment Information -->
                      <div class="form-section">
                        <h6>Employment Information</h6>
                        <div class="form-group">
                          <label for="editDestination">Destination</label>
                          <input type="text" id="editDestination" class="form-control" readonly>
                        </div>

                        <div class="form-group">
                          <label for="editJob">Job Title</label>
                          <input type="text" id="editJob" class="form-control" readonly>
                        </div>

                        <!-- Status (Editable) -->
                        <div class="form-group">
                          <label for="editStatus">Status</label>
                          <select id="editStatus" name="status" class="form-control" required>
                            <option value="">Select Status</option>
                            <option value="1">Pending</option>
                            <option value="2">Complete</option>
                            <option value="3">Incomplete</option>
                          </select>
                        </div>
                      </div>
                    </form>
                  </div>

                  <div class="modal-footer-ofw">
                    <button type="button" class="btn-close-footer">Cancel</button>
                    <button type="button" id="saveProfileBtn" class="btn-save">Save Changes</button>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </section>
        <script src="jsfile/admin-dashboard/ofw-modal.js"></script>
        <script src="jsfile/admin-dashboard/home.js"></script>
      </section>

      <!-- ---------------------MESSAGE------------------------ -->
      <section id="messages" class="page">
        <div class="messages-container">
          <div class="messages-list messages-list-js"></div>
          <div class="messages-conversation messages-conversation-js"></div>
        </div>
        <script type="module" src="jsfile/UI-Classes/message-feature/messages.js"></script>
      </section>

      <!-- -----------------JOB ORDER------------------------ -->
      <section id="jobs" class="page">
        <h2>Jobs Orders</h2>
        <p>Manage job orders here.</p>
        <div class="container">
          <div class="flex justify-between mb-6">
            <button id="btnAddJob" class="btn-addjob"><i class="fa-solid fa-plus" style="color: #ffffff;"></i> Add New Job Order</button>
          </div>

          <div class="flex space-x-2 mb-4">
            <button class="filter-btn active" data-filter="all">All</button>
            <button class="filter-btn" data-filter="active">Active</button>
            <button class="filter-btn" data-filter="pending approval">Pending</button>
            <button class="filter-btn" data-filter="closed">Closed</button>
            <input type="text" id="search01" class="search-job" placeholder="Search job orders...">
          </div>

          <!-- Your existing table -->
          <table id="jobTable" class="table">
            <thead>
              <tr>
                <th>Job Order ID</th>
                <th>Position</th>
                <th>Employer</th>
                <th>Location</th>
                <th>Vacancies</th>
                <th>Status</th>
                <th>Deadline</th>
                <th>Action</th>
              </tr>
            </thead>
            <tbody>
              <?php include('php/admin/joborder_fetch.php'); ?>
            </tbody id="jobrecord">
          </table>

          <script src="jsfile/admin-dashboard/job-searchbar.js"></script>

          <!-- ========== POPUP MODAL ADD NEW JOBORDER ========== -->
          <div id="jobOrderModal"
            class="joborder-add">

            <div class="addjob-body">

              <h2 class="addjob-title">Add New Job Order</h2>
              <!-- Close button -->
              <button id="closeModal" class="order-close">✕</button>



              <form id="jobForm" method="POST" action="php/admin/joborder_add.php">

                <!-- Grid 2 Columns -->
                <div class="jobadd-topbox">

                  <div>
                    <label class="jobadd-subtitle">Position Title*</label>
                    <input type="text" name="position_title" class="topbox-input" required>
                  </div>

                  <div>
                    <label class="jobadd-subtitle">Employer/Company*</label>
                    <input type="text" name="employer_company" class="topbox-input" required>
                  </div>

                  <div>
                    <label class="jobadd-subtitle">Country*</label>
                    <input type="text" name="country" class="topbox-input" required>
                  </div>

                  <div>
                    <label class="jobadd-subtitle">Salary Range*</label>
                    <input type="text" name="salary" class="topbox-input" placeholder="e.g. $1,200 – $1,500" required>
                  </div>

                  <div>
                    <label class="jobadd-subtitle">Number of Vacancies*</label>
                    <input type="number" name="no_vacancies" class="topbox-input" required>
                  </div>

                  <div>
                    <label class="jobadd-subtitle">Application Deadline*</label>
                    <input type="date" name="application_deadline" class="topbox-input" required>
                  </div>

                  <div>
                    <label class="jobadd-subtitle">Status*</label>
                    <select name="status" class="topbox-input" required>
                      <option value="Active">Active</option>
                      <option value="Closed">Closed</option>
                      <option value="Pending">Pending</option>
                    </select>
                  </div>

                </div>

                <!-- Job Description -->
                <div class="mt-4">
                  <label class="jobadd-subtitle">Job Description*</label>
                  <textarea name="job_description" class="topbox-input h-24"></textarea required>
                </div>

                <!-- Requirements -->
                <div class="mt-4">
                  <label class="jobsub-title2">Requirements*</label>

                  <div id="requirementsWrapper">
                    <input type="text" name="requirements[]" class="topbox-input mb-2"
                      placeholder="e.g. Bachelor's degree" required>
                  </div>

                  <button type="button" id="addRequirement" class="add-req-ben">
                    + Add Requirement
                  </button>
                </div>

                <!-- Benefits -->
                <div class="mt-4">
                  <label class="jobsub-title2">Benefits*</label>

                  <div id="benefitsWrapper">
                    <input type="text" name="benefits[]" class="topbox-input mb-2"
                      placeholder="e.g. Medical insurance" required>
                  </div>

                  <button type="button" id="addBenefit" class="add-req-ben">
                    + Add Benefit
                  </button>
                </div>

                <!-- Contact Information -->

                <h3 class="subadd-title2">Contact Information</h3>

                <div class="job-contactadd">

                  <div>
                    <label class="jobadd-subtitle">Contact Person*</label>
                    <input type="text" name="contact_person" class="topbox-input" required>
                  </div>

                  <div>
                    <label class="jobadd-subtitle">Email*</label>
                    <input type="email" name="contact_email" class="topbox-input" required>
                  </div>

                  <div>
                    <label class="jobadd-subtitle">Phone*</label>
                    <input type="text" name="contact_phone" class="topbox-input" required>
                  </div>
                </div>

                <!-- Buttons -->
                <div class="addjob-footer">
                  <button type="button" id="closeModal2"
                    class="btn-addjob-cancel">
                    Cancel
                  </button>

                  <button type="submit"
                    class="btn-joborder-add">
                    Create Job Order
                  </button>
                </div>

              </form>

            </div>
          </div>
          <script src="jsfile/admin-dashboard/joborder-add.js"></script>


          <!-- View Job Modal -->
          <div class="job-view-modal" id="jobModal">

            <div class="job-modal-body">

              <div class="job-header">
                <h5 id="modalJobTitle">Job Order Details</h5>
                <p>Manage and edit job order details</p>
                <span class="badge" id="modalStatusBadge"></span>
                <button type="button" id="closeModaljob" class="modal-close-job">✕</button>
              </div>

              <div class="header-job-view">
                <button id="editJobBtn" class="edit-job-order">Edit Job Order</button>
                <button id="ViewApplicants" class="view-applicants">View Applicants</button>
              </div>

              <div class="job-body">
                <div class="job-details">

                  <div class="JobInfoTop">
                    <h4 id="modalPositionTitle" class="job-info-title"></h4>
                    <h6 id="job-status" class="job-info-status"></h6>
                  </div>

                  <div class="sub-info-job">
                    <p id="modalEmployer"></p>
                    <p id="modalLocation">-</p>
                    <p id="jobPostedDate">-</p>
                    <p id="modalDeadline">-</p>
                  </div>

                  <div class="job-three-box">
                    <div class="job-box">
                      <h4>Vacancies</h4>
                      <h5 id="number-vacancies">-</h5>
                    </div>

                    <div class="job-box">
                      <h4>Applicants</h4>
                      <h5 id="number-applicant">-</h5>
                    </div>

                    <div class="job-box">
                      <h4>Salary</h4>
                      <h5 id="job-salary">-</h5>
                    </div>
                  </div>

                  <div class="job-desc">
                    <h5 class="job-desc-title">Job Description</h5>
                    <p id="jobDescription">-</p>
                  </div>

                  <div class="job-needs-collumn">
                    <section class="job-needs-section">

                      <h5 class="job-desc-title">Requirements</h5>

                    <div class="job-needs-list">
                      <p id="jobRequirements">-</p>
                    </div>
                    </section>

                    <section class="job-needs-section">

                      <h5 class="job-desc-title">Benefits</h5>

                      <div class="job-needs-list">
                        <p id="jobBenefits">-</p>
                      </div>
                      
                    </section>
                  </div>


                  <div class="Job-contact">
                    <div class="contact-info">
                      <h5 class="contact-title">Contacts</h5>

                      <div class="contact-info-row">
                        <p class="contact-info-sub"><i class="fa-solid fa-user"></i>Contact Person</p>
                        <p class="contact-info-sub"><i class="fas fa-envelope"></i>Contact Email</p>
                        <p class="contact-info-sub"><i class="fas fa-phone"></i>Contact Phone</p>
                      </div>
                      <div class="contact-info-row">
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
          <script src="jsfile/admin-dashboard/joborders-view.js"></script>

          <!-- Edit Job Modal -->
          <div class="job-edit-modal" id="editJobModal">

            <div class="editjob-modal-body">

              <div class="editjob-header">
                <h5>Edit Job Order</h5>
                <button type="button" id="closeEditJob" class="modal-close-editjob">&times;</button>
              </div>

              <form id="editJobForm" method="POST" action="php/admin/joborder_edit.php">

                <!-- Grid 2 Columns -->
                <div class="jobedit-topbox">

                  <div>
                    <label class="jobadd-subtitle">Position Title*</label>
                    <input type="text" name="position_title" id="edit_position_title" class="topbox-input" required>
                  </div>

                  <div>
                    <label class="jobadd-subtitle">Employer/Company*</label>
                    <input type="text" name="employer_company" id="edit_employer_company" class="topbox-input" required>
                  </div>

                  <div>
                    <label class="jobadd-subtitle">Country*</label>
                    <input type="text" name="country" id="edit_country" class="topbox-input" required>
                  </div>

                  <div>
                    <label class="jobadd-subtitle">Salary Range*</label>
                    <input type="text" name="salary" id="edit_salary" class="topbox-input"
                      placeholder="e.g. $1,200 – $1,500" required>
                  </div>

                  <div>
                    <label class="jobadd-subtitle">Number of Vacancies*</label>
                    <input type="number" name="no_vacancies" id="edit_no_vacancies" class="topbox-input" required>
                  </div>

                 
                  <div>
                    <label class="jobadd-subtitle">Application Deadline*</label>
                    <input type="date" name="application_deadline" id="edit_application_deadline"
                      class="topbox-input" required>
                  </div>

                  <div>
                    <label class="jobadd-subtitle">Status*</label>
                    <select name="status" id="edit_status" class="topbox-input" required>
                      <option value="Active">Active</option>
                      <option value="Closed">Closed</option>
                      <option value="Pending">Pending</option>
                    </select>
                  </div> 
                </div>

                <!-- Job Description -->
                <div class="mt-4">
                  <label class="jobadd-subtitle">Job Description*</label>
                  <textarea name="job_description" class="topbox-input h-24"></textarea required>
                </div>

                <!-- Requirements -->
<div class="mt-4">
  <label class="jobsub-title2">Requirements*</label>

  <div id="requirementsWrapperEdit">
    <input type="text" name="requirements[]" class="topbox-input mb-2"
      placeholder="e.g. Bachelor's degree" id="edit-requirements" required>
  </div>

  <button type="button" id="addRequirement-edit" class="add-req-ben-edit">
    + Add Requirement
  </button>
</div>

<!-- Benefits -->
<div class="mt-4">
  <label class="jobsub-title2">Benefits*</label>

  <div id="benefitsWrapperEdit">
    <input type="text" name="benefits[]" class="topbox-input mb-2"
      placeholder="e.g. Medical insurance" id="edit-benefits" required>
  </div>

  <button type="button" id="addBenefit-edit" class="add-req-ben-edit">
    + Add Benefit
  </button>
</div>


                <!-- Contact Information -->

                <h3 class="subadd-title2">Contact Information</h3>

                <div class="job-contactadd">

                  <div>
                    <label class="jobadd-subtitle">Contact Person*</label>
                    <input type="text" name="contact_person" class="topbox-input" required>
                  </div>

                  <div>
                    <label class="jobadd-subtitle">Email*</label>
                    <input type="email" name="contact_email" class="topbox-input" required>
                  </div>

                  <div>
                    <label class="jobadd-subtitle">Phone*</label>
                    <input type="text" name="contact_phone" class="topbox-input" required>
                  </div>
                </div>

                <!-- Buttons -->
                <div class="addjob-footer">
                  <button type="button" id="close-editjob-modal"
                    class="btn-editjob-cancel">
                    Cancel
                  </button>

                  <button type="submit"
                    class="btn-confirm-edit" id="confirm-edit-job">
                    Confirm
                  </button>
                </div>

              </form>

            </div>
          </div>
          <script src="jsfile/admin-dashboard/joborder-edit.js"></script>

          <!-- -- view applicant -- -->
          <div class="job-view-applicant-modal" id="viewapplicant">
            <div class="view-applicant-body">
              <div class="applicant-header">
                <button type="button" id="closeViewApplicant" class="modal-close-applicant"><i class="fa-solid fa-circle-arrow-left"></i> Back to Job Order</button>
                <h5 class="applicant-joborder" id="joborder-id">JOB ORDER:</h5>
              </div>

              <div class="applicants-box">
                <h4 id="positionApplicant" class="job-info-title"></h4>
                  <div class="applicants-inside">
                    <p id="viewEmployer"></p>
                    <p id="viewLocation">-</p>
                    <p id="viewPostedDate">-</p>
                    <p id="viewDeadline">-</p>
                  </div>
              </div>

              <div class="applicant-body">
                <table id="applicantTable" class="table">
                  <thead>
                    <tr>
                      <th>Applicant Name</th>
                      <th>Status</th>
                      <th>Application Date</th>
                      <th>Documents</th>
                      <th>Action</th>
                    </tr>
                  </thead>
                  <tbody id="applicantRecord">
                  </tbody>
                </table>
              </div>
            </div>
          </div>
          <script src="jsfile/admin-dashboard/joborders-applicants.js"></script>

         <!-- view button on table applicant -->
          <div class="view-selected-applicant" id="selectedApplicant">
            <div class="modalApplicant-body">

            <div class="close-chosen-applicant">
              <button type="button" id="closeModalchoosenApp" class="modal-close-chosen-app">✕</button>
            </div>

              <div class="applicant-chosen-header">
                <div class="applicant-icon">
                  <h4><i class="fa-solid fa-user" style="color: #000000;"></i></h4>
                </div>
                <div class="app-name-gen">
                  <h4 id="ApplicantName">Rey Mark</h4>
                  <h7 id="ApplicantGender" class="app-sex">Male</h7>
                </div>
                <h6 id="applicantStatus" class="applicant-status">Active</h6>
              </div>

              <div class="applicant-info-box">
                <section class="applicant-contact">
                  <p class="applicant-number" id="appNum">09081602368</p>
                  <p class="applicant-gmail" id="appMail">rroa18030@gmail.com</p>
                  
                </section>

                <section class="applicant-contact">
                  <p class="applicant-location" id="appLoc">Raja Matanda</p>
                  <p class="applicant-applied-date" id="appDate">09-23-25</p>
                </section>
              </div>

              <div class="docu-stat">
                <h6>Document Status</h6>
              </div>
              <div class="document-status">
                

                <div class="document-status-box">
                  <h6>Resume</h6>
                </div>

                <div class="document-status-box">
                  <h6>Passport</h6>
                </div>

                <div class="document-status-box">
                  <h6>Certificates</h6>
                </div>
              </div>

              <div class="notes-app">
                <h6>Notes</h6>
                <textarea class="topbox-input h-24"></textarea required>
              </div>

              <div class="app-footer-buttons">
                <button class="back-app" id="backApplicant">Back to Applicant</button>
                <button class="view-app-docu" id="viewDocuPart">View Documents</button>
                <button class="update-app" id="updStat">Update Status</button>
                
              </div>


            </div>
          </div>
          <script src="jsfile/admin-dashboard/view-applicant.js"></script>

          <!-- Applicant Status -->
          <div class="modal-app-status">
            <div class="app-status-body">
              <div class="container-stat-app">
        <h2>Update Application Progress</h2>

        <label class="label">Select Step to Update</label>
        <select class="dropdown">
            <option>Document Verification (current)</option>
        </select>

        <div class="section">
            <label class="label">Action</label>

            <div class="radio-list">

                <label class="radio-item">
                    <input type="radio" name="action">
                    <span class="tag validation">For Validation</span>
                    <p>For validation of the Recruiters Coordinator.</p>
                </label>

                <label class="radio-item">
                    <input type="radio" name="action">
                    <span class="tag compliance">For Compliance</span>
                    <p>Return application. For resubmission of requirements.</p>
                </label>

                <label class="radio-item">
                    <input type="radio" name="action">
                    <span class="tag additional">Additional Requirements</span>
                    <p>Must fill-out additional information and upload necessary attachments.</p>
                </label>

                <label class="radio-item">
                    <input type="radio" name="action">
                    <span class="tag interview">For Interview</span>
                    <p>Applicant must undergo interview on scheduled date.</p>
                </label>

                <label class="radio-item">
                    <input type="radio" name="action">
                    <span class="tag medical">Submission Medical</span>
                    <p>Applicant must proceed to the Submission of Medical Examination.</p>
                </label>

                <label class="radio-item">
                    <input type="radio" name="action">
                    <span class="tag approved-med">Approved Medical</span>
                    <p>Approved Medical for Visa Grants process.</p>
                </label>

                <label class="radio-item">
                    <input type="radio" name="action">
                    <span class="tag approved-visa">Approved Visa</span>
                    <p>Approved Visa for Departure process.</p>
                </label>

                <label class="radio-item">
                    <input type="radio" name="action">
                    <span class="tag departure">Departure</span>
                    <p>Applicant is already Departure.</p>
                </label>

                <label class="radio-item">
                    <input type="radio" name="action">
                    <span class="tag non-compliant">Non-Compliant</span>
                    <p>Applicant did not comply with the given deadline of the application.</p>
                </label>

                <label class="radio-item">
                    <input type="radio" name="action">
                    <span class="tag cancelled">Cancelled</span>
                    <p>The application is cancelled by the applicant.</p>
                </label>
            </div>
        </div>

        <div class="section">
            <label class="label">Date</label>
            <input type="date" class="date">
        </div>

        <div class="section">
            <label class="label">Notes</label>
            <textarea class="notes" placeholder="Add notes about this step..."></textarea>
                </div>

                <div class="button-row">
                  <button class="btn cancel" id="cancel-stat-upd">Cancel</button>
                  <button class="btn save">Save Changes</button>
                </div>
            </div>
          </div>
        </div>
        <script src="jsfile/admin-dashboard/applicant-stat.js"></script>

        <!-- Documents View -->
        <div class="documents-modal" id="docuModalview">
          <div class="documents-body">

            <div>
              <div class="close-chosen-applicant">
                <button type="button" id="closeModaldocu" class="modal-close-chosen-app">✕</button>
              </div>
              <h3 class="section-title">Required Documents</h3>

              <div class="doc-item">
                <div class="doc-info">
                  <span class="doc-icon"><i class="fa-regular fa-file"></i></span>
                  <div>
                    <p class="doc-title">Passport</p>
                    <p class="doc-date">Updated: 2023-11-20</p>
                  </div>
                </div>

                <div class="doc-actions">
                  <span class="verified">✔ Verified</span>
                  <span class="upload-icon"><i class="fa-solid fa-upload"></i></span>
                </div>
              </div>

              <div class="doc-item">
                <div class="doc-info">
                  <span class="doc-icon"><i class="fa-regular fa-file"></i></span>
                  <div>
                    <p class="doc-title">Visa</p>
                    <p class="doc-date">Updated: 2023-12-05</p>
                  </div>
                </div>
                <div class="doc-actions">
                  <span class="verified">✔ Verified</span>
                  <span class="upload-icon"><i class="fa-solid fa-upload"></i></span>
                </div>
              </div>

              <div class="doc-item">
                <div class="doc-info">
                  <span class="doc-icon"><i class="fa-regular fa-file"></i></span>
                  <div>
                    <p class="doc-title">NBI Clearance</p>
                    <p class="doc-date">Updated: 2023-11-15</p>
                  </div>
                </div>
                <div class="doc-actions">
                  <span class="verified">✔ Verified</span>
                  <span class="upload-icon"><i class="fa-solid fa-upload"></i></span>
                </div>
              </div>

              <div class="doc-item">
                <div class="doc-info">
                  <span class="doc-icon"><i class="fa-regular fa-file"></i></span>
                  <div>
                    <p class="doc-title">Birth Certificate</p>
                    <p class="doc-date">Updated: 2023-10-30</p>
                  </div>
                </div>
                <div class="doc-actions">
                  <span class="verified">✔ Verified</span>
                  <span class="upload-icon"><i class="fa-solid fa-upload"></i></span>
                </div>
              </div>

            </div>

          </div>
        </div>
        <script src="jsfile/admin-dashboard/documents-view.js"></script>




  </div>
  </section>

  <section id="reports" class="page"></section>

  <section id="notifications" class="page">
    <div class="notifications-container">
      <div class="notifications-header">
        <h4>Notification Center</h3>
          <div class="notifications-info">
            <p>You have 4 unread notifications</p>
          </div>
          <div class="notifications-filter">
            <button id="btn-all">All</button>
            <button id="btn-unread">Unread</button>
            <button id="btn-account-changes">Account Changes</button>
            <button id="btn-messages">Messages</button>
            <button id="btn-account-request">Account Request</button>
            <button id="btn-documents">Documents</button>
            <button id="btn-system">System</button>
          </div>
      </div>

      <div class="notifications-list notifications-list-js">
      </div>

      <div class="notifications-content notifications-content-js">

      </div>
    </div>
    <script type="module" src="./jsfile/admin-dashboard/notification.js"></script>
  </section>

  <section id="settings" class="page">
    <div class="settings-container">
      <div class="settings-side-bar" style="grid-area: side-bar">
        <h1>Settings</h1>
        <button class="side-bar-item" data-item-id="settings-account">Account</button>
        <button class="side-bar-item" data-item-id="settings-security">Security</button>
        <button class="side-bar-item" data-item-id="settings-notifications">Notifications</button>
        <button class="side-bar-item" data-item-id="settings-system">System</button>
        <button class="side-bar-item   side-bar-item-active" data-item-id="settings-database">Database</button>
        <button class="side-bar-item" data-item-id="settings-advance">Advance</button>
      </div>

      <div class="settings-content-area" style="grid-area: content-area">
        <div id="settings-account" class="content-active  content-hide">
          <div class="content-header">
            <h1>Account Settings</h1>
          </div>
          <div class="content-body">
            <form class="account-form">
              <label for="fullname">Full Name</label>
              <input type="text" id="fullname" name="fullname" />

              <label for="email">Email Address</label>
              <input type="email" id="email" name="email" />

              <label for="role">Role</label>
              <select id="role" name="role">
                <option value="">Select a role</option>
                <option value="admin">Administrator</option>
                <option value="manager">Manager</option>
                <option value="staff">Staff</option>
                <option value="intern">Intern</option>
              </select>

              <label for="department">Department</label>
              <select id="department" name="department">
                <option value="">Select a department</option>
                <option value="hr">Human Resources</option>
                <option value="it">IT</option>
                <option value="finance">Finance</option>
                <option value="marketing">Marketing</option>
                <option value="operations">Operations</option>
              </select>
            </form>

          </div>

          <div class="content-footer">
            <button id="account-save-changes" class="save-changes"><img src="images/icons/save-changes-icon.svg" alt="">Save Changes</button>
          </div>
        </div>
        <div id="settings-security" class="content-active content-hide">
          <div class="content-header">
            <h1>Security Settings</h1>
          </div>
          <div class="content-body">
            <form class="security-form">
              <label for="currentPassword">Current Password</label>
              <div class="security-input-container">
                <input type="password" id="currentPassword" name="currentPassword" />
                <img src="images/icons/visible-off-icon.png" class="security-toggle-password" id="toggleConfirmPassword">
              </div>

              <label for="newPassword">New Password</label>
              <div class="security-input-container">
                <input type="password" id="newPassword" name="newPassword" />
                <img src="images/icons/visible-off-icon.png" class="security-toggle-password" id="toggleConfirmPassword">
              </div>

              <label for="confirmPassword">Confirm Password</label>
              <div class="security-input-container">
                <input type="password" id="confirmPassword" name="confirmPassword" />
                <img src="images/icons/visible-off-icon.png" class="security-toggle-password" id="toggleConfirmPassword">
              </div>
            </form>
            <div class="two-fa-section">
              <h2>Two-Factor Authentication</h2>
              <div>
                <input type="checkbox" name="2FA" id="toggleTwoFA">
                <Label>Enable two-factor authentication</Label>
              </div>
              <p>Adds an extra layer of security to your account by requiring more than just password to sign in.</p>
            </div>
          </div>

          <div class="content-footer">
            <button id="security-save-changes" class="save-changes"><img src="images/icons/save-changes-icon.svg" alt="">Save Changes</button>
          </div>
        </div>
        <div id="settings-notifications" class="content-active content-hide">
          <div class="content-header">
            <h1>Notification Settings</h1>
          </div>
          <div class="content-body">
            <div class="notifications-items">
              <div class="notification-item-label">
                <h3>Email Notifications</h3>
                <p>Receive email notifications for important updates</p>
              </div>
              <div class="notification-item-toggle">
                <input type="checkbox" name="email-notification" id="toggle-email-notification" checked>
              </div>
            </div>
            <div class="notifications-items">
              <div class="notification-item-label">
                <h3>Browser Notifications</h3>
                <p>Show browser notifications for system alerts</p>
              </div>
              <div class="notification-item-toggle">
                <input type="checkbox" name="browser-notification" id="toggle-browser-notification" checked>
              </div>
            </div>
            <div class="notifications-items">
              <div class="notification-item-label">
                <h3>Acount Updates</h3>
                <p>Get notified when OFWs update their account information</p>
              </div>
              <div class="notification-item-toggle">
                <input type="checkbox" name="account-update-notification" id="toggle-account-update-notification" checked>
              </div>
            </div>
            <div class="notifications-items">
              <div class="notification-item-label">
                <h3>Document Submissions</h3>
                <p>Get notified when new documents are submitted</p>
              </div>
              <div class="notification-item-toggle">
                <input type="checkbox" name="document-submissions-notification" id="document-submissions-notification" checked>
              </div>
            </div>
            <div class="notifications-items">
              <div class="notification-item-label">
                <h3>New Messages</h3>
                <p>Get notified when new documents are submitted</p>
              </div>
              <div class="notification-item-toggle">
                <input type="checkbox" name="new-message-notifications" id="toggle-new-message-notifications" checked>
              </div>
            </div>
            <div class="notifications-items">
              <div class="notification-item-label">
                <h3>System Maintenance</h3>
                <p>Get notified scheduled system maintenance</p>
              </div>
              <div class="notification-item-toggle">
                <input type="checkbox" name="system-maintenance-notifications" id="toggle-system-maintenance-notifications" checked>
              </div>
            </div>
          </div>

          <div class="content-footer">
            <button id="notification-save-changes" class="save-changes"><img src="images/icons/save-changes-icon.svg" alt="">Save Changes</button>
          </div>
        </div>
        <div id="settings-system" class="content-active content-hide">
          <div class="content-header">
            <h1>System Settings</h1>
          </div>

          <div class="content-body">
            <div class="system-information">
              <h2>System Information</h2>
              <div class="system-information-content">
                <div style="grid-area: system-information-1">
                  <p class="system-information-label">
                    System Version
                  </p>
                  <p>
                    PMDL v2.4.0
                  </p>
                </div>
                <div style="grid-area: system-information-2">
                  <p class="system-information-label">
                    Last Update
                  </p>
                  <p>December 10, 2023</p>
                </div>
                <div style="grid-area: system-information-3">
                  <p class="system-information-label">
                    Server Status
                  </p>
                  <p class="system-information-status">
                    Online
                  </p>
                </div>

                <div style="grid-area: system-information-4">
                  <p class="system-information-label">
                    Database status
                  </p>
                  <p class="system-information-status">
                    Connected
                  </p>
                </div>
              </div>
            </div>
            <div class="system-maintenance">
              <h2>System Maintenance</h2>
              <div class="system-maintenance-content">
                <button class="system-maintenance-item">
                  <img src="./images/icons/updates-icon.png">
                  Check for Updates
                </button>
                <button class="system-maintenance-item">
                  <img src="./images/icons/databse-icon.png">
                  Optimize Database
                </button>
                <button class="system-maintenance-item">
                  <img src="./images/icons/security-icon.png">
                  Security Scan
                </button>
              </div>
            </div>
            <div class="system-maintenance">
              <h2>System Performance</h2>
              <div class="system-performance-content">
                <div class="system-performance-item">
                  <div class="label">
                    <label>CPU Usage</label>
                    <p class="usage">32%</p>
                  </div>
                  <div class="percentage-bar">
                    <div class="fill" style="width: 32%;
                          background-color: #16a34a;"></div>
                  </div>
                </div>
                <div class="system-performance-item">
                  <div class="label">
                    <label>Memory Usage</label>
                    <p class="usage">68%</p>
                  </div>
                  <div class="percentage-bar">
                    <div class="fill" style="width: 68%;
                          background-color: #eab308;"></div>
                  </div>
                </div>
                <div class="system-performance-item">
                  <div class="label">
                    <label>Disk Usage</label>
                    <p class="usage">45%</p>
                  </div>
                  <div class="percentage-bar">
                    <div class="fill" style="width: 45%;
                          background-color: #3b82f6;"></div>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <div class="content-footer">
            <button id="system-save-changes" class="save-changes"><img src="images/icons/save-changes-icon.svg" alt="">Save Changes</button>
          </div>
        </div>
        <div id="settings-database" class="content-active">
          <div class="settings-access-required">
            <div>
              <img src="./images/icons/security-alert-icon.png" alt="">
              <h4>Administrator Access Required</h4>
              <p>These setting is required elevated permissions.</p>
              <button>
                <img src="./images/icons/security-lock-icon.png" alt="">
                Authenticate
              </button>
            </div>
          </div>
        </div>
        <div id="settings-advance" class="content-active content-hide">
          <div class="settings-advance-content">
            <div class="settings-advance-items">
              <img src="images/icons/docs-icon.png" alt="">
              <div>
                <h4>Document Status Changed</h4>
                <time>Dec 13, 04:10pm</time>
                <p>Lois A. Mabalot visa application has been approved</p>
              </div>
            </div>
            <div class="settings-advance-items">
              <img src="images/icons/job-order-icon.png" alt="">
              <div>
                <h4>New Job Order Posted</h4>
                <time>Dec 12, 02:30pm</time>
                <p>Lois A. Mabalot added a new job order for Registered Nurses in Saudi</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <script type="module" src="jsfile/admin-dashboard/settings.js"></script>
  </section>

  </main>
  </div>

  <script>
    // navigation sidebar system
    document.addEventListener("DOMContentLoaded", function() {
      const navLinks = document.querySelectorAll(".Alist a");
      const pages = document.querySelectorAll(".page");

      function activate(pageId) {
        // hide all pages
        pages.forEach((p) => p.classList.remove("active"));
        // show page if exists
        const target = document.getElementById(pageId);
        if (target) target.classList.add("active");

        // set active class on nav links
        navLinks.forEach((link) => {
          link.classList.toggle("active", link.dataset.page === pageId);
        });
      }

      // click
      navLinks.forEach((link) => {
        link.addEventListener("click", function(e) {
          e.preventDefault(); // prevent default anchor navigation
          const page = this.dataset.page || "home";
          // push hash so the back button works
          location.hash = page;
          activate(page);
        });
      });

      // handle back/forward via hashchange
      window.addEventListener("hashchange", () => {
        const hash = location.hash.replace("#", "") || "home";
        activate(hash);
      });

      // initial
      const initial = location.hash.replace("#", "") || "home";
      activate(initial);
    });
  </script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>