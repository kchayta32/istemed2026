<?php
// Get registered team data
$team = $_SESSION['registered_team'] ?? null;

// Clear session data
unset($_SESSION['registration_success'], $_SESSION['registered_team']);

if (!$team) {
    redirect('index.php');
}
?>

<!-- Success Section -->
<section class="hero-section" style="padding: 50px 0;">
    <div class="container">
        <div class="hero-content">
            <div style="font-size: 4rem; margin-bottom: 20px; animation: bounce 1s infinite;">🎉</div>
            <h2>ลงทะเบียนสำเร็จ!</h2>
            <p>ขอบคุณที่ลงทะเบียนเข้าร่วมโครงการ Youth Innovation Project #3</p>
        </div>
    </div>
</section>

<section class="timeline-section" style="padding: 40px 0;">
    <div class="container" style="max-width: 600px;">
        <!-- Team Summary -->
        <div class="success-card">
            <div class="team-summary">
                <h3 style="color: var(--primary-blue); margin-bottom: 16px;">📋 ข้อมูลทีมของคุณ</h3>
                <p><strong>👥 ชื่อทีม:</strong>
                    <?= htmlspecialchars($team['teamName']) ?>
                </p>
                <p><strong>🏫 โรงเรียน:</strong>
                    <?= htmlspecialchars($team['school']) ?>
                </p>
                <p><strong>📚 ระดับชั้น:</strong>
                    <?= htmlspecialchars($team['grade']) ?>
                </p>
                <p><strong>👤 จำนวนสมาชิก:</strong>
                    <?= htmlspecialchars($team['memberCount']) ?> คน
                </p>

                <hr style="margin: 16px 0; border: none; border-top: 1px dashed #e2e8f0;">

                <p><strong>สมาชิกในทีม:</strong></p>
                <ol style="margin: 8px 0 0 20px;">
                    <li>
                        <?= htmlspecialchars($team['member1Name']) ?> (หัวหน้าทีม)
                    </li>
                    <li>
                        <?= htmlspecialchars($team['member2Name']) ?>
                    </li>
                    <?php if (!empty($team['member3Name'])): ?>
                        <li>
                            <?= htmlspecialchars($team['member3Name']) ?>
                        </li>
                    <?php endif; ?>
                </ol>

                <hr style="margin: 16px 0; border: none; border-top: 1px dashed #e2e8f0;">

                <p><strong>👨‍🏫 ครูที่ปรึกษา:</strong>
                    <?= htmlspecialchars($team['advisorName']) ?>
                </p>
            </div>
        </div>

        <!-- QR Code Section -->
        <div class="qr-section" style="margin-top: 30px;">
            <h4>📲 สแกน QR Code เพื่อเข้ากลุ่ม LINE</h4>
            <p class="qr-instruction">กรุณาสแกน QR Code ด้านล่างเพื่อเข้าร่วมกลุ่ม LINE
                สำหรับติดตามข่าวสารและประกาศต่างๆ</p>
            <img src="assets/images/line-qr.png" alt="LINE Group QR Code" class="qr-image">
        </div>

        <!-- Back Button -->
        <div style="text-align: center; margin-top: 30px;">
            <a href="index.php" class="btn-register"
                style="display: inline-flex; text-decoration: none; width: auto; padding: 16px 40px;">
                <span class="btn-text">กลับหน้าหลัก</span>
                <span class="btn-icon">←</span>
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
    }

    .success-card .team-summary {
        padding: 24px;
        line-height: 1.8;
    }

    .success-card p {
        margin: 8px 0;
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