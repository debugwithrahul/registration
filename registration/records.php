<?php
require_once __DIR__ . '/db.php';

$records = [];
$db_error = '';

try {
    $conn = get_db_connection();
    $result = $conn->query("SELECT * FROM registrations ORDER BY created_at DESC, id DESC");
    while ($row = $result->fetch_assoc()) {
        $records[] = $row;
    }
    $result->free();
    $conn->close();
} catch (Throwable $e) {
    $db_error = $e->getMessage();
}

function esc($val): string {
    return htmlspecialchars((string) $val, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Saved Student Registrations</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .records-empty {
            padding: 2rem 1rem;
            text-align: center;
            opacity: 0.8;
        }
        .record-card {
            border: 1px solid rgba(148, 163, 184, 0.28);
            border-radius: 12px;
            margin-top: 1rem;
            overflow: hidden;
            background: rgba(255, 255, 255, 0.65);
        }
        .record-summary {
            list-style: none;
            cursor: pointer;
            padding: 1rem 1.25rem;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
            font-size: 0.95rem;
        }
        .record-summary::-webkit-details-marker {
            display: none;
        }
        .record-summary-main {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 0.75rem 1.25rem;
        }
        .record-ref {
            font-weight: 700;
            color: #4338ca;
        }
        .record-meta {
            opacity: 0.75;
            font-size: 0.85rem;
        }
        .record-toggle-hint {
            font-size: 0.82rem;
            font-weight: 600;
            color: #4338ca;
            background: rgba(67, 56, 202, 0.1);
            padding: 0.3rem 0.7rem;
            border-radius: 999px;
        }
        .record-details-body {
            padding: 0 1.25rem 1.25rem;
            border-top: 1px solid rgba(148, 163, 184, 0.2);
        }
        .record-group-title {
            margin: 1rem 0 0.5rem;
            font-size: 0.82rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            opacity: 0.7;
        }
    </style>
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
                    <div class="header-badge">XAMPP MySQL &bull; registration_db</div>
                    <h1>Saved Registrations (<?php echo count($records); ?>)</h1>
                </div>
            </div>
        </div>
        <p class="header-subtitle">Click any student record below to expand all saved details from the <strong>registrations</strong> table.</p>
    </header>

    <main class="container">
        <?php if ($db_error !== ''): ?>
            <div class="status-banner error">
                <span class="status-icon">!</span>
                <div>
                    <strong>Database Connection Failed</strong>
                    <div>Make sure <strong>MySQL</strong> is started in the XAMPP Control Panel. (<?php echo esc($db_error); ?>)</div>
                </div>
            </div>
        <?php else: ?>
            <section class="form-section theme-indigo">
                <div class="section-header">
                    <div class="section-title-wrap">
                        <span class="section-number">DB</span>
                        <div>
                            <h2>Submitted Records</h2>
                        </div>
                    </div>
                    <span class="section-status completed"><?php echo count($records); ?> Total</span>
                </div>

                <?php if (empty($records)): ?>
                    <div class="records-empty">
                        No registrations saved yet. Submit the form on <a href="index.php">index.php</a> to see records here.
                    </div>
                <?php else: ?>
                    <?php foreach ($records as $index => $row): ?>
                        <details class="record-card" <?php echo $index === 0 ? 'open' : ''; ?>>
                            <summary class="record-summary">
                                <div class="record-summary-main">
                                    <span class="record-ref"><?php echo esc($row['ref_id']); ?></span>
                                    <strong><?php echo esc($row['name']); ?></strong>
                                    <span><?php echo esc($row['usn']); ?> &bull; <?php echo esc($row['course']); ?> (<?php echo esc($row['semester']); ?> Sem)</span>
                                    <span class="record-meta"><?php echo esc($row['created_at']); ?></span>
                                </div>
                                <span class="record-toggle-hint">Full Details</span>
                            </summary>

                            <div class="record-details-body">
                                <div class="record-group-title">01. Personal Information</div>
                                <div class="summary-grid">
                                    <div class="summary-item"><span class="summary-label">Full Name</span><span class="summary-value"><?php echo esc($row['name']); ?></span></div>
                                    <div class="summary-item"><span class="summary-label">Date of Birth</span><span class="summary-value"><?php echo esc($row['dob']); ?></span></div>
                                    <div class="summary-item"><span class="summary-label">Gender</span><span class="summary-value"><?php echo esc($row['gender']); ?></span></div>
                                    <div class="summary-item"><span class="summary-label">Blood Group</span><span class="summary-value"><?php echo esc($row['blood_group']); ?></span></div>
                                    <div class="summary-item"><span class="summary-label">Nationality</span><span class="summary-value"><?php echo esc($row['nationality']); ?></span></div>
                                    <div class="summary-item"><span class="summary-label">Admission Category</span><span class="summary-value"><?php echo esc($row['category']); ?></span></div>
                                </div>

                                <div class="record-group-title">02. Academic Details</div>
                                <div class="summary-grid">
                                    <div class="summary-item"><span class="summary-label">USN</span><span class="summary-value"><?php echo esc($row['usn']); ?></span></div>
                                    <div class="summary-item"><span class="summary-label">Admission Type</span><span class="summary-value"><?php echo esc($row['admission_type']); ?></span></div>
                                    <div class="summary-item"><span class="summary-label">Course</span><span class="summary-value"><?php echo esc($row['course']); ?></span></div>
                                    <div class="summary-item"><span class="summary-label">Current Semester</span><span class="summary-value"><?php echo esc($row['semester']); ?> Semester</span></div>
                                    <div class="summary-item"><span class="summary-label">Academic Batch</span><span class="summary-value"><?php echo esc($row['academic_year']); ?></span></div>
                                    <div class="summary-item"><span class="summary-label">Previous Qualification</span><span class="summary-value"><?php echo esc($row['prev_percentage']); ?>%</span></div>
                                </div>

                                <div class="record-group-title">03. Contact &amp; Address Details</div>
                                <div class="summary-grid">
                                    <div class="summary-item"><span class="summary-label">Email Address</span><span class="summary-value"><?php echo esc($row['email']); ?></span></div>
                                    <div class="summary-item"><span class="summary-label">Mobile Number</span><span class="summary-value"><?php echo esc($row['mobile']); ?></span></div>
                                    <div class="summary-item"><span class="summary-label">State / UT</span><span class="summary-value"><?php echo esc($row['state']); ?></span></div>
                                    <div class="summary-item"><span class="summary-label">PIN Code</span><span class="summary-value"><?php echo esc($row['pincode']); ?></span></div>
                                    <div class="summary-item full-width"><span class="summary-label">Residential Address</span><span class="summary-value"><?php echo nl2br(esc($row['address'])); ?></span></div>
                                </div>

                                <div class="record-group-title">04. Parent / Guardian Details</div>
                                <div class="summary-grid">
                                    <div class="summary-item"><span class="summary-label">Guardian Name</span><span class="summary-value"><?php echo esc($row['guardian_name']); ?></span></div>
                                    <div class="summary-item"><span class="summary-label">Relationship</span><span class="summary-value"><?php echo esc($row['guardian_relation']); ?></span></div>
                                    <div class="summary-item"><span class="summary-label">Guardian Mobile</span><span class="summary-value"><?php echo esc($row['guardian_mobile']); ?></span></div>
                                    <div class="summary-item"><span class="summary-label">Occupation</span><span class="summary-value"><?php echo $row['guardian_occupation'] !== '' ? esc($row['guardian_occupation']) : 'Not Provided'; ?></span></div>
                                </div>
                            </div>
                        </details>
                    <?php endforeach; ?>
                <?php endif; ?>
            </section>
        <?php endif; ?>

        <div class="form-actions">
            <button type="button" class="btn btn-primary" onclick="window.location.href='index.php'">
                New Registration
            </button>
        </div>
    </main>
</div>

</body>
</html>
