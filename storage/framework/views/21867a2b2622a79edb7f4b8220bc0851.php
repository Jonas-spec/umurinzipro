<?php echo $__env->make('layouts.header', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>About IVARA</title>
  <style>
    /* Reset & Base */
    * { margin: 0; padding: 0; box-sizing: border-box; }
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      line-height: 1.6;
      background-color: #f9f9f9;
      color: #333;
    }

    a { text-decoration: none; color: inherit; }

    /* Container */
    .container {
      width: 90%;
      max-width: 1200px;
      margin: 0 auto;
      padding: 40px 0;
    }

    /* Header Section */
    .about-header {
      text-align: center;
      padding: 40px 20px;
      background: linear-gradient(to right, #071839, #ffc107);
      color: #fff;
      border-radius: 12px;
      margin-bottom: 40px;
      animation: fadeInDown 1s ease forwards;
    }

    .about-header h1 {
      font-size: 2.5rem;
      margin-bottom: 10px;
    }

    .about-header p {
      font-size: 1.2rem;
    }

    /* Sections */
    .about-section {
      display: flex;
      flex-wrap: wrap;
      gap: 40px;
      margin-bottom: 60px;
      align-items: center;
      animation: fadeInUp 1s ease forwards;
    }

    .about-section:nth-child(even) { flex-direction: row-reverse; }

    .about-image {
      flex: 1 1 300px;
      text-align: center;
    }

    .about-image img {
      width: 100%;
      max-width: 400px;
      border-radius: 20px;
      box-shadow: 0 10px 20px rgba(0,0,0,0.2);
      transition: transform 0.5s ease;
    }

    .about-image img:hover {
      transform: scale(1.05);
    }

    .about-content {
      flex: 2 1 500px;
    }

    .about-content h2 {
      font-size: 2rem;
      margin-bottom: 20px;
      color: #071839;
    }

    .about-content p {
      margin-bottom: 16px;
      font-size: 1.1rem;
      text-align: justify;
    }

    /* Emojis & Highlights */
    .emoji { font-size: 1.3rem; margin-right: 6px; }
    .highlight { color: #ffc107; font-weight: bold; }

    /* Figure / Quote */
    .about-figure {
      margin-top: 20px;
      padding: 20px;
      background-color: #071839;
      color: #fff;
      border-left: 5px solid #ffc107;
      font-style: italic;
      border-radius: 10px;
      box-shadow: 0 5px 15px rgba(0,0,0,0.2);
    }

    /* Animations */
    @keyframes fadeInDown {
      from { opacity: 0; transform: translateY(-50px); }
      to { opacity: 1; transform: translateY(0); }
    }
    @keyframes fadeInUp {
      from { opacity: 0; transform: translateY(50px); }
      to { opacity: 1; transform: translateY(0); }
    }

    /* Responsive Tablet */
    @media(max-width: 768px) {
      .container {
        margin-top: 160px;
      }
      .about-section { flex-direction: column; }
      .about-image img { max-width: 300px; }
      .about-content h2 { font-size: 1.8rem; }
      .about-header h1 { font-size: 2rem; }
    }

    /* 📱 Smallest Screens */
    @media(max-width: 600px) {
      .container {
        margin-top: 160px;
      }
      .about-header {
        padding: 30px 15px;
      }
      .about-header h1 {
        font-size: 1.8rem;
      }
      .about-header p {
        font-size: 1rem;
      }
      .about-section {
        margin-bottom: 40px;
        gap: 20px;
      }
      .about-content h2 {
        font-size: 1.5rem;
      }
      .about-content p {
        font-size: 1rem;
      }
      .about-image img {
        max-width: 250px;
      }
      .about-figure {
        font-size: 0.95rem;
        padding: 15px;
      }
    }
  </style>
</head>
<body>

  <div class="container">

    <!-- Header -->
    <div class="about-header">
      <h1>About IVARA</h1>
      <p>Founder & CEO: A Visionary Leader Driving Innovation 🌟</p>
    </div>

    <!-- Section 1 -->
    <div class="about-section">
      <div class="about-image">
        <img src="<?php echo e(asset('images/founder.png')); ?>" alt="Founder Image">
      </div>
      <div class="about-content">
        <h2>Our Founder & Vision</h2>
        <p><span class="emoji">💡</span>The IVARA was founded by a visionary leader committed to innovation and helping others achieve their dreams through technology and collaboration.</p>
        <p>He has a long-term vision to advance the fields of <span class="highlight">technology, mechanics, tailoring, crafts, business,</span> and various trades both regionally and globally.</p>
      </div>
    </div>

    <!-- Section 2 -->
    <div class="about-section">
      <div class="about-image">
        <img src="<?php echo e(asset('images/imgs.png')); ?>" alt="Training Image">
      </div>
      <div class="about-content">
        <h2>Empowering Communities</h2>
        <p><span class="emoji">👩</span>Creating opportunities for youth, women, and girls through training, access to technology, and market linkages.</p>
        <p><span class="emoji">🤝</span>Promoting hands-on and technical skills through engagement with experienced professionals, sharing knowledge, and learning together.</p>
        <p><span class="emoji"><i class="fa fa-globe" style="color:blue;"></i></span>Expanding market reach at an international level using technology and professionalism in business.</p>
      </div>
    </div>

    <!-- Section 3 -->
    <div class="about-section">
      <div class="about-image">
        <img src="<?php echo e(asset('images/desktop.png')); ?>" alt="Entrepreneurship Image">
      </div>
      <div class="about-content">
        <h2>Innovation in Education</h2>
        <p>He also introduced a new model to teach children about entrepreneurship at an early age through <span class="highlight">Digital Service Link</span> projects, aiming to nurture innovation and foster contributions to national development.</p>
        <p>He envisions a future where every citizen has access to reliable services from anywhere and promotes collaboration among professionals in different trades through technology.</p>
        <div class="about-figure">
          “IVARA is not just a business – it is a platform for support, collaboration, uniqueness, and growth rooted in the values of Integrity, Collaboration, Achievement, Innovation, and Excellence.”
        </div>
      </div>
    </div>

  </div>

  <script>
    // Example: simple scroll fade-in animation
    const sections = document.querySelectorAll('.about-section');
    const observer = new IntersectionObserver(entries => {
      entries.forEach(entry => {
        if(entry.isIntersecting){
          entry.target.style.opacity = 1;
          entry.target.style.transform = 'translateY(0)';
        }
      });
    }, { threshold: 0.1 });

    sections.forEach(section => {
      section.style.opacity = 0;
      section.style.transform = 'translateY(50px)';
      observer.observe(section);
    });
  </script>

</body>
</html>
<?php echo $__env->make('layouts.footer', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<?php /**PATH D:\Program\umurinzi\umurinzi\resources\views/web/aboutus.blade.php ENDPATH**/ ?>