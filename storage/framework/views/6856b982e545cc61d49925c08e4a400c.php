<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>IVARA</title>

  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Poppins:wght@600;700&display=swap" rel="stylesheet">

  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

  <style>
    * { margin: 0; padding: 0; box-sizing: border-box; }

    body {
      font-family: 'Inter', sans-serif;
      padding-top: 70px;
      background-color: #0A1128;
      color: white;
      font-size: 15px;
      line-height: 1.6;
    }

    header {
      position: fixed;
      top: 0; left: 0; right: 0;
      background-color: #0A1128;
      border-bottom: 1px solid #1c243a;
      box-shadow: 0 2px 6px rgba(0,0,0,0.1);
      z-index: 1000;
      height: 70px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 0 20px;
      flex-wrap: wrap;
    }

    .logo {
      display: flex;
      align-items: center;
      font-weight: 700;
      font-size: 22px;
      color: white;
      font-family: 'Poppins', sans-serif;
      letter-spacing: 1px;
    }

    .logo img {
      height: 32px;
      margin-right: 8px;
    }

    nav {
      display: flex;
      align-items: center;
      gap: 20px;
      flex-wrap: wrap;
    }

    nav a {
      text-decoration: none;
      color: #ccc;
      font-size: 15px;
      padding: 8px 12px;
      border-radius: 4px;
      font-weight: 500;
      transition: 0.25s;
    }

    nav a.active {
      border-bottom: 2px solid #fff;
      color: white;
    }

    nav a:hover {
      border-bottom: 2px solid white;
      color: orange;
      background-color: rgba(255, 165, 0, 0.1);
    }

    .auth-links {
      display: flex;
      gap: 10px;
    }

    .auth-links a {
      padding: 6px 14px;
      border: 1px solid #fff;
      border-radius: 4px;
      font-size: 14px;
      text-decoration: none;
      color: white;
      font-weight: 500;
      transition: 0.3s;
    }

    .auth-links a:hover {
      background-color: #fff;
      color: #0A1128;
    }

    .language-select select {
      background: #1c243a;
      color: white;
      border: 1px solid #444;
      border-radius: 4px;
      padding: 6px 12px;
      font-size: 14px;
    }

    main {
      padding: 20px;
    }

    @media (max-width: 768px) {
      header {
        flex-direction: column;
        align-items: flex-start;
        height: auto;
        gap: 10px;
        padding: 12px 16px;
      }

      nav {
        gap: 12px;
      }

      .auth-links {
        flex-wrap: wrap;
        margin-top: 10px;
      }
    }
  </style>
</head>
<body>

<header>
  <div class="logo" id="logo-text">
    <img src="<?php echo e(asset('images/logo.jpg')); ?>" alt="IVARA Logo">
    IVARA
  </div>

  <nav>
    <a href="<?php echo e(url('index')); ?>" class="active" data-i18n="nav_watch">Watch Guide</a>
    <a href="<?php echo e(url('aboutus')); ?>" data-i18n="nav_about">About</a>
    <a href="<?php echo e(url('products')); ?>" data-i18n="nav_support">Products</a>
    <a href="<?php echo e(url('team')); ?>" data-i18n="nav_support">Team</a>
    <a href="<?php echo e(url('support')); ?>" data-i18n="nav_support">Contacts</a>
  </nav>

  <div class="auth-links">
    <a href="<?php echo e(url('register')); ?>" data-i18n="signup">Sign Up</a>
    <a href="<?php echo e(url('login')); ?>" data-i18n="login">Login</a>
  </div>

  <div class="language-select">
    <select onchange="changeLanguage(this.value)">
      <option value="en">English</option>
      <option value="rw">Kinyarwanda</option>
      <option value="sw">Kiswahili</option>
      <option value="fr">French</option>
    </select>
  </div>
</header>

<script>
  const translations = {
    en: {
      logo: "IVARA",
      nav_watch: "Watch Guide",
      nav_about: "About",
      nav_support: "Support",
      signup: "Sign Up",
      login: "Login",
      welcome: "Welcome to IVARA",
      description: "Find the best local services in your area fast and reliably.",
      search_placeholder: "What are you looking for?"
    },
    rw: {
      logo: "IVARA",
      nav_watch: "Reba Ubuyobozi",
      nav_about: "Ibyerekeye",
      nav_support: "Inkunga",
      signup: "Iyandikishe",
      login: "Injira",
      welcome: "Ikaze kuri IVARA",
      description: "Shakisha serivisi zizewe hafi yawe vuba.",
      search_placeholder: "Urimo gushakisha iki?"
    },
    sw: {
      logo: "IVARA",
      nav_watch: "Mwongozo wa Kutazama",
      nav_about: "Kuhusu",
      nav_support: "Usaidizi",
      signup: "Jisajili",
      login: "Ingia",
      welcome: "Karibu IVARA",
      description: "Tafuta huduma bora karibu nawe kwa haraka na kwa uhakika.",
      search_placeholder: "Unatafuta nini?"
    },
    fr: {
      logo: "IVARA",
      nav_watch: "Guide Vidéo",
      nav_about: "À propos",
      nav_support: "Support",
      signup: "S'inscrire",
      login: "Connexion",
      welcome: "Bienvenue sur IVARA",
      description: "Trouvez les meilleurs services locaux rapidement et sûrement.",
      search_placeholder: "Que cherchez-vous?"
    }
  };

  function changeLanguage(lang) {
    const elements = document.querySelectorAll('[data-i18n]');
    elements.forEach(el => {
      const key = el.getAttribute('data-i18n');
      if (translations[lang][key]) {
        el.textContent = translations[lang][key];
      }
    });

    const placeholders = document.querySelectorAll('[data-i18n-placeholder]');
    placeholders.forEach(el => {
      const key = el.getAttribute('data-i18n-placeholder');
      if (translations[lang][key]) {
        el.setAttribute('placeholder', translations[lang][key]);
      }
    });

    document.getElementById('logo-text').childNodes[1].textContent = translations[lang].logo;
  }
</script>

</body>
</html>
<?php /**PATH D:\Program\umurinzi\umurinzi\resources\views/layouts/header.blade.php ENDPATH**/ ?>