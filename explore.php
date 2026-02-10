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
                            Share Your Requirements Here!
                        </h2>
                        <p class="text-dark mt-2">
                            Tell us about your organization and training needs
                        </p>
                    </div>

            <div class="col-xl-8 col-lg-10 col-md-11">

                <div class="contact-form bg-base-three rounded p-4 p-lg-5">

                   
                    <form>

                        <div class="row">

                            <!-- Organization Name -->
                            <div class="col-md-6 form-group">
                                <input type="text" name="organization"
                                       placeholder="Organization / Institution Name *"
                                       class="form-control style-border bg-white text-dark rounded" required>
                            </div>

                            <!-- Contact Person -->
                            <div class="col-md-6 form-group">
                                <input type="text" name="contact_person"
                                       placeholder="Contact Person Name *"
                                       class="form-control style-border bg-white text-dark rounded" required>
                            </div>

                            <!-- Email -->
                            <div class="col-md-6 form-group">
                                <input type="email" name="email"
                                       placeholder="Email Address *"
                                       class="form-control style-border bg-white text-dark rounded" required>
                            </div>

                            <!-- Phone / WhatsApp -->
                            <div class="col-md-6 form-group">
                                <input type="tel" name="phone"
                                       placeholder="Phone / WhatsApp Number *"
                                       class="form-control style-border bg-white text-dark rounded" required>
                            </div>

                            <!-- Program Type -->
                            <div class="col-md-6 form-group position-relative">
                                <select name="program_type"
                                        class="form-select style-border bg-white text-dark rounded" required>
                                    <option value="" disabled selected>Select Program Type</option>
                                    <option>Corporate Training</option>
                                    <option>Leadership Development</option>
                                    <option>Seminars & Workshops</option>
                                    <option>Educational Institution Programs</option>
                                    <option>Personal Mentoring</option>
                                    <option>Custom Program</option>
                                </select>
                                <i class="fas fa-angle-down"></i>
                            </div>

                            <!-- Number of Participants -->
                            <div class="col-md-6 form-group">
                                <input type="number" name="participants"
                                       placeholder="Number of Participants"
                                       class="form-control style-border bg-white text-dark rounded">
                            </div>

                            <!-- Training Topics -->
                            <div class="col-12 form-group">
                                <textarea name="topics" rows="3"
                                          placeholder="Training Topics / Focus Areas *
e.g. Leadership, Psychological Safety, Digital Transformation, Customer Service, etc."
                                          class="form-control style-border bg-white text-dark rounded"
                                          required></textarea>
                            </div>

                            <!-- Delivery Format -->
                            <div class="col-md-6 form-group position-relative">
                                <select name="delivery_format"
                                        class="form-select style-border bg-white text-dark rounded">
                                    <option value="" disabled selected>Preferred Delivery Format</option>
                                    <option>Onsite</option>
                                    <option>Online</option>
                                    <option>Hybrid</option>
                                </select>
                                <i class="fas fa-angle-down"></i>
                            </div>

                            <!-- Preferred Date -->
                            <div class="col-md-6 form-group">
                                <input type="text" name="timeline"
                                       placeholder="Preferred Date / Timeline"
                                       class="form-control style-border bg-white text-dark rounded">
                            </div>

                            <!-- Location -->
                            <div class="col-md-6 form-group">
                                <input type="text" name="location"
                                       placeholder="City / State (Location)"
                                       class="form-control style-border bg-white text-dark rounded">
                            </div>

                            <!-- Budget -->
                            <div class="col-md-6 form-group">
                                <input type="text" name="budget"
                                       placeholder="Budget Range"
                                       class="form-control style-border bg-white text-dark rounded">
                            </div>

                            <!-- Additional Comments -->
                            <div class="col-12 form-group">
                                <textarea name="comments" rows="3"
                                          placeholder="Additional Comments / Special Requirements"
                                          class="form-control style-border bg-white text-dark rounded"></textarea>
                            </div>

                            <!-- Upload Document -->
                            <div class="col-12 form-group">
                                <label class="text-white mb-2 d-block">
                                    Upload Document for Better Understanding (if any)
                                </label>
                                <input type="file" name="document"
                                       class="form-control style-border bg-white text-dark rounded">
                            </div>

                            <!-- Agreement -->
                            <div class="col-12 form-group">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="privacyCheck" required>
                                    <label class="form-check-label text-white" for="privacyCheck">
                                        I agree to be contacted by Crystal Triangle and accept the
                                        <a href="privacy-policy.php" class="text-base-two text-decoration-underline">
                                            Privacy Policy
                                        </a>. *
                                    </label>
                                </div>
                            </div>

                            <!-- Submit -->
                            <div class="col-12 form-group mb-0">
                                <button type="submit"
                                        class="global-btn style3 text-black hover-text-white w-100 d-flex justify-content-center align-items-center gap-2 fw-bold rounded">
                                    Submit Requirements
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
