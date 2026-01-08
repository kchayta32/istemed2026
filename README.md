# iSTEM-Ed 2026 Registration System (PHP Version)

> 🎓 The 11th International STEM Education Conference 2026  
> 📍 15-17 July 2026 | The Empress Hotel, Chiang Mai, Thailand

Modern, responsive registration system built with PHP, featuring beautiful UI/UX design.

---

## 🌟 Two Main Interfaces

### 1. Conference Homepage (`?page=home`)
Modern landing page for iSTEM-Ed 2026 conference with:
- 🏢 **Sponsor Bar** - EEAAT, iSTEM-Ed, SSRU, EIT logos
- ✨ **Premium Hero Section** - Animated gradient with bg.jpg background
- 📅 **Interactive Timeline** - Important dates with hover effects
- 📚 **Conference Topics** - 5 research areas in cards
- 💳 **Pricing Cards** - Registration fees with featured styling
- 🏨 **Venue & Travel** - Empress Hotel gallery with scroll animation
- 📞 **Contact Section** - Email, phone, website, address

### 2. Youth Innovation Registration (`/` or `?page=register`)
Registration form for Youth Innovation Project #3 with:
- 🎮 Team registration form
- 👥 Member details (up to 3 students)
- 👨‍🏫 Advisor information
- 📋 Timeline phases (Registration → Submit → Selection)

---

## ✨ Special Features

### Venue Gallery Animation
- **Scroll-triggered zoom** - Middle image expands as you scroll
- **Hover effect** - All images scale 115% on mouse hover
- **Fullscreen viewer** - Click any image to view fullscreen
- **Keyboard navigation** - Arrow keys + ESC in fullscreen
- **Swipe support** - Navigate between images

### Premium Design Elements
- **Glass-morphism** effects with backdrop blur
- **Gradient overlays** on hero and sections
- **Smooth animations** using CSS transforms
- **Dynamic shadows** based on scroll position
- **Responsive** - Works on all screen sizes

---

## 🚀 Quick Start

### Requirements
- PHP 7.4 or higher
- Web server (Apache/Nginx) or PHP built-in server

### Running with XAMPP (Recommended)

1. Copy folder to `C:\xampp\htdocs\istemed2026`
2. Start Apache in XAMPP Control Panel
3. Open http://localhost/istemed2026/

### Running with PHP Built-in Server

```bash
cd C:\xampp\htdocs\istemed2026
C:\xampp\php\php.exe -S localhost:8888
```
Then open http://localhost:8888

---

## 📁 Project Structure

```
Vphp/
├── index.php                     # Main entry point & router
├── config/
│   └── config.php               # Configuration & helpers
├── controllers/
│   ├── RegistrationController.php  # Participant registration
│   └── AuthorController.php        # Author/paper submission
├── views/
│   ├── home.php                 # 🌟 Conference homepage
│   ├── register.php             # 🎮 Youth Innovation registration
│   ├── success.php              # Registration success page
│   ├── author.php               # Author registration form
│   ├── author-success.php       # Author submission success
│   └── partials/
│       ├── header.php           # Dynamic header
│       └── footer.php           # Site footer
└── assets/
    ├── css/
    │   ├── home.css             # 🌟 Homepage premium styles
    │   ├── youthstyle.css       # Youth Innovation styles
    │   └── style.css            # Base styles
    ├── js/
    │   └── script.js            # Client-side scripts
    └── images/
        ├── bg.jpg               # Hero background
        ├── EmpressHotel*.png    # Venue gallery images
        ├── eeaat-*.png          # Sponsor logos
        └── ...
```

---

## 📝 Routes

| URL | Page | Description |
|-----|------|-------------|
| `/` | Register | Youth Innovation registration (default) |
| `?page=home` | Home | Conference landing page |
| `?page=register` | Register | Same as default |
| `?page=author` | Author | Author/paper submission form |
| `?page=author-success` | Author Success | Submission confirmation |
| `?page=success` | Success | Registration confirmation |
| `#venue` | Venue Section | Hotel gallery with Book Now |

---

## 🔗 External Links

- **Official Website**: https://istem-ed2026.ssru.ac.th/
- **Youth Innovation**: https://youth-inno2026.ssru.ac.th/
- **Hotel Booking**: [Book Now](https://booking-directly.com/widgets/mmJEn3M5b47tIqC9F2Csg4L1Hu4Cf401IKOA8IWvbQwpfUTxNvqe43gPvjXAI/properties/unit-selection)
- **Paper Submission**: https://eeaat-conf.com/conferences/conference.php?coid=47

---

## 📋 Important Dates

| Event | Date |
|-------|------|
| Team Registration | Jan 10-31, 2026 |
| Full Paper Submission | March 13, 2026 |
| Acceptance Notification | May 8, 2026 |
| Camera-Ready Submission | June 12, 2026 |
| Early-Bird Registration | June 12, 2026 |
| Conference | July 15-17, 2026 |

---

## 💳 Registration Fees (Early-Bird)

| Category | THB | USD |
|----------|-----|-----|
| Regular | 12,000 | 420 |
| IEEE/EEAAT Member | 11,000 | 390 |
| Student | 7,000 | 270 |
| Participant (no paper) | 5,000 | 210 |

---

## 👥 Contact

- **iSTEM-Ed 2026 Team**: istemed2026@ssru.ac.th | +66 2160 1435
- **Technical Support**: jirapats@mut.ac.th | LINE: jiraek

---

## 📄 License

© 2026 Suan Sunandha Rajabhat University × EEAAT. All Rights Reserved.

---

Made with ❤️ for iSTEM-Ed 2026
