<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Online Registration | Student Connect</title>
  <link rel="stylesheet" href="style.css">
  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
</head>
<body>
  <header class="site-header">
    <div class="brand"><span class="brand-mark">SC</span><span>Student<span class="brand-light">Connect</span></span></div>
    <span class="header-tag">ONLINE APPLICATION PORTAL</span>
  </header>

  <main class="page-wrap">
    <section class="intro">
      <p class="eyebrow">YOUR NEXT STEP STARTS HERE</p>
      <h1>Online Application<br><span>Registration Form</span></h1>
      <p class="intro-copy">Complete the form below to submit your application. Please make sure your details are correct before submitting.</p>
      <div class="progress"><span></span></div>
      <small>APPLICATION FORM <b>•</b> 5 MINUTES</small>
    </section>

    <section class="form-card">
      <div class="card-heading">
        <div><p class="eyebrow">PERSONAL DETAILS</p><h2>Applicant information</h2></div>
        <span class="required-note">* Required fields</span>
      </div>

      <form id="applicationForm" action="submit.php" method="POST" novalidate>
        <div class="form-grid">
          <div class="field full">
            <label for="full_name">Full name <em>*</em></label>
            <input type="text" id="full_name" name="full_name" placeholder="Enter your full name" required maxlength="80">
            <small class="error" id="nameError"></small>
          </div>
          <div class="field">
            <label for="email">Email address <em>*</em></label>
            <input type="email" id="email" name="email" placeholder="name@example.com" required maxlength="120">
            <small class="error" id="emailError"></small>
          </div>
          <div class="field">
            <label for="phone">Mobile number <em>*</em></label>
            <input type="tel" id="phone" name="phone" placeholder="10-digit mobile number" required maxlength="10">
            <small class="error" id="phoneError"></small>
          </div>
          <div class="field">
            <label for="dob">Date of birth <em>*</em></label>
            <input type="date" id="dob" name="dob" required>
            <small class="error" id="dobError"></small>
          </div>
          <div class="field">
            <label for="gender">Gender <em>*</em></label>
            <select id="gender" name="gender" required>
              <option value="">Select gender</option><option>Male</option><option>Female</option><option>Other</option><option>Prefer not to say</option>
            </select>
            <small class="error" id="genderError"></small>
          </div>
          <div class="field">
            <label for="course">Applying for <em>*</em></label>
            <select id="course" name="course" required>
              <option value="">Choose a programme</option><option>B.E. / B.Tech</option><option>BCA</option><option>B.Sc. Computer Science</option><option>MCA</option><option>M.Tech</option><option>Other</option>
            </select>
            <small class="error" id="courseError"></small>
          </div>
          <div class="field">
            <label for="qualification">Highest qualification <em>*</em></label>
            <input type="text" id="qualification" name="qualification" placeholder="e.g. PUC / Diploma / Degree" required maxlength="100">
            <small class="error" id="qualificationError"></small>
          </div>
          <div class="field full">
            <label for="address">Address <em>*</em></label>
            <textarea id="address" name="address" rows="3" placeholder="House number, street, city, state and PIN code" required maxlength="500"></textarea>
            <small class="error" id="addressError"></small>
          </div>
        </div>

        <label class="consent"><input type="checkbox" id="agree" name="agree" value="yes"> <span>I confirm that the information provided above is accurate.</span></label>
        <small class="error" id="agreeError"></small>
        <button type="submit" class="submit-btn">Submit application <span>→</span></button>
        <p class="privacy">Your information is used only for this demonstration application.</p>
      </form>
    </section>
  </main>
  <footer>© <?php echo date('Y'); ?> StudentConnect · Online Application Portal</footer>
  <script src="script.js"></script>
</body>
</html>
