<?php
// Get any passed data
$formData = $formData ?? [];
?>

<!-- Hero Section -->
<section class="hero hero-mini">
    <div class="hero-bg"></div>
    <div class="container">
        <div class="hero-content">
            <span class="badge">Paper Submission</span>
            <h1 class="hero-title">Author Registration</h1>
            <p class="hero-subtitle">Submit your research paper to iSTEM-Ed 2026</p>
        </div>
    </div>
</section>

<!-- Author Registration Form -->
<section class="form-section">
    <div class="container">
        <div class="form-container">
            <?php if (isset($error)): ?>
                <div class="alert alert-error">
                    <strong>⚠️ Error:</strong><br>
                    <?= $error ?>
                </div>
            <?php endif; ?>

            <form action="index.php?page=author-submit" method="POST" class="author-form" id="authorForm">
                <!-- Paper Information -->
                <div class="form-section-group">
                    <h3 class="form-group-title">
                        <span class="icon">📄</span>
                        Paper Information
                    </h3>

                    <div class="form-group">
                        <label for="paperTitle">Paper Title <span class="required">*</span></label>
                        <input type="text" id="paperTitle" name="paperTitle"
                            value="<?= $formData['paperTitle'] ?? '' ?>" placeholder="Enter your paper title" required>
                    </div>

                    <div class="form-group">
                        <label for="abstract">Abstract <span class="required">*</span></label>
                        <textarea id="abstract" name="abstract" rows="5"
                            placeholder="Enter abstract (approximately 150 words)"
                            required><?= $formData['abstract'] ?? '' ?></textarea>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="keywords">Keywords</label>
                            <input type="text" id="keywords" name="keywords" value="<?= $formData['keywords'] ?? '' ?>"
                                placeholder="keyword1, keyword2, keyword3">
                        </div>

                        <div class="form-group">
                            <label for="topic">Topic <span class="required">*</span></label>
                            <select id="topic" name="topic" required>
                                <option value="">Select Topic</option>
                                <option value="1" <?= ($formData['topic'] ?? '') === '1' ? 'selected' : '' ?>>1.
                                    Technology-Enhanced STEM Teaching and Learning</option>
                                <option value="2" <?= ($formData['topic'] ?? '') === '2' ? 'selected' : '' ?>>2.
                                    Pedagogical Models and Applications</option>
                                <option value="3" <?= ($formData['topic'] ?? '') === '3' ? 'selected' : '' ?>>3. Skills
                                    Development for STEM Literacy</option>
                                <option value="4" <?= ($formData['topic'] ?? '') === '4' ? 'selected' : '' ?>>4.
                                    Curriculum Studies and Development</option>
                                <option value="5" <?= ($formData['topic'] ?? '') === '5' ? 'selected' : '' ?>>5. R&D of
                                    Modern Technology for Learning</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Corresponding Author -->
                <div class="form-section-group">
                    <h3 class="form-group-title">
                        <span class="icon">👤</span>
                        Corresponding Author
                    </h3>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="authorName">Full Name <span class="required">*</span></label>
                            <input type="text" id="authorName" name="authorName"
                                value="<?= $formData['authorName'] ?? '' ?>" placeholder="Dr. John Doe" required>
                        </div>

                        <div class="form-group">
                            <label for="authorEmail">Email <span class="required">*</span></label>
                            <input type="email" id="authorEmail" name="authorEmail"
                                value="<?= $formData['authorEmail'] ?? '' ?>" placeholder="email@university.edu"
                                required>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="authorPhone">Phone</label>
                            <input type="tel" id="authorPhone" name="authorPhone"
                                value="<?= $formData['authorPhone'] ?? '' ?>" placeholder="+66 xx xxxx xxxx">
                        </div>

                        <div class="form-group">
                            <label for="authorCountry">Country <span class="required">*</span></label>
                            <select id="authorCountry" name="authorCountry" required>
                                <option value="">Select Country</option>
                                <option value="Thailand" <?= ($formData['authorCountry'] ?? '') === 'Thailand' ? 'selected' : '' ?>>Thailand</option>
                                <option value="Vietnam" <?= ($formData['authorCountry'] ?? '') === 'Vietnam' ? 'selected' : '' ?>>Vietnam</option>
                                <option value="Laos" <?= ($formData['authorCountry'] ?? '') === 'Laos' ? 'selected' : '' ?>>Laos</option>
                                <option value="Malaysia" <?= ($formData['authorCountry'] ?? '') === 'Malaysia' ? 'selected' : '' ?>>Malaysia</option>
                                <option value="China" <?= ($formData['authorCountry'] ?? '') === 'China' ? 'selected' : '' ?>>China</option>
                                <option value="Japan" <?= ($formData['authorCountry'] ?? '') === 'Japan' ? 'selected' : '' ?>>Japan</option>
                                <option value="Taiwan" <?= ($formData['authorCountry'] ?? '') === 'Taiwan' ? 'selected' : '' ?>>Taiwan</option>
                                <option value="Hong Kong" <?= ($formData['authorCountry'] ?? '') === 'Hong Kong' ? 'selected' : '' ?>>Hong Kong</option>
                                <option value="Singapore" <?= ($formData['authorCountry'] ?? '') === 'Singapore' ? 'selected' : '' ?>>Singapore</option>
                                <option value="Netherlands" <?= ($formData['authorCountry'] ?? '') === 'Netherlands' ? 'selected' : '' ?>>Netherlands</option>
                                <option value="Switzerland" <?= ($formData['authorCountry'] ?? '') === 'Switzerland' ? 'selected' : '' ?>>Switzerland</option>
                                <option value="USA" <?= ($formData['authorCountry'] ?? '') === 'USA' ? 'selected' : '' ?>
                                    >USA</option>
                                <option value="Other" <?= ($formData['authorCountry'] ?? '') === 'Other' ? 'selected' : '' ?>>Other</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="authorAffiliation">Affiliation / University <span class="required">*</span></label>
                        <input type="text" id="authorAffiliation" name="authorAffiliation"
                            value="<?= $formData['authorAffiliation'] ?? '' ?>"
                            placeholder="University Name, Department" required>
                    </div>
                </div>

                <!-- Registration Type -->
                <div class="form-section-group">
                    <h3 class="form-group-title">
                        <span class="icon">💳</span>
                        Registration Type
                    </h3>

                    <div class="registration-options">
                        <label class="radio-card">
                            <input type="radio" name="registrationType" value="regular"
                                <?= ($formData['registrationType'] ?? '') === 'regular' ? 'checked' : '' ?> required>
                            <div class="radio-content">
                                <h4>Regular</h4>
                                <p class="price">12,000 THB / 420 USD</p>
                                <p class="note">Early-bird by June 12</p>
                            </div>
                        </label>

                        <label class="radio-card">
                            <input type="radio" name="registrationType" value="member" <?= ($formData['registrationType'] ?? '') === 'member' ? 'checked' : '' ?>>
                            <div class="radio-content">
                                <h4>IEEE/EEAAT Member</h4>
                                <p class="price">11,000 THB / 390 USD</p>
                                <p class="note">Member ID required</p>
                            </div>
                        </label>

                        <label class="radio-card">
                            <input type="radio" name="registrationType" value="student"
                                <?= ($formData['registrationType'] ?? '') === 'student' ? 'checked' : '' ?>>
                            <div class="radio-content">
                                <h4>Student</h4>
                                <p class="price">7,000 THB / 270 USD</p>
                                <p class="note">Student ID required</p>
                            </div>
                        </label>

                        <label class="radio-card">
                            <input type="radio" name="registrationType" value="participant"
                                <?= ($formData['registrationType'] ?? '') === 'participant' ? 'checked' : '' ?>>
                            <div class="radio-content">
                                <h4>Participant Only</h4>
                                <p class="price">5,000 THB / 210 USD</p>
                                <p class="note">No presentation</p>
                            </div>
                        </label>
                    </div>

                    <div class="form-row" id="memberIdGroup" style="display: none;">
                        <div class="form-group">
                            <label for="memberType">Member Type</label>
                            <select id="memberType" name="memberType">
                                <option value="">Select Type</option>
                                <option value="IEEE">IEEE Member</option>
                                <option value="EEAAT">EEAAT Member</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="memberId">Member ID</label>
                            <input type="text" id="memberId" name="memberId" value="<?= $formData['memberId'] ?? '' ?>"
                                placeholder="Enter Member ID">
                        </div>
                    </div>
                </div>

                <!-- Submit Button -->
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary btn-lg">
                        <span>Submit Registration</span>
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2">
                            <path d="M5 12h14M12 5l7 7-7 7" />
                        </svg>
                    </button>
                    <p class="form-note">
                        📋 Download templates:
                        <a href="https://docs.google.com/document/d/1E8sfZ435ZCtOmqAisrU3YNm42dVoBkPb/edit"
                            target="_blank">Abstract Template</a> |
                        <a href="https://www.ieee.org/conferences/publishing/templates" target="_blank">IEEE Fulltext
                            Template</a>
                    </p>
                </div>
            </form>
        </div>
    </div>
</section>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const registrationRadios = document.querySelectorAll('input[name="registrationType"]');
        const memberIdGroup = document.getElementById('memberIdGroup');

        registrationRadios.forEach(radio => {
            radio.addEventListener('change', function () {
                if (this.value === 'member') {
                    memberIdGroup.style.display = 'flex';
                } else {
                    memberIdGroup.style.display = 'none';
                }
            });
        });

        // Check initial state
        const checked = document.querySelector('input[name="registrationType"]:checked');
        if (checked && checked.value === 'member') {
            memberIdGroup.style.display = 'flex';
        }
    });
</script>