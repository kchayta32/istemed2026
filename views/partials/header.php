<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php if ($page === 'home'): ?>
        <title>iSTEM-Ed 2026 | The 11th International STEM Education Conference</title>
        <meta name="description"
            content="The 11th International STEM Education Conference 2026 - Driving the Future Through Integrative STEM for Sustainable Innovation">
    <?php else: ?>
        <title>Youth Innovation Project #3 | AIoT for Future Innovation</title>
        <meta name="description"
            content="ลงทะเบียนเข้าร่วม Youth Innovation Project #3 - AIoT for Future Innovation ภายใต้ The 11th International STEM Education Conference 2026">
    <?php endif; ?>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Montserrat:wght@600;700;800;900&family=Sarabun:wght@400;500;600;700&display=swap"
        rel="stylesheet">

    <!-- CSS -->
    <?php if ($page === 'home'): ?>
        <link rel="stylesheet" href="assets/css/home.css">
    <?php else: ?>
        <link rel="stylesheet" href="assets/css/youthstyle.css">
    <?php endif; ?>
</head>

<body>
    <main>