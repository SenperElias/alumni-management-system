 <?php

define('DIR', dirname(__DIR__));

require_once DIR . '/config/database.php';
require_once DIR . '/config/config.php';
require_once DIR . '/includes/functions.php';

?>
 <!DOCTYPE html>
 <html lang="en">

 <head>
     <meta charset="UTF-8">
     <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <title><?= e(SITE_NAME) ?></title>
     <link rel="stylesheet" href="assets/css/style.css">
     <style>
     /* =========================================
           GLOBAL & VARIABLES
           ========================================= */
     :root {
         --dark-brown: #3d271b;
         --primary-brown: #79502f;
         --bronze: #c49a6c;
         --cream: #f6f1ea;
         --light-cream: #fbf8f4;
         --text: #514237;
         --muted: #806d5d;
         --border: #eee7df;
     }

     *,
     *::before,
     *::after {
         box-sizing: border-box;
     }

     html {
         scroll-behavior: smooth;
     }

     body {
         margin: 0;
         font-family: Arial, Helvetica, sans-serif;
         color: var(--dark-brown);
         background: #ffffff;
     }

     a {
         text-decoration: none;
     }

     /* =========================================
           NAVIGATION
           ========================================= */
     .public-navbar {
         width: 100%;
         min-height: 74px;
         padding: 12px 5%;
         background: #ffffff;
         border-bottom: 1px solid var(--border);
         display: flex;
         align-items: center;
         justify-content: space-between;
         gap: 16px;
         position: sticky;
         top: 0;
         z-index: 1000;
     }

     .public-brand {
         display: flex;
         align-items: center;
         gap: 10px;
         flex-shrink: 0;
     }

     .public-logo {
         width: 44px;
         height: 44px;
         border-radius: 10px;
         overflow: hidden;
         background: var(--cream);
         flex-shrink: 0;
     }

     .public-logo img {
         width: 100%;
         height: 100%;
         object-fit: contain;
     }

     .public-brand strong {
         display: block;
         color: var(--dark-brown);
         font-size: 16px;
         line-height: 1.2;
     }

     .public-brand span {
         display: block;
         color: var(--muted);
         font-size: 11px;
         margin-top: 2px;
     }

     .public-nav {
         display: flex;
         align-items: center;
         justify-content: flex-end;
         gap: 16px;
         flex-wrap: nowrap;
     }

     .public-nav a {
         color: var(--text);
         font-size: 13px;
         font-weight: 600;
         white-space: nowrap;
         transition: color 0.2s ease, background-color 0.2s ease;
     }

     .public-nav a:hover {
         color: var(--primary-brown);
     }

     .public-nav .login-button {
         background: var(--primary-brown);
         color: #ffffff;
         padding: 9px 18px;
         border-radius: 7px;
         margin-left: 4px;
     }

     .public-nav .login-button:hover {
         background: var(--dark-brown);
         color: #ffffff;
     }

     /* =========================================
           HERO SECTION
           ========================================= */
     .public-hero {
         min-height: 500px;
         display: flex;
         align-items: center;
         padding: 64px 7%;
         background:
             linear-gradient(95deg,
                 rgba(33, 19, 12, 0.94) 0%,
                 rgba(45, 27, 17, 0.85) 55%,
                 rgba(61, 39, 27, 0.65) 100%),
             url("../assets/img/college-gate.jpg");
         background-size: cover;
         background-position: center right;
     }

     .hero-content {
         max-width: 640px;
         color: #ffffff;
     }

     .hero-content small {
         display: inline-block;
         color: #e5c39e;
         font-size: 12px;
         font-weight: 700;
         letter-spacing: 2px;
         text-transform: uppercase;
         margin-bottom: 12px;
     }

     .hero-content h1 {
         font-size: clamp(34px, 4.2vw, 52px);
         line-height: 1.15;
         margin: 0 0 18px;
         font-weight: 800;
     }

     .hero-content p {
         max-width: 580px;
         color: #eee2d8;
         font-size: 16px;
         line-height: 1.7;
         margin: 0;
     }

     .hero-buttons {
         display: flex;
         gap: 14px;
         margin-top: 26px;
         flex-wrap: wrap;
     }

     .primary-button,
     .secondary-hero-button {
         display: inline-block;
         padding: 13px 22px;
         border-radius: 7px;
         font-size: 14px;
         font-weight: 700;
         transition: 0.2s ease;
     }

     .primary-button {
         background: #ffffff;
         color: var(--primary-brown);
     }

     .primary-button:hover {
         background: var(--cream);
         transform: translateY(-2px);
     }

     .secondary-hero-button {
         border: 1px solid #ffffff;
         color: #ffffff;
     }

     .secondary-hero-button:hover {
         background: #ffffff;
         color: var(--dark-brown);
     }

     /* =========================================
           GENERAL SECTIONS & SERVICES
           ========================================= */
     .public-section {
         padding: 85px 8%;
     }

     .section-heading {
         text-align: center;
         max-width: 680px;
         margin: 0 auto 45px;
     }

     .section-heading h2 {
         color: var(--dark-brown);
         font-size: 34px;
         margin: 0 0 14px;
     }

     .section-heading p {
         color: var(--muted);
         line-height: 1.8;
         font-size: 15px;
         margin: 0;
     }

     .services-grid {
         display: grid;
         grid-template-columns: repeat(4, 1fr);
         gap: 22px;
     }

     .service-card {
         background: #ffffff;
         border: 1px solid var(--border);
         border-radius: 12px;
         padding: 28px 24px;
         transition: 0.25s ease;
     }

     .service-card:hover {
         transform: translateY(-6px);
         box-shadow: 0 12px 30px rgba(61, 39, 27, 0.09);
         border-color: var(--bronze);
     }

     .service-icon {
         width: 52px;
         height: 52px;
         border-radius: 11px;
         background: var(--cream);
         display: flex;
         align-items: center;
         justify-content: center;
         font-size: 24px;
         margin-bottom: 22px;
     }

     .service-card h3 {
         color: var(--dark-brown);
         font-size: 17px;
         margin: 0 0 12px;
     }

     .service-card p {
         color: var(--muted);
         font-size: 13px;
         line-height: 1.8;
         margin: 0;
     }

     /* =========================================
           ABOUT SECTION
           ========================================= */
     .about-section {
         background: var(--light-cream);
     }

     .about-grid {
         display: grid;
         grid-template-columns: 1fr 1fr;
         gap: 60px;
         align-items: center;
     }

     .about-grid h2 {
         color: var(--dark-brown);
         font-size: 36px;
         line-height: 1.3;
         margin: 0 0 16px;
     }

     .about-grid p {
         color: var(--muted);
         font-size: 15px;
         line-height: 1.9;
         margin: 0 0 16px;
     }

     .about-box {
         background: #ffffff;
         border: 1px solid var(--border);
         border-radius: 14px;
         padding: 38px;
         box-shadow: 0 8px 25px rgba(61, 39, 27, 0.04);
     }

     .about-box strong {
         display: block;
         color: var(--primary-brown);
         font-size: 40px;
         margin-bottom: 8px;
     }

     .about-box p {
         margin-bottom: 28px;
     }

     .about-box p:last-child {
         margin-bottom: 0;
     }

     /* =========================================
           CALL TO ACTION & FOOTER
           ========================================= */
     .public-cta {
         background: var(--primary-brown);
         color: #ffffff;
         text-align: center;
         padding: 75px 8%;
     }

     .public-cta h2 {
         font-size: 34px;
         margin: 0 0 15px;
     }

     .public-cta p {
         color: #f0e2d5;
         line-height: 1.8;
         margin: 0 auto 28px;
         max-width: 600px;
     }

     .public-footer {
         background: var(--dark-brown);
         color: #ffffff;
         padding: 45px 8% 25px;
     }

     .footer-content {
         display: flex;
         justify-content: space-between;
         gap: 35px;
         flex-wrap: wrap;
     }

     .footer-content strong {
         font-size: 18px;
     }

     .footer-content p {
         color: #d7c5b7;
         font-size: 13px;
         line-height: 1.8;
         margin: 6px 0 0;
     }

     .footer-links {
         display: flex;
         gap: 18px;
         flex-wrap: wrap;
         align-items: center;
     }

     .footer-links a {
         color: #eaded6;
         font-size: 13px;
         transition: color 0.2s ease;
     }

     .footer-links a:hover {
         color: var(--bronze);
     }

     .copyright {
         border-top: 1px solid rgba(255, 255, 255, 0.15);
         margin-top: 30px;
         padding-top: 20px;
         color: #c9bbb2;
         font-size: 12px;
     }

     /* =========================================
           RESPONSIVE BREAKPOINTS
           ========================================= */
     @media (max-width: 1100px) {
         .public-navbar {
             flex-wrap: wrap;
         }

         .public-nav {
             flex-wrap: wrap;
             justify-content: flex-start;
             gap: 14px;
         }
     }

     @media (max-width: 1000px) {
         .services-grid {
             grid-template-columns: repeat(2, 1fr);
         }
     }

     @media (max-width: 650px) {
         .public-navbar {
             flex-direction: column;
             align-items: flex-start;
             padding: 15px 5%;
         }

         .public-nav {
             width: 100%;
             justify-content: flex-start;
             gap: 12px;
         }

         .public-nav a {
             font-size: 12px;
         }

         .public-hero {
             min-height: 460px;
             padding: 56px 7%;
         }

         .hero-content h1 {
             font-size: 36px;
         }

         .hero-content p {
             font-size: 15px;
         }

         .services-grid {
             grid-template-columns: 1fr;
         }

         .about-grid {
             grid-template-columns: 1fr;
             gap: 30px;
         }

         .about-grid h2 {
             font-size: 29px;
         }

         .public-section {
             padding: 60px 7%;
         }

         .section-heading h2 {
             font-size: 29px;
         }

         .public-cta h2 {
             font-size: 28px;
         }

         .footer-content {
             flex-direction: column;
         }
     }
     </style>
 </head>

 <body>

     <!-- NAVIGATION -->
     <header class="public-navbar">
         <div class="public-brand">
             <div class="public-logo">
                 <img src="../assets/img/college-logo.jpg" alt="College Logo">
             </div>
             <div>
                 <strong>Alumni System</strong>
                 <span>Taferi Mekonnen Polytechnic Technical College</span>
             </div>
         </div>

         <nav class="public-nav">
             <a href="index.php">Home</a>
             <a href="index.php#about">About</a>
             <a href="index.php#services">Services</a>
             <a href="gallery.php">Gallery</a>
             <a href="success-stories.php">Success Stories</a>
             <a href="announcements.php">Announcements</a>
             <a href="contact.php">Contact</a>
             <a href="check_inquiry.php">Check Inquiry</a>
             <a href="../auth/login.php" class="login-button">Login</a>
         </nav>
     </header>

     <!-- HERO -->
     <section class="public-hero">
         <div class="hero-content">
             <small>Official Alumni &amp; Career Portal</small>
             <h1>Connecting Graduates. Building Futures.</h1>
             <p>
                 Connecting graduates, tracking career progress, sharing opportunities,
                 supporting mentorship, and celebrating the achievements of our alumni.
             </p>
             <div class="hero-buttons">
                 <a href="#about" class="primary-button">Explore More</a>
                 <a href="../auth/login.php" class="secondary-hero-button">Alumni Login</a>
             </div>
         </div>
     </section>

     <!-- SERVICES -->
     <section class="public-section" id="services">
         <div class="section-heading">
             <h2>Our Services</h2>
             <p>
                 Supporting our graduates beyond graduation through professional development,
                 opportunities, and meaningful connections.
             </p>
         </div>

         <div class="services-grid">
             <div class="service-card">
                 <div class="service-icon">💼</div>
                 <h3>Career Tracking</h3>
                 <p>
                     Keep your employment information updated and help the college understand
                     graduate career outcomes.
                 </p>
             </div>

             <div class="service-card">
                 <div class="service-icon">🎯</div>
                 <h3>Jobs &amp; Internships</h3>
                 <p>
                     Discover employment, internship, and training opportunities shared through
                     the alumni community.
                 </p>
             </div>

             <div class="service-card">
                 <div class="service-icon">🤝</div>
                 <h3>Mentorship</h3>
                 <p>
                     Connect alumni with mentors and support professional growth through
                     meaningful relationships.
                 </p>
             </div>

             <div class="service-card">
                 <div class="service-icon">📅</div>
                 <h3>Events</h3>
                 <p>
                     Stay informed about alumni events, college activities, and community
                     opportunities.
                 </p>
             </div>
         </div>
     </section>

     <!-- ABOUT -->
     <section class="public-section about-section" id="about">
         <div class="about-grid">
             <div>
                 <h2>Connecting Our Graduates</h2>
                 <p>
                     The Taferi Mekonnen Polytechnic Technical College Alumni Management System
                     provides a central platform for maintaining alumni relationships and
                     supporting graduates after completing their studies.
                 </p>
                 <p>
                     Alumni can update their professional information, discover opportunities,
                     participate in mentorship, contribute projects, and take part in college
                     events.
                 </p>
             </div>

             <div class="about-box">
                 <strong>10</strong>
                 <p>Academic departments represented within our alumni community.</p>

                 <strong>One Community</strong>
                 <p>Connecting graduates and the college for continued growth and collaboration.</p>
             </div>
         </div>
     </section>

     <!-- CALL TO ACTION -->
     <section class="public-cta">
         <h2>Are You a Graduate?</h2>
         <p>
             Join the alumni community and keep your professional information connected
             with the college.
         </p>
         <a href="../auth/login.php" class="primary-button">Access Alumni Portal</a>
     </section>

     <!-- FOOTER -->
     <footer class="public-footer">
         <div class="footer-content">
             <div>
                 <strong>Alumni Management System</strong>
                 <p>Taferi Mekonnen Polytechnic Technical College</p>
             </div>

             <div class="footer-links">
                 <a href="index.php">Home</a>
                 <a href="index.php#about">About</a>
                 <a href="index.php#services">Services</a>
                 <a href="gallery.php">Gallery</a>
                 <a href="success-stories.php">Success Stories</a>
                 <a href="announcements.php">Announcements</a>
                 <a href="contact.php">Contact</a>
                 <a href="check_inquiry.php">Check Inquiry</a>
                 <a href="../auth/login.php">Login</a>
             </div>
         </div>

         <div class="copyright">
             &copy; <?= date('Y') ?> Taferi Mekonnen Polytechnic Technical College. All rights reserved.
         </div>
     </footer>

 </body>

 </html>