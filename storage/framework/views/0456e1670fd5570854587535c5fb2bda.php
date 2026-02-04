<!-- Google Fonts: Poppins -->
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

<footer class="umur-footer">
  <div class="umur-footer-column">
    <h3>IVARA</h3>
    <p>Subscribe</p>
    <p>Get 10% off your first order</p>
    <?php if(session('success')): ?>
      <p style="color: #b6e56d;"><?php echo e(session('success')); ?></p>
    <?php endif; ?>
    <form action="<?php echo e(route('subscribe')); ?>" method="POST">
      <?php echo csrf_field(); ?>
      <input type="email" name="email" placeholder="Enter your email" required />
      <button type="submit" id="sub">&gt;</button>
    </form>
  </div>

  <div class="umur-footer-column">
    <h3>Support</h3>
    <p>Rwanda, Kigali,<br>Remera</p>
    <p>info@ivara.rw</p>
    <p>+250 788 446 936</p>
  </div>

  <div class="umur-footer-column">
    <h3>Account</h3>
    <a href="<?php echo e(route('register')); ?>">Login / Register</a>
    <a href="#">Cart</a>
    <a href="#">Wishlist</a>
    <a href="#">Shop</a>
  </div>

  <div class="umur-footer-column">
    <h3>Quick Link</h3>
    <a href="<?php echo e(url('privacy_policy')); ?>" id="privacyPolicyLink">Privacy Policy</a>
    <a href="<?php echo e(url('terms')); ?>" id="termsOfUseLink">Terms Of Use</a>
    <a href="https://whatsapp.com/channel/0029Vb71aae5K3zPRP2rw63F" target="_blank" rel="noopener noreferrer">Follow us on Whatsapp</a>
    <a href="<?php echo e(url('quick-access')); ?>">Quick Access</a>
  </div>

  <div class="umur-footer-column umur-download-app">
    <h3>Download App</h3>
    <p>Save $3 with App New User Only</p>    
    <div class="umur-footer-icons">
      <a href="#"><i class="fab fa-facebook-f"></i></a>
      <a href="#"><i class="fab fa-twitter"></i></a>
      <a href="#"><i class="fab fa-instagram"></i></a>
      <a href="#"><i class="fab fa-telegram"></i></a>
      <a href="#"><i class="fab fa-linkedin-in"></i></a>
      <a href="#"><i class="fab fa-tiktok"></i></a>
      <a href="#"><i class="fab fa-youtube"></i></a>
    </div>
  </div>
</footer>

<div class="umur-footer-bottom">
  © Copyright IVARA 2022. All rights reserved
</div>

<!-- Font Awesome for icons -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />

<style>
  * {
    box-sizing: border-box;
    padding: 0;
    margin: 0;
  }

  body, .umur-footer, .umur-footer-bottom {
    font-family: 'Poppins', sans-serif;
  }

  .umur-footer {
    background:#2A2A2A;
    color: #fff;
    padding: 40px 20px;
    display: flex;
    flex-wrap: wrap;
    justify-content: space-between;
    margin-top: 30px;
  }

  .umur-footer-column {
    flex: 1 1 180px;
    margin: 10px;
  }

  .umur-footer h3 {
    font-size: 18px; 
    font-weight: 700;
    margin-bottom: 10px;
    color: rgb(255, 182, 0);
  }

  .umur-footer p,
  .umur-footer a {
    font-size: 14px;
    color: #ccc;
    text-decoration: none;
    display: block;
    margin-bottom: 8px;
  }

  .umur-footer input[type="email"] {
    padding: 8px;
    width: 70%;
    border: none;
    border-radius: 2px;
  }

  .umur-footer #sub {
    padding: 8px 12px;
    background: transparent;
    border: 1px solid #fff;
    color: #fff;
    cursor: pointer;
  }

  .umur-download-app img {
    width: 110px;
    margin-bottom: 8px;
    display: block;
  }

  .umur-footer-icons {
    display: flex;
    gap: 10px;
    margin-top: 10px;
  }

  .umur-footer-icons a {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    background-color: #222;
    border-radius: 50%;
    width: 32px;
    height: 32px;
    color: #fff;
    font-size: 14px;
    transition: background 0.3s;
  }

  .umur-footer-icons a:hover {
    background-color: rgb(255, 182, 0);
  }

  .umur-footer-bottom {
    text-align: center;
    font-size: 12px;
    color: #888;
    padding: 10px 0;
    background-color: #0b0b0b;
  }

  @media (max-width: 768px) {
    .umur-footer {
      flex-direction: column;
      align-items: flex-start;
    }

    .umur-download-app img {
      width: 90px;
    }

    .umur-footer-icons {
      margin-bottom: 20px;
    }
  }
</style>
<?php /**PATH D:\Program\umurinzi\umurinzi\resources\views/layouts/footer.blade.php ENDPATH**/ ?>