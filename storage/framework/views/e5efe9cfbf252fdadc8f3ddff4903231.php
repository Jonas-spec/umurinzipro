<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Image Carousel</title>

  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Poppins:wght@500;600;700&display=swap" rel="stylesheet">

  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Inter', sans-serif;
      font-size: 14px;
      background: #0A1128;
      color: #fff;
    }

    .section-container {
      display: flex;
      justify-content: center;
      align-items: flex-start;
      padding: 40px 20px;
      gap: 20px;
      flex-wrap: wrap;
      background: #0A1128;
    }

    .carousel-wrapper {
      width: 1000px;
      max-width: 100%;
      height: 100vh;
    }

    .carousel-container {
      position: relative;
      width: 100%;
      height: 280px;
      border-radius: 6px;
      overflow: hidden;
    }

    .slide {
      position: absolute;
      width: 100%;
      height: 100%;
      display: none;
    }

    .slide img {
      width: 100%;
      height: 100%;
      object-fit: cover;
    }

    .slide.active {
      display: block;
      animation: fade 0.8s ease-in-out;
    }

    @keyframes fade {
      from { opacity: 0; }
      to { opacity: 1; }
    }

    .dots {
      text-align: center;
      margin-top: 12px;
    }

    .dot {
      height: 12px;
      width: 12px;
      margin: 0 5px;
      background-color: #bbb;
      border-radius: 50%;
      display: inline-block;
      transition: background-color 0.3s ease;
      cursor: pointer;
    }

    .dot.active {
      background-color: rgb(255, 182, 0);
    }

    .hero-tagline {
      font-size: 3.5rem;      
      font-weight: 700;
      color: #ffffff;
      text-align: center;
      padding: 1.5rem 1rem 0.5rem 1rem;
      margin: 0;
      font-family: 'Poppins', sans-serif;
      line-height: 1.2;
    }

    .hero-subtext {
      font-size: 1.125rem; /* 18px */
      font-weight: 400;
      color: #e6e6e6;
      text-align: center;
      max-width: 800px;
      margin: 0 auto;
      padding: 1rem 1.5rem;
      font-family: 'Inter', sans-serif;
      line-height: 1.7;
    }

    /* 📱 Smallest screen styles */
    @media (max-width: 600px) {
      .carousel-wrapper {
        height: auto;
        margin-top: 120px;
        width: 100%;
      }

      .carousel-container {
        height: 180px;
      }

      .hero-tagline {
        font-size: 2rem;
        padding: 1rem;
        line-height: 1.3;
      }

      .hero-subtext {
        font-size: 1rem;
        padding: 0.5rem 1rem;
        line-height: 1.5;
      }

      .dots {
        margin-top: 6px;
      }

      .dot {
        height: 8px;
        width: 8px;
        margin: 0 3px;
      }
    }
  </style>
</head>
<body>

<div class="section-container">
  <div class="carousel-wrapper">
    <div class="carousel-container">
      <div class="slide active">
        <img src="<?php echo e(asset('images/support.png')); ?>" alt="Slide 1">
      </div>
      <div class="slide">
        <img src="<?php echo e(asset('images/support2.png')); ?>" alt="Slide 2">
      </div>
      <div class="slide">
        <img src="<?php echo e(asset('images/support3.png')); ?>" alt="Slide 3">
      </div>
      <div class="slide">
        <img src="<?php echo e(asset('images/support4.png')); ?>" alt="Slide 4">
      </div>
    </div>
    <div class="dots">
      <span class="dot active" onclick="showSlide(0)"></span>
      <span class="dot" onclick="showSlide(1)"></span>
      <span class="dot" onclick="showSlide(2)"></span>
      <span class="dot" onclick="showSlide(3)"></span>
    </div>
      <p class="hero-tagline">Secure Your Business <br> & Assets</p>

      <p class="hero-subtext">
        IVARA empowers local entrepreneurs with smart tools to streamline sales, monitor stock, 
        and grow customer loyalty — Designed for small businesses across Africa.
      </p>
  </div>
</div>

<script>
  let currentSlide = 0;
  const slides = document.querySelectorAll('.slide');
  const dots = document.querySelectorAll('.dot');

  function showSlide(index) {
    slides.forEach((slide, i) => {
      slide.classList.remove('active');
      dots[i].classList.remove('active');
    });
    slides[index].classList.add('active');
    dots[index].classList.add('active');
    currentSlide = index;
  }

  setInterval(() => showSlide((currentSlide + 1) % slides.length), 4000);
</script>

</body>
</html>
<?php /**PATH D:\Program\umurinzi\umurinzi\resources\views/web/top.blade.php ENDPATH**/ ?>