<style>
  * {
    box-sizing: border-box;
    padding: 0;
  }

  body {
    font-family: Arial, sans-serif;
  }

  .support-section {
    background: linear-gradient(to right, #0A1128, #0A1128);
    color: white;
    padding: 40px 20px;
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: center;
    margin-top: 10px;
  }

  .support-content {
    flex: 1;
    min-width: 300px;
    max-width: 500px;
    padding: 20px;
  }

  .support-label {
    color: rgb(255, 182, 0);
    font-size: 14px;
    margin-bottom: 10px;
    font-weight: bold;
  }

  .support-title {
    font-size: 32px;
    font-weight: bold;
    margin-bottom: 10px;
  }

  .support-description {
    font-size: 28px;
    margin-bottom: 30px;
  }

  .support-action {
    display: flex;
    align-items: center;
    gap: 15px;
    flex-wrap: wrap;
  }

  .call-icon {
    background: white;
    border-radius: 50%;
    padding: 10px;
    width: 60px;
    height: 60px;
    display: flex;
    align-items: center;
    justify-content: center;
  }

  .call-icon img {
    width: 40px;
    height: 40px;
  }

  .call-button,
  .end-call-button {
    background: rgb(255, 182, 0);
    color: white;
    border: none;
    padding: 12px 20px;
    border-radius: 6px;
    font-size: 16px;
    cursor: pointer;
    transition: background 0.3s ease;
  }

  .call-button:hover {
    background: #00c060;
  }
  .end-call-button {
    background: #ff4c4c;
  }
  .end-call-button:hover {
    background: #d43636;
  }

  .support-image {
    flex: 1;
    min-width: 300px;
    max-width: 500px;
    text-align: center;
    padding: 20px;
  }

  .support-image img {
    max-width: 100%;
    height: auto;
    border-radius: 8px;
  }

  @media (max-width: 768px) {
    .support-section {
      flex-direction: column;
      text-align: center;
    }

    .support-action {
      justify-content: center;
      gap: 10px;
    }
  }

  /* Added style for showing the number if call does not work */
  #callingNumberDisplay {
    margin-left: 10px;
    font-size: 18px;
    color: #FFB600;
    font-weight: 600;
    min-width: 180px;
  }
</style>

<section class="support-section">
  <div class="support-content">
    <div class="support-label">Support</div>
    <div class="support-title">We are here for you</div>
    <div class="support-description">Any issue reach on us</div>
    <div class="support-action">
      <div class="call-icon">
        <img src="https://www.gstatic.com/images/branding/product/1x/meet_2020q4_48dp.png" alt="Call Icon" />
      </div>
      <button class="call-button" onclick="makeCall()" id="callBtn">Call Us!</button>
      <button class="end-call-button" onclick="endCall()" id="endCallBtn" style="display:none;">End Call</button>
      <div id="callingNumberDisplay"></div>
    </div>
  </div>
  <div class="support-image">
    <img src="{{asset('images/support5.png')}}" alt="Support Person" />
  </div>
</section>

<script>
  const supportNumber = "+250 788 446 936";

  function makeCall() {
    // Attempt to initiate call via tel: link
    window.location.href = "tel:" + supportNumber.replace(/\s+/g, '');

    // Show calling number
    const display = document.getElementById('callingNumberDisplay');
    display.textContent = `Calling ${supportNumber}...`;

    // Toggle buttons visibility
    document.getElementById('callBtn').style.display = 'none';
    document.getElementById('endCallBtn').style.display = 'inline-block';

    // Alert if call doesn't start automatically after 1.5s
    setTimeout(() => {
      alert(`If your device didn't start the call, please dial manually: ${supportNumber}`);
    }, 1500);
  }

  function endCall() {
    // Since JavaScript can't actually hang up calls, just reset UI
    const display = document.getElementById('callingNumberDisplay');
    display.textContent = `Call ended.`;

    // Toggle buttons visibility
    document.getElementById('callBtn').style.display = 'inline-block';
    document.getElementById('endCallBtn').style.display = 'none';
  }
</script>
