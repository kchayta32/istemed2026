<?php
// Get any passed data
$formData = $formData ?? [];
?>

<!-- Logo Banner -->
<div class="logo-banner">
    <img src="assets/images/banner.jpg" alt="Partner Logos">
</div>

<!-- Header -->
<header class="main-header">
    <div class="container">
        <div class="logo">
            <h1>Youth Innovation Project #3</h1>
            <span>AIoT for Future Innovation</span>
        </div>
        <a href="https://istem-ed2026.ssru.ac.th/" class="header-logo-link" title="iSTEM-Ed 2026">
            <img src="assets/images/banner.jpg" alt="iSTEM-Ed 2026" class="header-logo-icon" style="height: 40px;">
        </a>
    </div>
</header>

<!-- Hero Section -->
<section class="hero-section">
    <div class="container">
        <div class="hero-content">
            <div class="event-badge">iSTEM-Ed 2026 Special Event</div>
            <h2>เวทีโชว์ไอเดียสุดล้ำ<br>สำหรับเยาวชนที่อยากสร้างนวัตกรรม</h2>
            <p>เปลี่ยนโลกด้วย AI และ IoT ร่วมส่งผลงานนวัตกรรมเข้าร่วมแข่งขัน</p>
            <div class="event-meta">
                <span class="meta-item">📅 วันงาน: 15 กรกฎาคม 2569</span>
                <span class="meta-item">📍 The Empress Hotel, เชียงใหม่</span>
            </div>
        </div>
    </div>
</section>

<!-- Timeline Section -->
<section class="timeline-section">
    <div class="container">
        <h2 class="section-title">ขั้นตอนการสมัคร</h2>

        <div class="timeline">
            <!-- Phase 1: Active -->
            <div class="timeline-item active" id="phase1">
                <div class="timeline-marker">
                    <span class="phase-number">1</span>
                </div>
                <div class="timeline-content">
                    <div class="phase-header">
                        <h3>ลงทะเบียนทีม</h3>
                        <span class="phase-date">10 - 31 มกราคม 2569</span>
                        <?php if ($isOpen): ?>
                            <span class="phase-status status-open">เปิดรับสมัคร</span>
                        <?php else: ?>
                            <span class="phase-status status-closed">ปิดรับสมัครแล้ว</span>
                        <?php endif; ?>
                    </div>
                    <div class="phase-details">
                        <ul class="phase-info">
                            <li>✓ ไม่เสียค่าสมัคร</li>
                            <li>✓ นักเรียนระดับประถม-มัธยมศึกษา</li>
                            <li>✓ ทีมละ 2-3 คน</li>
                            <li>✓ มีพื้นฐาน STEM, Coding หรือ IoT</li>
                        </ul>
                        <p class="phase-note">⚠️ ทีมที่ผ่านการคัดเลือกเข้ารอบ 16 ทีมสุดท้าย ต้องเสียค่าสมัครคนละ
                            <strong>2,000 บาท</strong> และนำเสนอผลงานในวันที่ 15 ก.ค. 2569
                        </p>
                    </div>

                    <?php if (isset($error)): ?>
                        <div class="alert alert-error">
                            <strong>⚠️ เกิดข้อผิดพลาด:</strong><br>
                            <?= $error ?>
                        </div>
                    <?php endif; ?>

                    <?php if (!$isOpen): ?>
                        <div class="closed-message"
                            style="padding: 20px; background: #fef2f2; border-radius: 12px; margin-top: 20px;">
                            <span style="color: #ef4444; font-size: 1.1rem;">⛔ ปิดรับสมัครแล้ว ตั้งแต่วันที่ 1 กุมภาพันธ์
                                2569</span>
                        </div>
                    <?php else: ?>

                        <!-- Registration Form -->
                        <form action="index.php?page=submit" method="POST" class="phase-form" id="registrationForm">
                            <div class="form-grid">
                                <div class="form-group">
                                    <label for="teamName">ชื่อทีม <span class="required">*</span></label>
                                    <input type="text" id="teamName" name="teamName" placeholder="เช่น Team Innovation"
                                        value="<?= $formData['teamName'] ?? '' ?>" required>
                                </div>
                                <div class="form-group">
                                    <label for="memberCount">จำนวนสมาชิก <span class="required">*</span></label>
                                    <select id="memberCount" name="memberCount" required>
                                        <option value="">เลือกจำนวน</option>
                                        <option value="2" <?= ($formData['memberCount'] ?? '') === '2' ? 'selected' : '' ?>>2
                                            คน</option>
                                        <option value="3" <?= ($formData['memberCount'] ?? '') === '3' ? 'selected' : '' ?>>3
                                            คน</option>
                                    </select>
                                </div>
                                <div class="form-group full-width">
                                    <label for="school">ชื่อโรงเรียน <span class="required">*</span></label>
                                    <input type="text" id="school" name="school" placeholder="ชื่อเต็มของโรงเรียน"
                                        value="<?= $formData['school'] ?? '' ?>" required>
                                </div>
                            </div>

                            <!-- สมาชิกคนที่ 1 (หัวหน้าทีม) -->
                            <div class="members-section">
                                <h4>👤 สมาชิกคนที่ 1 (หัวหน้าทีม)</h4>
                                <div class="form-grid">
                                    <div class="form-group full-width">
                                        <label for="member1Name">ชื่อ-นามสกุล <span class="required">*</span></label>
                                        <input type="text" id="member1Name" name="member1Name" placeholder="ชื่อ-นามสกุล"
                                            value="<?= $formData['member1Name'] ?? '' ?>" required>
                                    </div>
                                    <div class="form-group">
                                        <label for="member1Phone">เบอร์โทร <span class="required">*</span></label>
                                        <input type="tel" id="member1Phone" name="member1Phone" placeholder="08x-xxx-xxxx"
                                            value="<?= $formData['member1Phone'] ?? '' ?>" required>
                                    </div>
                                    <div class="form-group">
                                        <label for="member1Email">E-mail <span class="required">*</span></label>
                                        <input type="email" id="member1Email" name="member1Email"
                                            placeholder="email@example.com" value="<?= $formData['member1Email'] ?? '' ?>"
                                            required>
                                    </div>
                                    <div class="form-group">
                                        <label for="member1Line">LINE ID <span class="required">*</span></label>
                                        <input type="text" id="member1Line" name="member1Line" placeholder="LINE ID"
                                            value="<?= $formData['member1Line'] ?? '' ?>" required>
                                    </div>
                                    <div class="form-group">
                                        <label for="member1Grade">ระดับชั้น <span class="required">*</span></label>
                                        <select id="member1Grade" name="member1Grade" required>
                                            <option value="">เลือกระดับชั้น</option>
                                            <option value="ป.4" <?= ($formData['member1Grade'] ?? '') === 'ป.4' ? 'selected' : '' ?>>ประถมศึกษาปีที่ 4</option>
                                            <option value="ป.5" <?= ($formData['member1Grade'] ?? '') === 'ป.5' ? 'selected' : '' ?>>ประถมศึกษาปีที่ 5</option>
                                            <option value="ป.6" <?= ($formData['member1Grade'] ?? '') === 'ป.6' ? 'selected' : '' ?>>ประถมศึกษาปีที่ 6</option>
                                            <option value="ม.1" <?= ($formData['member1Grade'] ?? '') === 'ม.1' ? 'selected' : '' ?>>มัธยมศึกษาปีที่ 1</option>
                                            <option value="ม.2" <?= ($formData['member1Grade'] ?? '') === 'ม.2' ? 'selected' : '' ?>>มัธยมศึกษาปีที่ 2</option>
                                            <option value="ม.3" <?= ($formData['member1Grade'] ?? '') === 'ม.3' ? 'selected' : '' ?>>มัธยมศึกษาปีที่ 3</option>
                                            <option value="ม.4" <?= ($formData['member1Grade'] ?? '') === 'ม.4' ? 'selected' : '' ?>>มัธยมศึกษาปีที่ 4</option>
                                            <option value="ม.5" <?= ($formData['member1Grade'] ?? '') === 'ม.5' ? 'selected' : '' ?>>มัธยมศึกษาปีที่ 5</option>
                                            <option value="ม.6" <?= ($formData['member1Grade'] ?? '') === 'ม.6' ? 'selected' : '' ?>>มัธยมศึกษาปีที่ 6</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <!-- สมาชิกคนที่ 2 -->
                            <div class="members-section">
                                <h4>👤 สมาชิกคนที่ 2</h4>
                                <div class="form-grid">
                                    <div class="form-group full-width">
                                        <label for="member2Name">ชื่อ-นามสกุล <span class="required">*</span></label>
                                        <input type="text" id="member2Name" name="member2Name" placeholder="ชื่อ-นามสกุล"
                                            value="<?= $formData['member2Name'] ?? '' ?>" required>
                                    </div>
                                    <div class="form-group">
                                        <label for="member2Phone">เบอร์โทร <span class="required">*</span></label>
                                        <input type="tel" id="member2Phone" name="member2Phone" placeholder="08x-xxx-xxxx"
                                            value="<?= $formData['member2Phone'] ?? '' ?>" required>
                                    </div>
                                    <div class="form-group">
                                        <label for="member2Email">E-mail <span class="required">*</span></label>
                                        <input type="email" id="member2Email" name="member2Email"
                                            placeholder="email@example.com" value="<?= $formData['member2Email'] ?? '' ?>"
                                            required>
                                    </div>
                                    <div class="form-group">
                                        <label for="member2Line">LINE ID <span class="required">*</span></label>
                                        <input type="text" id="member2Line" name="member2Line" placeholder="LINE ID"
                                            value="<?= $formData['member2Line'] ?? '' ?>" required>
                                    </div>
                                    <div class="form-group">
                                        <label for="member2Grade">ระดับชั้น <span class="required">*</span></label>
                                        <select id="member2Grade" name="member2Grade" required>
                                            <option value="">เลือกระดับชั้น</option>
                                            <option value="ป.4" <?= ($formData['member2Grade'] ?? '') === 'ป.4' ? 'selected' : '' ?>>ประถมศึกษาปีที่ 4</option>
                                            <option value="ป.5" <?= ($formData['member2Grade'] ?? '') === 'ป.5' ? 'selected' : '' ?>>ประถมศึกษาปีที่ 5</option>
                                            <option value="ป.6" <?= ($formData['member2Grade'] ?? '') === 'ป.6' ? 'selected' : '' ?>>ประถมศึกษาปีที่ 6</option>
                                            <option value="ม.1" <?= ($formData['member2Grade'] ?? '') === 'ม.1' ? 'selected' : '' ?>>มัธยมศึกษาปีที่ 1</option>
                                            <option value="ม.2" <?= ($formData['member2Grade'] ?? '') === 'ม.2' ? 'selected' : '' ?>>มัธยมศึกษาปีที่ 2</option>
                                            <option value="ม.3" <?= ($formData['member2Grade'] ?? '') === 'ม.3' ? 'selected' : '' ?>>มัธยมศึกษาปีที่ 3</option>
                                            <option value="ม.4" <?= ($formData['member2Grade'] ?? '') === 'ม.4' ? 'selected' : '' ?>>มัธยมศึกษาปีที่ 4</option>
                                            <option value="ม.5" <?= ($formData['member2Grade'] ?? '') === 'ม.5' ? 'selected' : '' ?>>มัธยมศึกษาปีที่ 5</option>
                                            <option value="ม.6" <?= ($formData['member2Grade'] ?? '') === 'ม.6' ? 'selected' : '' ?>>มัธยมศึกษาปีที่ 6</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <!-- สมาชิกคนที่ 3 -->
                            <div class="members-section" id="member3Section">
                                <h4>👤 สมาชิกคนที่ 3 <span class="optional">(ถ้ามี)</span></h4>
                                <div class="form-grid">
                                    <div class="form-group full-width">
                                        <label for="member3Name">ชื่อ-นามสกุล</label>
                                        <input type="text" id="member3Name" name="member3Name" placeholder="ชื่อ-นามสกุล"
                                            value="<?= $formData['member3Name'] ?? '' ?>">
                                    </div>
                                    <div class="form-group">
                                        <label for="member3Phone">เบอร์โทร</label>
                                        <input type="tel" id="member3Phone" name="member3Phone" placeholder="08x-xxx-xxxx"
                                            value="<?= $formData['member3Phone'] ?? '' ?>">
                                    </div>
                                    <div class="form-group">
                                        <label for="member3Email">E-mail</label>
                                        <input type="email" id="member3Email" name="member3Email"
                                            placeholder="email@example.com" value="<?= $formData['member3Email'] ?? '' ?>">
                                    </div>
                                    <div class="form-group">
                                        <label for="member3Line">LINE ID</label>
                                        <input type="text" id="member3Line" name="member3Line" placeholder="LINE ID"
                                            value="<?= $formData['member3Line'] ?? '' ?>">
                                    </div>
                                    <div class="form-group">
                                        <label for="member3Grade">ระดับชั้น</label>
                                        <select id="member3Grade" name="member3Grade">
                                            <option value="">เลือกระดับชั้น</option>
                                            <option value="ป.4" <?= ($formData['member3Grade'] ?? '') === 'ป.4' ? 'selected' : '' ?>>ประถมศึกษาปีที่ 4</option>
                                            <option value="ป.5" <?= ($formData['member3Grade'] ?? '') === 'ป.5' ? 'selected' : '' ?>>ประถมศึกษาปีที่ 5</option>
                                            <option value="ป.6" <?= ($formData['member3Grade'] ?? '') === 'ป.6' ? 'selected' : '' ?>>ประถมศึกษาปีที่ 6</option>
                                            <option value="ม.1" <?= ($formData['member3Grade'] ?? '') === 'ม.1' ? 'selected' : '' ?>>มัธยมศึกษาปีที่ 1</option>
                                            <option value="ม.2" <?= ($formData['member3Grade'] ?? '') === 'ม.2' ? 'selected' : '' ?>>มัธยมศึกษาปีที่ 2</option>
                                            <option value="ม.3" <?= ($formData['member3Grade'] ?? '') === 'ม.3' ? 'selected' : '' ?>>มัธยมศึกษาปีที่ 3</option>
                                            <option value="ม.4" <?= ($formData['member3Grade'] ?? '') === 'ม.4' ? 'selected' : '' ?>>มัธยมศึกษาปีที่ 4</option>
                                            <option value="ม.5" <?= ($formData['member3Grade'] ?? '') === 'ม.5' ? 'selected' : '' ?>>มัธยมศึกษาปีที่ 5</option>
                                            <option value="ม.6" <?= ($formData['member3Grade'] ?? '') === 'ม.6' ? 'selected' : '' ?>>มัธยมศึกษาปีที่ 6</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <!-- ข้อมูลคุณครูที่ปรึกษา -->
                            <div class="members-section advisor-section">
                                <h4>👨‍🏫 ข้อมูลคุณครูที่ปรึกษา</h4>
                                <div class="form-grid">
                                    <div class="form-group full-width">
                                        <label for="advisorName">ชื่อ-นามสกุลคุณครู <span class="required">*</span></label>
                                        <input type="text" id="advisorName" name="advisorName"
                                            placeholder="ชื่อ-นามสกุลคุณครูที่ปรึกษา"
                                            value="<?= $formData['advisorName'] ?? '' ?>" required>
                                    </div>
                                    <div class="form-group">
                                        <label for="advisorPhone">เบอร์โทรคุณครู <span class="required">*</span></label>
                                        <input type="tel" id="advisorPhone" name="advisorPhone" placeholder="08x-xxx-xxxx"
                                            value="<?= $formData['advisorPhone'] ?? '' ?>" required>
                                    </div>
                                    <div class="form-group">
                                        <label for="advisorEmail">E-mail คุณครู <span class="required">*</span></label>
                                        <input type="email" id="advisorEmail" name="advisorEmail"
                                            placeholder="email@example.com" value="<?= $formData['advisorEmail'] ?? '' ?>"
                                            required>
                                    </div>
                                    <div class="form-group full-width">
                                        <label for="advisorLine">LINE ID คุณครู <span
                                                class="optional">(ถ้ามี)</span></label>
                                        <input type="text" id="advisorLine" name="advisorLine" placeholder="LINE ID"
                                            value="<?= $formData['advisorLine'] ?? '' ?>">
                                    </div>
                                </div>
                            </div>

                            <!-- เงื่อนไขการเข้าร่วมงาน -->
                            <div class="members-section event-condition-section">
                                <h4>📋 เงื่อนไขการเข้าร่วมงาน</h4>
                                <div class="form-group">
                                    <label>🏨 สนใจเข้าร่วมงานรอบชิงชนะเลิศที่เชียงใหม่หรือไม่?</label>
                                    <div class="radio-group">
                                        <label class="radio-option">
                                            <input type="radio" name="joinEvent" value="yes" <?= ($formData['joinEvent'] ?? '') === 'yes' ? 'checked' : '' ?> required>
                                            <span>สนใจ - จะเข้าร่วมงานที่เชียงใหม่</span>
                                        </label>
                                        <label class="radio-option">
                                            <input type="radio" name="joinEvent" value="online" <?= ($formData['joinEvent'] ?? '') === 'online' ? 'checked' : '' ?>>
                                            <span>สนใจ - แต่ขอนำเสนอออนไลน์</span>
                                        </label>
                                        <label class="radio-option">
                                            <input type="radio" name="joinEvent" value="no" <?= ($formData['joinEvent'] ?? '') === 'no' ? 'checked' : '' ?>>
                                            <span>ยังไม่แน่ใจ</span>
                                        </label>
                                    </div>
                                </div>
                            </div>

                            <button type="submit" class="btn-register">
                                <span class="btn-text">ลงทะเบียนทีม</span>
                                <span class="btn-icon">→</span>
                            </button>
                        </form>

                    <?php endif; ?>
                </div>
            </div>

            <!-- Phase 2: Locked -->
            <div class="timeline-item locked" id="phase2">
                <div class="timeline-marker">
                    <span class="phase-number">2</span>
                </div>
                <div class="timeline-content">
                    <div class="phase-header">
                        <h3>ส่งผลงาน</h3>
                        <span class="phase-date">1 - 5 เมษายน 2569</span>
                        <span class="phase-status status-locked">🔒 ยังไม่เปิด</span>
                    </div>
                    <div class="phase-details">
                        <ul class="phase-info muted">
                            <li>📝 ระบุรายละเอียดของโครงงาน</li>
                            <li>🎬 แนบคลิปสั้น 2-3 นาที (Google Drive เท่านั้น)</li>
                            <li>📤 ส่งผ่านระบบเว็บไซต์</li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Phase 3: Locked -->
            <div class="timeline-item locked" id="phase3">
                <div class="timeline-marker">
                    <span class="phase-number">3</span>
                </div>
                <div class="timeline-content">
                    <div class="phase-header">
                        <h3>รอบคัดเลือก</h3>
                        <span class="phase-date">20 - 30 เมษายน 2569</span>
                        <span class="phase-status status-locked">🔒 ยังไม่เปิด</span>
                    </div>
                    <div class="phase-details">
                        <ul class="phase-info muted">
                            <li>📋 กรอกข้อมูลเพิ่มเติมตามโจทย์</li>
                            <li>💡 ตอบคำถาม: หลักการทำงาน, วิธีการ</li>
                            <li>🎨 ความคิดสร้างสรรค์</li>
                            <li>🌍 Impact ของโครงงานในการนำไปใช้ประโยชน์</li>
                            <li>🌐 ตอบเป็นภาษาไทยหรืออังกฤษก็ได้</li>
                        </ul>
                        <p class="phase-note muted">👨‍⚖️ กรรมการตัดสินจากทีมเทคนิค + สมาคม</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Benefits Section -->
<section class="benefits-section">
    <div class="container">
        <h2 class="section-title">สิ่งที่จะได้รับ</h2>
        <div class="benefits-grid">
            <div class="benefit-card">
                <div class="benefit-icon">🤖</div>
                <h4>ทักษะ AIoT</h4>
                <p>และการเขียนบทความ</p>
            </div>
            <div class="benefit-card">
                <div class="benefit-icon">🎤</div>
                <h4>ฝึกนำเสนอ</h4>
                <p>ภาษาอังกฤษ</p>
            </div>
            <div class="benefit-card">
                <div class="benefit-icon">👨‍🏫</div>
                <h4>Mentorship</h4>
                <p>จากผู้เชี่ยวชาญ</p>
            </div>
            <div class="benefit-card">
                <div class="benefit-icon">📜</div>
                <h4>เกียรติบัตร</h4>
                <p>จากสมาคม</p>
            </div>
        </div>
    </div>
</section>

<!-- Footer -->
<footer class="site-footer"
    style="background: rgba(10, 22, 40, 0.95); color: white; padding: 40px 0; text-align: center;">
    <div class="container">
        <h3 style="font-size: 1.2rem; margin-bottom: 10px;">Youth Innovation Project #3 | AIoT for Future Innovation
        </h3>
        <p style="opacity: 0.8; margin-bottom: 15px;">ภายใต้ The 11th International STEM Education Conference 2026</p>
        <p style="opacity: 0.7;">📞 +66 2160 1438 | 📧 istemed2026@ssru.ac.th</p>
        <p style="opacity: 0.5; margin-top: 20px; font-size: 0.9rem;">© 2026 iSTEM-Ed EEAAT CE-EITSSRU. All Rights
            Reserved.</p>
    </div>
</footer>

<style>
    /* Additional styles for radio options */
    .radio-group {
        display: flex;
        flex-direction: column;
        gap: 12px;
        margin-top: 10px;
    }

    .radio-option {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 12px 16px;
        background: rgba(255, 255, 255, 0.05);
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 10px;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .radio-option:hover {
        background: rgba(236, 72, 153, 0.1);
        border-color: rgba(236, 72, 153, 0.3);
    }

    .radio-option input[type="radio"] {
        width: 18px;
        height: 18px;
        accent-color: #ec4899;
    }

    .event-condition-section {
        background: linear-gradient(135deg, rgba(236, 72, 153, 0.1), rgba(139, 92, 246, 0.1));
        border: 1px solid rgba(236, 72, 153, 0.2);
    }

    /* Benefits Section */
    .benefits-section {
        padding: 60px 0;
        background: linear-gradient(180deg, #0d1f42 0%, #1a237e 100%);
    }

    .benefits-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 24px;
    }

    .benefit-card {
        background: rgba(255, 255, 255, 0.08);
        border-radius: 16px;
        padding: 30px 20px;
        text-align: center;
        color: white;
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.1);
        transition: all 0.3s ease;
    }

    .benefit-card:hover {
        transform: translateY(-5px);
        background: rgba(236, 72, 153, 0.15);
    }

    .benefit-icon {
        font-size: 2.5rem;
        margin-bottom: 15px;
    }

    .benefit-card h4 {
        font-size: 1.1rem;
        margin-bottom: 5px;
    }

    .benefit-card p {
        opacity: 0.8;
        font-size: 0.9rem;
    }
</style>