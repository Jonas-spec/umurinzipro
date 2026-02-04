<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Ivara CTA</title>
  <link rel="stylesheet" href="style.css" />
  <style>
    body {
      margin: 0;
      padding: 0;
    }

    .ivara-cta-section {
      position: absolute;         /* Float near sidebar */
      top: 200px;                 /* Distance from top */
      left: 85px;                 /* Distance from left */
      max-width: 150px;
      animation: ivara-slideIn 1s ease-out forwards;
      opacity: 0;
      transition: transform 0.3s ease-in-out;
      z-index: 10;                /* On top of content */
    }

    .ivara-cta-section img {
      width: 100%;
      height: auto;
      display: block;
      border-radius: 8px;
    }

    @keyframes ivara-slideIn {
      from {
        transform: translateX(-50px);
        opacity: 0;
      }
      to {
        transform: translateX(0);
        opacity: 1;
      }
    }

    @media (max-width: 600px) {
      .ivara-cta-section {
        display: none !important;  /* Hide on small screens */
      }
    }
  </style>
</head>
<body>
  <!-- Ivara CTA Block -->
  <div class="ivara-cta-section" id="ivara">
    <img src="{{ asset('images/arrows.png') }}" alt="Ivara CONNECT NOW" />
  </div>

  <script>
    document.addEventListener("DOMContentLoaded", function () {
      const ivaraSection = document.getElementById("ivara");
      ivaraSection.style.opacity = "1";
    });
  </script>
</body>
</html>
