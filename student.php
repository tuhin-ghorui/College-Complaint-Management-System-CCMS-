<?php
session_start();

if (!isset($_SESSION['student_id'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard - College Complaint Management System</title>
    <link rel="stylesheet" href="css/styles.css">
</head>
<body class="dashboard-page">
    <header class="topbar">
        <div class="topbar-inner">
            <div class="brand">
                <img src="assets/CCMS_logo.png" alt="College Logo" class="dashboard-logo">
                <div class="brand-text">
                    <h2>Student Dashboard</h2>
                    <p class="welcome" id="welcomeMsg">Welcome, <?php echo htmlspecialchars($_SESSION['full_name']); ?></p>
                </div>
            </div>
            <div class="top-actions">
                <form method="post" action="logout.php" style="display:inline;">
                    <button type="submit" name="logout" class="btn-logout">↪ Logout</button>
                </form>
            </div>
        </div>
        <nav class="tabs">
            <button class="tab active" data-tab="submit">+ Submit Complaint</button>
            <button class="tab" data-tab="mycomplaints">≡ My Complaints</button>
        </nav>
    </header>

    <main class="dashboard">
        <div class="dashboard-container">
            <!-- Submit Complaint Tab Content -->
            <section id="submitTab" class="complaint-card tab-content active">
                <h3>Submit New Complaint</h3>
                <form id="complaintForm">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="studentName">Student Name <span class="required">*</span></label>
                            <input id="studentName" name="studentName" type="text" value="<?php echo htmlspecialchars($_SESSION['full_name']); ?>" readonly>
                        </div>
                        <div class="form-group">
                            <label for="rollNumber">Admission no. <span class="required">*</span></label>
                            <input id="rollNumber" name="rollNumber" type="text" value="<?php echo htmlspecialchars($_SESSION['admission_id'] ?? ''); ?>" readonly>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="complainEmail">Email <span class="required">*</span></label>
                        <input id="complainEmail" name="complainEmail" type="email" value="<?php echo htmlspecialchars($_SESSION['email'] ?? ''); ?>" readonly>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="category">Category <span class="required">*</span></label>
                            <select id="category" name="category" required>
                                <option value="">Select category</option>
                                <option value="infrastructure">Infrastructure</option>
                                <option value="academic">Academic</option>
                                <option value="hostel">Hostel</option>
                                <option value="billing">Billing</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="priority">Priority <span class="required">*</span></label>
                            <select id="priority" name="priority" required>
                                <option>Low</option>
                                <option selected>Medium</option>
                                <option>High</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-group checkbox-row">
                        <label class="checkbox-inline"><input type="checkbox" id="anonymous" name="anonymous"> Submit anonymously</label>
                    </div>

                    <div class="form-group">
                        <label for="subject">Subject <span class="required">*</span></label>
                        <input id="subject" name="subject" type="text" placeholder="Brief title for your complaint" required>
                    </div>

                    <div class="form-group">
                        <label for="description">Description <span class="required">*</span></label>
                        <textarea id="description" name="description" rows="7" placeholder="Provide detailed description of your complaint..." required></textarea>
                    </div>

                    <button type="submit" class="btn-submit-complaint">✈ Submit Complaint</button>
                </form>
            </section>

            <!-- My Complaints Tab Content -->
            <section id="complaintsTab" class="tab-content">
                <div class="complaints-list-container">
                    <div class="complaints-header">
                        <h3>My Complaints</h3>
                        <div class="complaints-controls">
                            <div class="search-box">
                                <input type="text" id="searchComplaints" placeholder="Search complaints...">
                            </div>
                            <div class="filter-group">
                                <select id="filterStatus">
                                    <option value="">All Status</option>
                                    <option value="pending">Pending</option>
                                    <option value="in-progress">In Progress</option>
                                    <option value="resolved">Resolved</option>
                                </select>
                                <select id="filterCategory">
                                    <option value="">All Categories</option>
                                    <option value="infrastructure">Infrastructure</option>
                                    <option value="academic">Academic</option>
                                    <option value="hostel">Hostel</option>
                                    <option value="billing">Billing</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div id="complaintsList" class="complaints-list">
                        <p class="no-complaints">No complaints submitted yet. Submit your first complaint!</p>
                    </div>
                </div>
            </section>
        </div>
    </main>

    <script src="js/common.js"></script>
    <script src="js/student.js"></script>
</body>
</html>
