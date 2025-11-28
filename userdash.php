<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['email'])) {
  // If not logged in, send back to login page
  header("Location: registerlog.php");
  exit();
}

// Store user email for display
$userEmail = $_SESSION['email'];
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>USER DASHBOARD</title>
  <link rel="stylesheet" href="styles/user-dashboard/header.css" />
  <link rel="stylesheet" href="styles/user-dashboard/userdsh.css" />
  <link rel="stylesheet" href="styles/global/global.css" />

  <link rel="stylesheet" href="styles/user-dashboard/job-cards-details.css" />

  <!-- Messages Section CSS -->
  <link
    rel="stylesheet"
    href="styles/user-dashboard/messages/messages-list.css" />
  <link
    rel="stylesheet"
    href="styles/user-dashboard/messages/messages-conversation.css" />
  <link
    rel="stylesheet"
    href="styles/user-dashboard/messages/messages-conversation-error.css" />
  <link
    rel="stylesheet"
    href="styles/user-dashboard/messages/messages-list-error.css" />
  <link
    rel="stylesheet"
    href="styles/user-dashboard/messages/messages-conversation-new.css" />
  <!-- Settings Section CSS -->
  <link rel="stylesheet" href="styles/user-dashboard/settings.css" />
  <link
    rel="stylesheet"
    href="styles/user-dashboard/settings/content-areas.css" />
  <link rel="stylesheet" href="styles/user-dashboard/settings/account.css" />
  <link rel="stylesheet" href="styles/user-dashboard/settings/security.css" />
  <link
    rel="stylesheet"
    href="styles/user-dashboard/settings/notifications.css" />
  <link rel="stylesheet" href="styles/user-dashboard/settings/system.css" />
  <link
    rel="stylesheet"
    href="styles/user-dashboard/settings/access-required.css" />
  <link rel="stylesheet" href="styles/user-dashboard/settings/advance.css" />
  <!-- icon -->
  <link
    rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css"
    integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw=="
    crossorigin="anonymous"
    referrerpolicy="no-referrer" />

  <!-- notification -->
  <link rel="stylesheet" href="styles/admin-dashboard/notifications.css" />
  <link rel="stylesheet" href="styles/admin-dashboard/notifications/header.css" />
  <link rel="stylesheet" href="styles/admin-dashboard/notifications/list.css" />
  <link rel="stylesheet" href="styles/admin-dashboard/notifications/content.css" />
  <link rel="stylesheet" href="styles/admin-dashboard/notifications/contents/profile.css" />
  <link rel="stylesheet" href="styles/admin-dashboard/notifications/contents/messages.css" />
  <link rel="stylesheet" href="styles/admin-dashboard/notifications/contents/account-request.css" />
  <link rel="stylesheet" href="styles/admin-dashboard/notifications/contents/documents.css" />
</head>

<body>
  <aside class="sidebar" aria-label="Sidebar">
    <div class="sidebar-header">PMDL</div>
    <!-- co -->
    <nav class="bar">
      <ul class="ss" role="menu">
        <li><a href="#" onclick="showPage('home')"><i class="fa-regular fa-house"></i> Home</a></li>

        <li>
          <a href="submission.php" onclick="showPage('apptrack')">Application Tracker</a>
        </li>
        <li>
          <a href="#" onclick="showPage('messages')"><i class="fa-regular fa-message"></i> Messages</a>
        </li>
        <li>
          <a href="#" onclick="showPage('notifications')"><i class="fa-regular fa-bell"></i> Notifications</a>
        </li>
        <li>
          <a href="#" onclick="showPage('settings')"><i class="fa-solid fa-gear"></i> Settings</a>
        </li>
      </ul>
    </nav>

    <div class="log">
      <a href="php/logout.php" data-page="logout">Logout <i class="fa-solid fa-arrow-right-from-bracket"></i></a>
    </div>
  </aside>

  <div class="main">
    <header class="topbar">
      <div class="user1">
        <i class="fa-solid fa-user" style="color: #000000"></i>
        <?php echo htmlspecialchars($userEmail); ?>
      </div>
    </header>

    <div class="container">
      <section class="page" id="home">
        <div class="content-space">
          <div class="content">
            <h1 class="hb1">
              Welcome To PMDL international Manpower <br />Services INC.
              E-Servive
            </h1>
            <a class="hb2">Please select the service you need below</a>
          </div>
        </div>

        <div class="choice">
          <button
            onclick="location.href='https://onlineservices.dmw.gov.ph/OnlineServices/POEAOnline.aspx'">
            <h3>Balik Manggagawa</h3>
            <p>
              For returning workers who want to apply for overseas jobs again
            </p>
          </button>
          <button href="#" onclick="showPage('jobsAvail')">
            <h3>Job Exploration <i class="fa-solid fa-magnifying-glass"></i></h3>
            <p>
              Explore employment
              opportunities
            </p>
          </button>
        </div>
      </section>
      <!-- ------------------------JOB AVAIL----------------------- -->
      <section id="jobsAvail" class="page" style="display: none">
        <div class="search-area">
          <input
            type="text"
            class="search-input"
            placeholder="Search jobs by title, skill or keyword" />
          <select class="location-select">
            <option value="">All Locations</option>
            <option value="japan">Japan</option>
            <option value="taiwan">Taiwan</option>
            <option value="singapore">Singapore</option>
          </select>
          <button class="btn-search" onclick="searchJobs()">
            Search Jobs
          </button>
        </div>
        <div class="subJob">
          <div class="subJob1">
            <h3 class="titleJob">Featured Job Opportunities</h3>
            <h4>
              Discover the latest job openings with competitive salaries and
              benefits for Filipino <br />workers abroad
            </h4>
          </div>
        </div>

        <section class="jobsection">
          <?php include("php/joborder_cards.php"); ?>
        </section>
      </section>

      <!-- ------------------VIEW JOB MODAL ----------------------- -->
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
                    <h6 id="modalContactPerson" class="contact-output">-</h6>
                    <h6 id="modalContactEmail" class="contact-output">-</h6>
                    <h6 id="modalContactPhone" class="contact-output">-</h6>
                  </div>

                </div>
              </div>

            </div>
          </div>

          <div class="cardjob-footer">
            <button type="button"
              class="btn-apply" id="apply-job">
              Apply
            </button>
          </div>


        </div>
      </div>

      <script src="jsfile/user-dashboard/view-card-job.js"></script>

      <!-- -------------------------------MESSAGES----------------------------------- -->
      <section id="messages" class="page" style="display: none">
        <div class="messages-container">
          <div class="messages-list messages-list-js"></div>
          <div class="messages-conversation messages-conversation-js"></div>
        </div>
        <script
          type="module"
          src="jsfile/UI-Classes/message-feature/messages.js"></script>
      </section>
      <!-- -------------------------------NOTIFICATION----------------------------------- -->
      <section id="notifications" class="page" style="display: none">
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
                <button id="btn-documents">Documents</button>
                <button id="btn-system">System</button>
              </div>
          </div>

          <div class="notifications-list notifications-list-js">
          </div>

          <div class="notifications-content notifications-content-js">

          </div>
        </div>
      </section>
      <script type="module" src="./jsfile/admin-dashboard/notification.js"></script>
      <!-- ------------------------------SETTINGS----------------------------------- -->
      <section id="settings" class="page" style="display: none">
        <div class="settings-container">
          <div class="settings-side-bar" style="grid-area: side-bar">
            <h1>Settings</h1>
            <button class="side-bar-item" data-item-id="settings-account">
              Account
            </button>
            <button class="side-bar-item" data-item-id="settings-security">
              Security
            </button>
            <button
              class="side-bar-item"
              data-item-id="settings-notifications">
              Notifications
            </button>
            <button class="side-bar-item" data-item-id="settings-system">
              System
            </button>
          </div>

          <div class="settings-content-area" style="grid-area: content-area">
            <div id="settings-account" class="content-active content-hide">
              <div class="content-header">
                <h1>Account Settings</h1>
              </div>
              <div class="content-body">
                <form class="account-form">
                  <label for="fullname">Full Name</label>
                  <input type="text" id="fullname" name="fullname" />

                  <label for="email">Email Address</label>
                  <input type="email" id="email" name="email" />
                </form>
              </div>

              <div class="content-footer">
                <button id="account-save-changes" class="save-changes">
                  <img src="images/icons/save-changes-icon.svg" alt="" />Save
                  Changes
                </button>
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
                    <input
                      type="password"
                      id="currentPassword"
                      name="currentPassword" />
                    <img
                      src="images/icons/visible-off-icon.png"
                      class="security-toggle-password"
                      id="toggleConfirmPassword" />
                  </div>

                  <label for="newPassword">New Password</label>
                  <div class="security-input-container">
                    <input
                      type="password"
                      id="newPassword"
                      name="newPassword" />
                    <img
                      src="images/icons/visible-off-icon.png"
                      class="security-toggle-password"
                      id="toggleConfirmPassword" />
                  </div>

                  <label for="confirmPassword">Confirm Password</label>
                  <div class="security-input-container">
                    <input
                      type="password"
                      id="confirmPassword"
                      name="confirmPassword" />
                    <img
                      src="images/icons/visible-off-icon.png"
                      class="security-toggle-password"
                      id="toggleConfirmPassword" />
                  </div>
                </form>
                <div class="two-fa-section">
                  <h2>Two-Factor Authentication</h2>
                  <div>
                    <input type="checkbox" name="2FA" id="toggleTwoFA" />
                    <label>Enable two-factor authentication</label>
                  </div>
                  <p>
                    Adds an extra layer of security to your account by
                    requiring more than just password to sign in.
                  </p>
                </div>
              </div>

              <div class="content-footer">
                <button id="security-save-changes" class="save-changes">
                  <img src="images/icons/save-changes-icon.svg" alt="" />Save
                  Changes
                </button>
              </div>
            </div>
            <div
              id="settings-notifications"
              class="content-active content-hide">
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
                    <input
                      type="checkbox"
                      name="email-notification"
                      id="toggle-email-notification"
                      checked />
                  </div>
                </div>
                <div class="notifications-items">
                  <div class="notification-item-label">
                    <h3>Browser Notifications</h3>
                    <p>Show browser notifications for system alerts</p>
                  </div>
                  <div class="notification-item-toggle">
                    <input
                      type="checkbox"
                      name="browser-notification"
                      id="toggle-browser-notification"
                      checked />
                  </div>
                </div>
                <div class="notifications-items">
                  <div class="notification-item-label">
                    <h3>Acount Updates</h3>
                    <p>
                      Get notified when OFWs update their account information
                    </p>
                  </div>
                  <div class="notification-item-toggle">
                    <input
                      type="checkbox"
                      name="account-update-notification"
                      id="toggle-account-update-notification"
                      checked />
                  </div>
                </div>
                <div class="notifications-items">
                  <div class="notification-item-label">
                    <h3>Document Submissions</h3>
                    <p>Get notified when new documents are submitted</p>
                  </div>
                  <div class="notification-item-toggle">
                    <input
                      type="checkbox"
                      name="document-submissions-notification"
                      id="document-submissions-notification"
                      checked />
                  </div>
                </div>
                <div class="notifications-items">
                  <div class="notification-item-label">
                    <h3>New Messages</h3>
                    <p>Get notified when new documents are submitted</p>
                  </div>
                  <div class="notification-item-toggle">
                    <input
                      type="checkbox"
                      name="new-message-notifications"
                      id="toggle-new-message-notifications"
                      checked />
                  </div>
                </div>
                <div class="notifications-items">
                  <div class="notification-item-label">
                    <h3>System Maintenance</h3>
                    <p>Get notified scheduled system maintenance</p>
                  </div>
                  <div class="notification-item-toggle">
                    <input
                      type="checkbox"
                      name="system-maintenance-notifications"
                      id="toggle-system-maintenance-notifications"
                      checked />
                  </div>
                </div>
              </div>

              <div class="content-footer">
                <button id="notification-save-changes" class="save-changes">
                  <img src="images/icons/save-changes-icon.svg" alt="" />Save
                  Changes
                </button>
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
                      <p class="system-information-label">System Version</p>
                      <p>PMDL v2.4.0</p>
                    </div>
                    <div style="grid-area: system-information-2">
                      <p class="system-information-label">Last Update</p>
                      <p>December 10, 2023</p>
                    </div>
                    <div style="grid-area: system-information-3">
                      <p class="system-information-label">Server Status</p>
                      <p class="system-information-status">Online</p>
                    </div>

                    <div style="grid-area: system-information-4">
                      <p class="system-information-label">Database status</p>
                      <p class="system-information-status">Connected</p>
                    </div>
                  </div>
                </div>
              </div>

              <div class="content-footer">
                <button id="system-save-changes" class="save-changes">
                  <img src="images/icons/save-changes-icon.svg" alt="" />Save
                  Changes
                </button>
              </div>
            </div>
          </div>
        </div>
        <script
          type="module"
          src="jsfile/admin-dashboard/settings.js"></script>
      </section>
    </div>
  </div>

  <script src="jsfile/user-dashboard/userdash.js"></script>
</body>

</html>