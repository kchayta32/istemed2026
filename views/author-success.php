<?php
// Get author data
$author = $_SESSION['author_data'] ?? null;

// Clear session data
unset($_SESSION['author_success'], $_SESSION['author_data']);

if (!$author) {
    redirect('index.php?page=author');
}
?>

<!-- Success Section -->
<section class="hero hero-mini">
    <div class="hero-bg"></div>
    <div class="container">
        <div class="hero-content">
            <div style="font-size: 4rem; margin-bottom: 20px; animation: bounce 1s infinite;">🎉</div>
            <h1 class="hero-title">Submission Received!</h1>
            <p class="hero-subtitle">Thank you for submitting to iSTEM-Ed 2026</p>
        </div>
    </div>
</section>

<section class="form-section" style="padding: 40px 0;">
    <div class="container" style="max-width: 700px;">
        <!-- Submission Summary -->
        <div class="success-card">
            <div class="card-header">
                <h3>📄 Submission Summary</h3>
            </div>
            <div class="card-body">
                <div class="summary-item">
                    <strong>Paper Title:</strong>
                    <p>
                        <?= htmlspecialchars($author['paperTitle']) ?>
                    </p>
                </div>
                <div class="summary-item">
                    <strong>Topic:</strong>
                    <p>Track
                        <?= htmlspecialchars($author['topic']) ?>
                    </p>
                </div>
                <hr>
                <div class="summary-item">
                    <strong>Corresponding Author:</strong>
                    <p>
                        <?= htmlspecialchars($author['authorName']) ?>
                    </p>
                </div>
                <div class="summary-item">
                    <strong>Email:</strong>
                    <p>
                        <?= htmlspecialchars($author['authorEmail']) ?>
                    </p>
                </div>
                <div class="summary-item">
                    <strong>Affiliation:</strong>
                    <p>
                        <?= htmlspecialchars($author['authorAffiliation']) ?>
                    </p>
                </div>
                <hr>
                <div class="summary-item">
                    <strong>Registration Type:</strong>
                    <p>
                        <?= ucfirst(htmlspecialchars($author['registrationType'])) ?>
                    </p>
                </div>
            </div>
        </div>

        <!-- Next Steps -->
        <div class="next-steps">
            <h4>📋 Next Steps</h4>
            <ol>
                <li>Upload your full paper via the EEAAT submission system</li>
                <li>Wait for acceptance notification by <strong>May 8, 2026</strong></li>
                <li>Submit camera-ready version by <strong>June 12, 2026</strong></li>
                <li>Complete payment for registration</li>
            </ol>
        </div>

        <!-- Action Buttons -->
        <div class="action-buttons">
            <a href="https://eeaat-conf.com/conferences/conference.php?coid=47" target="_blank"
                class="btn btn-primary btn-lg">
                Go to Paper Submission System
            </a>
            <a href="index.php" class="btn btn-outline btn-lg">
                Back to Homepage
            </a>
        </div>
    </div>
</section>

<style>
    .success-card {
        background: white;
        border-radius: 16px;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
        overflow: hidden;
        margin-bottom: 30px;
    }

    .success-card .card-header {
        background: linear-gradient(135deg, #1a237e 0%, #3949ab 100%);
        color: white;
        padding: 20px 24px;
    }

    .success-card .card-header h3 {
        margin: 0;
        font-size: 1.25rem;
    }

    .success-card .card-body {
        padding: 24px;
    }

    .summary-item {
        margin-bottom: 12px;
    }

    .summary-item strong {
        color: #64748b;
        font-size: 0.875rem;
        display: block;
        margin-bottom: 4px;
    }

    .summary-item p {
        margin: 0;
        color: #1e293b;
        font-size: 1rem;
    }

    .success-card hr {
        border: none;
        border-top: 1px dashed #e2e8f0;
        margin: 16px 0;
    }

    .next-steps {
        background: #f0f4ff;
        border-radius: 12px;
        padding: 24px;
        margin-bottom: 30px;
    }

    .next-steps h4 {
        color: #1a237e;
        margin-bottom: 16px;
    }

    .next-steps ol {
        margin: 0;
        padding-left: 20px;
    }

    .next-steps li {
        margin-bottom: 8px;
        color: #334155;
    }

    .action-buttons {
        display: flex;
        flex-direction: column;
        gap: 12px;
        text-align: center;
    }

    @keyframes bounce {

        0%,
        100% {
            transform: translateY(0);
        }

        50% {
            transform: translateY(-15px);
        }
    }
</style>