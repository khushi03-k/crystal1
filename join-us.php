<?php include 'header.php'; ?>

<!--==============================
Breadcumb
============================== -->
<div class="breadcumb-wrapper">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <div class="breadcumb-content">
                    <h1 class="breadcumb-title">Join Us</h1>
                    <ul class="breadcumb-menu">
                        <li><a href="index.php">Home</a></li>
                        <li class="active">Join Us</li>
                    </ul>
                </div>
            </div>
            <div class="col-lg-6 d-lg-block d-none">
                <div class="breadcumb-thumb">
                    <img src="assets/img/normal/breadcrumb-thumb.png" alt="img">
                </div>            
            </div>
        </div>
    </div>
</div>

<section class="space">
    <div class="container">
        <div class="row justify-content-center">
              <!-- Heading -->
                    <div class="text-center mb-40">
                        <h2 class="sec-title style2 text-dark">
                            Let Us Help You Achieve More
                        </h2>
                        <p class="text-dark mt-2">
                            Join Us – Career / Association Form
                        </p>
                    </div>
            <div class="col-xl-7 col-lg-9 col-md-11">

                <div class="contact-form bg-base-three rounded p-4 p-lg-5">
                    
                  

                    <form>

                        <div class="row">

                            <!-- Full Name -->
                            <div class="col-md-6 form-group">
                                <input type="text" name="full_name" placeholder="Full Name *"
                                       class="form-control style-border bg-white text-dark rounded" required>
                            </div>

                            <!-- Email -->
                            <div class="col-md-6 form-group">
                                <input type="email" name="email" placeholder="Email Address *"
                                       class="form-control style-border bg-white text-dark rounded" required>
                            </div>

                            <!-- Phone -->
                            <div class="col-md-6 form-group">
                                <input type="tel" name="phone" placeholder="Phone Number *"
                                       class="form-control style-border bg-white text-dark rounded" required>
                            </div>

                            <!-- Interest Area -->
                            <div class="col-md-6 form-group position-relative">
                                <select name="interest_area"
                                        class="form-select style-border bg-white text-dark rounded" required>
                                    <option value="" disabled selected>-- Select Interest Area --</option>
                                    <option>Corporate Training</option>
                                    <option>Government Projects</option>
                                    <option>Education & Institutions</option>
                                    <option>Workshops & Seminars</option>
                                    <option>Personal Mentoring</option>
                                    <option>Association / Partnership</option>
                                </select>
                                <i class="fas fa-angle-down"></i>
                            </div>

                            <!-- Preferred Location -->
                            <div class="col-md-6 form-group">
                                <input type="text" name="preferred_location"
                                       placeholder="Preferred Location"
                                       class="form-control style-border bg-white text-dark rounded">
                            </div>

                            <!-- LinkedIn -->
                            <div class="col-md-6 form-group">
                                <input type="url" name="linkedin"
                                       placeholder="LinkedIn Profile URL (optional)"
                                       class="form-control style-border bg-white text-dark rounded">
                            </div>

                            <!-- Resume Upload -->
                            <div class="col-12 form-group">
                                <label class="text-white d-block">
                                    Upload Resume / Portfolio (PDF / DOC)
                                </label>
                                <input type="file" name="resume"
                                       accept=".pdf,.doc,.docx"
                                       class="form-control style-border bg-white text-dark rounded">
                            </div>

                            <!-- Brief Introduction -->
                            <div class="col-12 form-group">
                                <textarea name="introduction" rows="6"
                                          placeholder="Brief Introduction (150–200 words)
Tell us about your experience, skills, or interest in working with Crystal Triangle"
                                          class="form-control style-border bg-white text-dark rounded"
                                          required></textarea>
                            </div>

                            <!-- Submit -->
                            <div class="col-12 form-group mb-0">
                                <button type="submit"
                                        class="global-btn style3 text-black hover-text-white w-100 d-flex justify-content-center align-items-center gap-2 fw-bold rounded">
                                    Submit Application
                                    <i class="fas fa-long-arrow-alt-right"></i>
                                </button>
                            </div>

                        </div>

                    </form>
                </div>

            </div>
        </div>
    </div>
</section>

<?php include 'footer.php'; ?>
