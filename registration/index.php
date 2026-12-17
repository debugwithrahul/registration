<?php
// Student Registration Form - Main Entry
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Registration Portal</title>
    <link rel="stylesheet" href="style.css">
    <!-- jQuery library -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="script.js" defer></script>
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
                    <h1>Student Registration Portal</h1>
                </div>
            </div>
            <div class="progress-widget" aria-live="polite">
                <div class="progress-meta">
                    <span>Form Completion</span>
                    <strong id="progress-percent">0%</strong>
                </div>
                <div class="progress-track">
                    <div class="progress-fill" id="progress-fill"></div>
                </div>
            </div>
        </div>
        <p class="header-subtitle">Complete all categorized sections accurately. Fields marked with <span class="req-star">*</span> are mandatory.</p>

        <!-- Interactive Category Quick-Nav -->
        <nav class="step-pills" aria-label="Form Categories">
            <a href="#card-personal" class="step-pill active" data-section="personal">
                <span class="pill-dot">01</span> Personal
            </a>
            <a href="#card-academic" class="step-pill" data-section="academic">
                <span class="pill-dot">02</span> Academic
            </a>
            <a href="#card-contact" class="step-pill" data-section="contact">
                <span class="pill-dot">03</span> Contact
            </a>
            <a href="#card-guardian" class="step-pill" data-section="guardian">
                <span class="pill-dot">04</span> Guardian
            </a>
            <a href="#card-declaration" class="step-pill" data-section="declaration">
                <span class="pill-dot">05</span> Confirm
            </a>
        </nav>
    </header>

    <main class="container">
        <form action="process.php" method="POST" id="regForm" novalidate>

            <!-- Category 1: Personal Information -->
            <section class="form-section theme-indigo" id="card-personal" aria-labelledby="sec-personal">
                <div class="section-header">
                    <div class="section-title-wrap">
                        <span class="section-number">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                        </span>
                        <div>
                            <h2 id="sec-personal">01. Personal Information</h2>
                            <p class="section-desc">Legal identity and demographic details as per official records.</p>
                        </div>
                    </div>
                    <span class="section-status" id="status-personal">Pending</span>
                </div>

                <div class="form-grid">
                    <div class="form-group">
                        <label for="name">Full Name <span class="req-star">*</span></label>
                        <input type="text" name="name" id="name" placeholder="e.g., Aarav Sharma" autocomplete="name" required>
                        <span class="error-msg" id="err-name"></span>
                    </div>

                    <div class="form-group">
                        <label for="dob">Date of Birth <span class="req-star">*</span></label>
                        <input type="date" name="dob" id="dob" max="<?php echo date('Y-m-d', strtotime('-15 years')); ?>" min="1985-01-01" required>
                        <span class="error-msg" id="err-dob"></span>
                    </div>

                    <div class="form-group">
                        <label>Gender <span class="req-star">*</span></label>
                        <div class="radio-group" role="radiogroup" aria-label="Gender">
                            <label class="radio-pill">
                                <input type="radio" name="gender" value="Male" required>
                                <span>Male</span>
                            </label>
                            <label class="radio-pill">
                                <input type="radio" name="gender" value="Female">
                                <span>Female</span>
                            </label>
                            <label class="radio-pill">
                                <input type="radio" name="gender" value="Other">
                                <span>Other</span>
                            </label>
                        </div>
                        <span class="error-msg" id="err-gender"></span>
                    </div>

                    <div class="form-group">
                        <label for="blood_group">Blood Group <span class="req-star">*</span></label>
                        <select name="blood_group" id="blood_group" required>
                            <option value="">-- Select Blood Group --</option>
                            <optgroup label="Positive (+)">
                                <option value="A+">A+</option>
                                <option value="B+">B+</option>
                                <option value="AB+">AB+</option>
                                <option value="O+">O+</option>
                            </optgroup>
                            <optgroup label="Negative (-)">
                                <option value="A-">A-</option>
                                <option value="B-">B-</option>
                                <option value="AB-">AB-</option>
                                <option value="O-">O-</option>
                            </optgroup>
                        </select>
                        <span class="error-msg" id="err-blood_group"></span>
                    </div>

                    <div class="form-group">
                        <label for="nationality">Nationality <span class="req-star">*</span></label>
                        <select name="nationality" id="nationality" required>
                            <option value="">-- Select Nationality --</option>
                            <option value="Indian">Indian</option>
                            <option value="NRI">Non-Resident Indian (NRI)</option>
                            <option value="International">International Student</option>
                            <option value="Other">Other</option>
                        </select>
                        <span class="error-msg" id="err-nationality"></span>
                    </div>

                    <div class="form-group">
                        <label for="category">Admission Category <span class="req-star">*</span></label>
                        <select name="category" id="category" required>
                            <option value="">-- Select Category --</option>
                            <option value="General">General / Merit</option>
                            <option value="OBC">OBC</option>
                            <option value="SC">SC</option>
                            <option value="ST">ST</option>
                            <option value="EWS">EWS (Economically Weaker Section)</option>
                            <option value="Management">Management / NRI Quota</option>
                        </select>
                        <span class="error-msg" id="err-category"></span>
                    </div>

                    <div class="form-group full-width hidden" id="other-nationality-wrap">
                        <label for="other_nationality">Specify Nationality <span class="req-star">*</span></label>
                        <input type="text" name="other_nationality" id="other_nationality" placeholder="Enter your country of citizenship">
                        <span class="error-msg" id="err-other_nationality"></span>
                    </div>
                </div>
            </section>

            <!-- Category 2: Academic Details -->
            <section class="form-section theme-teal" id="card-academic" aria-labelledby="sec-academic">
                <div class="section-header">
                    <div class="section-title-wrap">
                        <span class="section-number">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>
                        </span>
                        <div>
                            <h2 id="sec-academic">02. Academic Details</h2>
                            <p class="section-desc">University enrollment, program selection, and current semester.</p>
                        </div>
                    </div>
                    <span class="section-status" id="status-academic">Pending</span>
                </div>

                <div class="form-grid">
                    <div class="form-group">
                        <label for="usn">USN (University Seat Number) <span class="req-star">*</span></label>
                        <input type="text" name="usn" id="usn" placeholder="e.g., 1RV23CS045" maxlength="12" required>
                        <span class="field-hint">Format: 8–12 alphanumeric characters (auto-uppercase)</span>
                        <span class="error-msg" id="err-usn"></span>
                    </div>

                    <div class="form-group">
                        <label for="admission_type">Admission Type <span class="req-star">*</span></label>
                        <select name="admission_type" id="admission_type" required>
                            <option value="">-- Select Admission Type --</option>
                            <option value="Regular">Regular (1st Year Entry)</option>
                            <option value="Lateral">Lateral Entry (Diploma / 2nd Year)</option>
                            <option value="Transfer">University Transfer</option>
                        </select>
                        <span class="error-msg" id="err-admission_type"></span>
                    </div>

                    <div class="form-group">
                        <label for="course">Course / Department <span class="req-star">*</span></label>
                        <select name="course" id="course" required>
                            <option value="">-- Select Course --</option>
                            <optgroup label="Computer &amp; Information Sciences">
                                <option value="CSE">Computer Science &amp; Engineering (CSE)</option>
                                <option value="AIML">Artificial Intelligence &amp; Machine Learning (AIML)</option>
                                <option value="ISE">Information Science &amp; Engineering (ISE)</option>
                                <option value="DS">Data Science (CSE-DS)</option>
                                <option value="CS">Cyber Security (CSE-CS)</option>
                            </optgroup>
                            <optgroup label="Core Engineering">
                                <option value="ECE">Electronics &amp; Communication (ECE)</option>
                                <option value="EEE">Electrical &amp; Electronics (EEE)</option>
                                <option value="ME">Mechanical Engineering (ME)</option>
                                <option value="CV">Civil Engineering (CV)</option>
                            </optgroup>
                        </select>
                        <span class="info-chip hidden" id="course-chip"></span>
                        <span class="error-msg" id="err-course"></span>
                    </div>

                    <div class="form-group">
                        <label for="semester">Current Semester <span class="req-star">*</span></label>
                        <select name="semester" id="semester" required>
                            <option value="">-- Select Semester --</option>
                            <option value="1st">1st Semester</option>
                            <option value="2nd">2nd Semester</option>
                            <option value="3rd">3rd Semester</option>
                            <option value="4th">4th Semester</option>
                            <option value="5th">5th Semester</option>
                            <option value="6th">6th Semester</option>
                            <option value="7th">7th Semester</option>
                            <option value="8th">8th Semester</option>
                        </select>
                        <span class="field-hint" id="semester-hint">Select admission type to filter eligible semesters.</span>
                        <span class="error-msg" id="err-semester"></span>
                    </div>

                    <div class="form-group">
                        <label for="academic_year">Academic Batch <span class="req-star">*</span></label>
                        <select name="academic_year" id="academic_year" required>
                            <option value="">-- Select Batch --</option>
                            <option value="2023-2027">2023 – 2027</option>
                            <option value="2024-2028">2024 – 2028</option>
                            <option value="2025-2029">2025 – 2029</option>
                            <option value="2026-2030">2026 – 2030</option>
                        </select>
                        <span class="error-msg" id="err-academic_year"></span>
                    </div>

                    <div class="form-group">
                        <label for="prev_percentage">Previous Qualification (%) <span class="req-star">*</span></label>
                        <input type="number" name="prev_percentage" id="prev_percentage" placeholder="e.g., 88.5" step="0.01" min="0" max="100" required>
                        <span class="field-hint">Enter 12th/Diploma aggregate percentage (0–100)</span>
                        <span class="error-msg" id="err-prev_percentage"></span>
                    </div>
                </div>
            </section>

            <!-- Category 3: Contact & Address Details -->
            <section class="form-section theme-violet" id="card-contact" aria-labelledby="sec-contact">
                <div class="section-header">
                    <div class="section-title-wrap">
                        <span class="section-number">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                        </span>
                        <div>
                            <h2 id="sec-contact">03. Contact &amp; Address Details</h2>
                            <p class="section-desc">Communication channels and current residential address.</p>
                        </div>
                    </div>
                    <span class="section-status" id="status-contact">Pending</span>
                </div>

                <div class="form-grid">
                    <div class="form-group">
                        <label for="email">Email Address <span class="req-star">*</span></label>
                        <input type="email" name="email" id="email" placeholder="e.g., aarav.sharma@college.edu" autocomplete="email" required>
                        <span class="error-msg" id="err-email"></span>
                    </div>

                    <div class="form-group">
                        <label for="mobile">Mobile Number <span class="req-star">*</span></label>
                        <input type="tel" name="mobile" id="mobile" placeholder="10-digit mobile number" pattern="[0-9]{10}" maxlength="10" required>
                        <span class="error-msg" id="err-mobile"></span>
                    </div>

                    <div class="form-group">
                        <label for="state">State / Union Territory <span class="req-star">*</span></label>
                        <select name="state" id="state" required>
                            <option value="">-- Select State --</option>
                            <option value="Karnataka">Karnataka</option>
                            <option value="Maharashtra">Maharashtra</option>
                            <option value="Tamil Nadu">Tamil Nadu</option>
                            <option value="Telangana">Telangana</option>
                            <option value="Andhra Pradesh">Andhra Pradesh</option>
                            <option value="Kerala">Kerala</option>
                            <option value="Delhi">Delhi (NCT)</option>
                            <option value="Gujarat">Gujarat</option>
                            <option value="Rajasthan">Rajasthan</option>
                            <option value="Uttar Pradesh">Uttar Pradesh</option>
                            <option value="West Bengal">West Bengal</option>
                            <option value="Other">Other State / UT</option>
                        </select>
                        <span class="error-msg" id="err-state"></span>
                    </div>

                    <div class="form-group">
                        <label for="pincode">PIN / Postal Code <span class="req-star">*</span></label>
                        <input type="text" name="pincode" id="pincode" placeholder="6-digit PIN code" pattern="[0-9]{6}" maxlength="6" required>
                        <span class="error-msg" id="err-pincode"></span>
                    </div>

                    <div class="form-group full-width">
                        <label for="address">Residential Address <span class="req-star">*</span></label>
                        <textarea name="address" id="address" rows="3" placeholder="House/Flat No., Street, Locality, City" required></textarea>
                        <span class="error-msg" id="err-address"></span>
                    </div>
                </div>
            </section>

            <!-- Category 4: Parent / Guardian Details -->
            <section class="form-section theme-amber" id="card-guardian" aria-labelledby="sec-guardian">
                <div class="section-header">
                    <div class="section-title-wrap">
                        <span class="section-number">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                        </span>
                        <div>
                            <h2 id="sec-guardian">04. Parent / Guardian Details</h2>
                            <p class="section-desc">Emergency contact and primary guardian information.</p>
                        </div>
                    </div>
                    <span class="section-status" id="status-guardian">Pending</span>
                </div>

                <div class="form-grid">
                    <div class="form-group">
                        <label for="guardian_name">Parent / Guardian Name <span class="req-star">*</span></label>
                        <input type="text" name="guardian_name" id="guardian_name" placeholder="e.g., Rajesh Sharma" required>
                        <span class="error-msg" id="err-guardian_name"></span>
                    </div>

                    <div class="form-group">
                        <label for="guardian_relation">Relationship <span class="req-star">*</span></label>
                        <select name="guardian_relation" id="guardian_relation" required>
                            <option value="">-- Select Relationship --</option>
                            <option value="Father">Father</option>
                            <option value="Mother">Mother</option>
                            <option value="Legal Guardian">Legal Guardian</option>
                        </select>
                        <span class="error-msg" id="err-guardian_relation"></span>
                    </div>

                    <div class="form-group">
                        <label for="guardian_mobile">Guardian Mobile Number <span class="req-star">*</span></label>
                        <input type="tel" name="guardian_mobile" id="guardian_mobile" placeholder="10-digit mobile number" pattern="[0-9]{10}" maxlength="10" required>
                        <span class="error-msg" id="err-guardian_mobile"></span>
                    </div>

                    <div class="form-group">
                        <label for="guardian_occupation">Occupation</label>
                        <input type="text" name="guardian_occupation" id="guardian_occupation" placeholder="e.g., Engineer, Business, Educator (Optional)">
                    </div>
                </div>
            </section>

            <!-- Category 5: Declaration -->
            <section class="form-section theme-emerald declaration-section" id="card-declaration" aria-labelledby="sec-declaration">
                <div class="section-header">
                    <div class="section-title-wrap">
                        <span class="section-number">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
                        </span>
                        <div>
                            <h2 id="sec-declaration">05. Declaration</h2>
                            <p class="section-desc">Confirm accuracy before submitting your registration.</p>
                        </div>
                    </div>
                    <span class="section-status" id="status-declaration">Pending</span>
                </div>

                <label class="checkbox-card" for="declaration">
                    <input type="checkbox" name="declaration" id="declaration" value="Agreed" required>
                    <span>I hereby declare that all the personal, academic, and contact details furnished above are true and accurate to the best of my knowledge.</span>
                </label>
                <span class="error-msg" id="err-declaration"></span>
            </section>

            <div class="form-actions">
                <button type="reset" class="btn btn-secondary" id="resetBtn">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="1 4 1 10 7 10"/><path d="M3.51 15a9 9 0 1 0 2.13-9.36L1 10"/></svg>
                    Reset Form
                </button>
                <button type="submit" class="btn btn-primary" id="submitBtn">
                    Submit Registration
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                </button>
            </div>

        </form>
    </main>
</div>

</body>
</html>
