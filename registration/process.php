<?php
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit();
}

function clean_input($key) {
    return isset($_POST[$key]) ? htmlspecialchars(trim($_POST[$key]), ENT_QUOTES, 'UTF-8') : '';
}

// 1. Personal Information
$name              = clean_input('name');
$dob               = clean_input('dob');
$gender            = clean_input('gender');
$blood_group       = clean_input('blood_group');
$nationality       = clean_input('nationality');
$other_nationality = clean_input('other_nationality');
$category          = clean_input('category');

$final_nationality = ($nationality === 'Other' && $other_nationality !== '')
    ? $other_nationality
    : $nationality;

// 2. Academic Details
$usn             = strtoupper(clean_input('usn'));
$admission_type  = clean_input('admission_type');
$course          = clean_input('course');
$semester        = clean_input('semester');
$academic_year   = clean_input('academic_year');
$prev_percentage = clean_input('prev_percentage');

// 3. Contact & Address Details
$email   = clean_input('email');
$mobile  = clean_input('mobile');
$state   = clean_input('state');
$pincode = clean_input('pincode');
$address = clean_input('address');

// 4. Parent / Guardian Details
$guardian_name       = clean_input('guardian_name');
$guardian_relation   = clean_input('guardian_relation');
$guardian_mobile     = clean_input('guardian_mobile');
$guardian_occupation = clean_input('guardian_occupation');

// 5. Declaration
$declaration = clean_input('declaration');

// Server-side validation
$errors = [];

if ($name === '' || !preg_match("/^[A-Za-z.\s'-]{2,80}$/", $name)) {
    $errors[] = "Valid Full Name is required.";
}
if ($dob === '') {
    $errors[] = "Date of Birth is required.";
}
if ($gender === '') {
    $errors[] = "Gender selection is required.";
}
if ($blood_group === '') {
    $errors[] = "Blood Group is required.";
}
if ($final_nationality === '') {
    $errors[] = "Nationality is required.";
}
if ($category === '') {
    $errors[] = "Admission Category is required.";
}
if (!preg_match('/^[A-Z0-9]{8,12}$/', $usn)) {
    $errors[] = "USN must be 8–12 alphanumeric characters.";
}
if ($admission_type === '' || $course === '' || $semester === '' || $academic_year === '') {
    $errors[] = "All Academic dropdown selections are required.";
}
if ($admission_type === 'Lateral' && ($semester === '1st' || $semester === '2nd')) {
    $errors[] = "Lateral entry students must select 3rd Semester or higher.";
}
if ($prev_percentage === '' || !is_numeric($prev_percentage) || $prev_percentage < 0 || $prev_percentage > 100) {
    $errors[] = "Previous qualification percentage must be between 0 and 100.";
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = "Valid Email Address is required.";
}
if (!preg_match('/^[0-9]{10}$/', $mobile)) {
    $errors[] = "Student Mobile Number must be 10 digits.";
}
if ($state === '' || !preg_match('/^[0-9]{6}$/', $pincode) || strlen($address) < 10) {
    $errors[] = "Complete Address, State, and 6-digit PIN code are required.";
}
if ($guardian_name === '' || $guardian_relation === '' || !preg_match('/^[0-9]{10}$/', $guardian_mobile)) {
    $errors[] = "Parent/Guardian Name, Relationship, and 10-digit Mobile Number are required.";
}
if ($declaration !== 'Agreed') {
    $errors[] = "You must agree to the declaration statement.";
}

$course_labels = [
    'CSE'  => 'Computer Science & Engineering (CSE)',
    'AIML' => 'Artificial Intelligence & Machine Learning (AIML)',
    'ISE'  => 'Information Science & Engineering (ISE)',
    'DS'   => 'Data Science (CSE-DS)',
    'CS'   => 'Cyber Security (CSE-CS)',
    'ECE'  => 'Electronics & Communication (ECE)',
    'EEE'  => 'Electrical & Electronics (EEE)',
    'ME'   => 'Mechanical Engineering (ME)',
    'CV'   => 'Civil Engineering (CV)'
];
$course_display = isset($course_labels[$course]) ? $course_labels[$course] : $course;
$ref_id = 'REG-' . date('Y') . '-' . strtoupper(substr(md5($usn . $email . microtime()), 0, 6));

// Save validated registration to XAMPP MySQL
if (empty($errors)) {
    require_once __DIR__ . '/db.php';
    try {
        $conn = get_db_connection();
        $stmt = $conn->prepare("
            INSERT INTO registrations (
                ref_id, name, dob, gender, blood_group, nationality, category,
                usn, admission_type, course, semester, academic_year, prev_percentage,
                email, mobile, state, pincode, address,
                guardian_name, guardian_relation, guardian_mobile, guardian_occupation
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");

        $raw = function (string $val): string {
            return htmlspecialchars_decode($val, ENT_QUOTES);
        };

        $r_name        = $raw($name);
        $r_dob         = $raw($dob);
        $r_gender      = $raw($gender);
        $r_blood       = $raw($blood_group);
        $r_nat         = $raw($final_nationality);
        $r_cat         = $raw($category);
        $r_usn         = $raw($usn);
        $r_adm_type    = $raw($admission_type);
        $r_course      = $raw($course);
        $r_sem         = $raw($semester);
        $r_year        = $raw($academic_year);
        $r_pct         = (float) $prev_percentage;
        $r_email       = $raw($email);
        $r_mobile      = $raw($mobile);
        $r_state       = $raw($state);
        $r_pincode     = $raw($pincode);
        $r_address     = $raw($address);
        $r_g_name      = $raw($guardian_name);
        $r_g_rel       = $raw($guardian_relation);
        $r_g_mobile    = $raw($guardian_mobile);
        $r_g_occ       = $raw($guardian_occupation);

        $stmt->bind_param(
            'ssssssssssssdsssssssss',
            $ref_id,
            $r_name,
            $r_dob,
            $r_gender,
            $r_blood,
            $r_nat,
            $r_cat,
            $r_usn,
            $r_adm_type,
            $r_course,
            $r_sem,
            $r_year,
            $r_pct,
            $r_email,
            $r_mobile,
            $r_state,
            $r_pincode,
            $r_address,
            $r_g_name,
            $r_g_rel,
            $r_g_mobile,
            $r_g_occ
        );
        $stmt->execute();
        $stmt->close();
        $conn->close();
    } catch (Throwable $e) {
        $errors[] = "Database error: Could not save registration. Make sure MySQL is started in XAMPP (" . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8') . ").";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Summary</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="bg-orb bg-orb-1" aria-hidden="true"></div>
<div class="bg-orb bg-orb-2" aria-hidden="true"></div>

<div class="page-wrapper">
    <header class="portal-header">
        <div class="header-top">
            <div class="header-brand">
                <div class="brand-icon" aria-hidden="true">
                    <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M22 10v6M2 10l10-5 10 5-10 5z"/>
                        <path d="M6 12v5c3 3 9 3 12 0v-5"/>
                    </svg>
                </div>
                <div>
                    <div class="header-badge">Academic Session 2026–2027</div>
                    <h1><?php echo empty($errors) ? 'Registration Confirmation' : 'Submission Error'; ?></h1>
                </div>
            </div>
        </div>
        <p class="header-subtitle">
            <?php echo empty($errors)
                ? 'Reference ID: <strong>' . $ref_id . '</strong> &bull; Submitted on ' . date('d M Y, h:i A')
                : 'Please review and correct the highlighted issues below.'; ?>
        </p>
    </header>

    <main class="container">
        <?php if (!empty($errors)): ?>
            <div class="status-banner error">
                <span class="status-icon">!</span>
                <div>
                    <strong>Registration could not be completed.</strong>
                    <ul class="error-list">
                        <?php foreach ($errors as $err): ?>
                            <li><?php echo $err; ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>

            <div class="form-actions">
                <button type="button" class="btn btn-primary" onclick="window.location.href='index.php'">
                    Back to Registration Form
                </button>
            </div>
        <?php else: ?>
            <div class="status-banner success">
                <span class="status-icon">&#10003;</span>
                <div>
                    <strong>Registration Successful!</strong>
                    <div>Your student record has been verified and formatted below for your records.</div>
                </div>
            </div>

            <!-- 1. Personal Information -->
            <section class="form-section theme-indigo">
                <div class="section-header">
                    <div class="section-title-wrap">
                        <span class="section-number">01</span>
                        <div>
                            <h2>Personal Information</h2>
                        </div>
                    </div>
                    <span class="section-status completed">Verified &#10003;</span>
                </div>
                <div class="summary-grid">
                    <div class="summary-item">
                        <span class="summary-label">Full Name</span>
                        <span class="summary-value"><?php echo $name; ?></span>
                    </div>
                    <div class="summary-item">
                        <span class="summary-label">Date of Birth</span>
                        <span class="summary-value"><?php echo $dob; ?></span>
                    </div>
                    <div class="summary-item">
                        <span class="summary-label">Gender</span>
                        <span class="summary-value"><?php echo $gender; ?></span>
                    </div>
                    <div class="summary-item">
                        <span class="summary-label">Blood Group</span>
                        <span class="summary-value"><?php echo $blood_group; ?></span>
                    </div>
                    <div class="summary-item">
                        <span class="summary-label">Nationality</span>
                        <span class="summary-value"><?php echo $final_nationality; ?></span>
                    </div>
                    <div class="summary-item">
                        <span class="summary-label">Admission Category</span>
                        <span class="summary-value"><?php echo $category; ?></span>
                    </div>
                </div>
            </section>

            <!-- 2. Academic Details -->
            <section class="form-section theme-teal">
                <div class="section-header">
                    <div class="section-title-wrap">
                        <span class="section-number">02</span>
                        <div>
                            <h2>Academic Details</h2>
                        </div>
                    </div>
                    <span class="section-status completed">Verified &#10003;</span>
                </div>
                <div class="summary-grid">
                    <div class="summary-item">
                        <span class="summary-label">USN</span>
                        <span class="summary-value"><?php echo $usn; ?></span>
                    </div>
                    <div class="summary-item">
                        <span class="summary-label">Admission Type</span>
                        <span class="summary-value"><?php echo $admission_type; ?></span>
                    </div>
                    <div class="summary-item">
                        <span class="summary-label">Course / Department</span>
                        <span class="summary-value"><?php echo $course_display; ?></span>
                    </div>
                    <div class="summary-item">
                        <span class="summary-label">Current Semester</span>
                        <span class="summary-value"><?php echo $semester; ?> Semester</span>
                    </div>
                    <div class="summary-item">
                        <span class="summary-label">Academic Batch</span>
                        <span class="summary-value"><?php echo $academic_year; ?></span>
                    </div>
                    <div class="summary-item">
                        <span class="summary-label">Previous Qualification</span>
                        <span class="summary-value"><?php echo $prev_percentage; ?>%</span>
                    </div>
                </div>
            </section>

            <!-- 3. Contact & Address Details -->
            <section class="form-section theme-violet">
                <div class="section-header">
                    <div class="section-title-wrap">
                        <span class="section-number">03</span>
                        <div>
                            <h2>Contact &amp; Address Details</h2>
                        </div>
                    </div>
                    <span class="section-status completed">Verified &#10003;</span>
                </div>
                <div class="summary-grid">
                    <div class="summary-item">
                        <span class="summary-label">Email Address</span>
                        <span class="summary-value"><?php echo $email; ?></span>
                    </div>
                    <div class="summary-item">
                        <span class="summary-label">Mobile Number</span>
                        <span class="summary-value"><?php echo $mobile; ?></span>
                    </div>
                    <div class="summary-item">
                        <span class="summary-label">State / UT</span>
                        <span class="summary-value"><?php echo $state; ?></span>
                    </div>
                    <div class="summary-item">
                        <span class="summary-label">PIN Code</span>
                        <span class="summary-value"><?php echo $pincode; ?></span>
                    </div>
                    <div class="summary-item full-width">
                        <span class="summary-label">Residential Address</span>
                        <span class="summary-value"><?php echo nl2br($address); ?></span>
                    </div>
                </div>
            </section>

            <!-- 4. Parent / Guardian Details -->
            <section class="form-section theme-amber">
                <div class="section-header">
                    <div class="section-title-wrap">
                        <span class="section-number">04</span>
                        <div>
                            <h2>Parent / Guardian Details</h2>
                        </div>
                    </div>
                    <span class="section-status completed">Verified &#10003;</span>
                </div>
                <div class="summary-grid">
                    <div class="summary-item">
                        <span class="summary-label">Guardian Name</span>
                        <span class="summary-value"><?php echo $guardian_name; ?></span>
                    </div>
                    <div class="summary-item">
                        <span class="summary-label">Relationship</span>
                        <span class="summary-value"><?php echo $guardian_relation; ?></span>
                    </div>
                    <div class="summary-item">
                        <span class="summary-label">Guardian Mobile</span>
                        <span class="summary-value"><?php echo $guardian_mobile; ?></span>
                    </div>
                    <div class="summary-item">
                        <span class="summary-label">Occupation</span>
                        <span class="summary-value"><?php echo $guardian_occupation !== '' ? $guardian_occupation : 'Not Provided'; ?></span>
                    </div>
                </div>
            </section>

            <div class="form-actions">
                <button type="button" class="btn btn-secondary" onclick="window.print()">
                    Print Summary
                </button>
                <button type="button" class="btn btn-secondary" onclick="window.location.href='records.php'">
                    View Saved Records
                </button>
                <button type="button" class="btn btn-primary" onclick="window.location.href='index.php'">
                    Back to Registration
                </button>
            </div>
        <?php endif; ?>
    </main>
</div>

</body>
</html>
