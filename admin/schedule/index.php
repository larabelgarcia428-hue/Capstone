<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Schedule Admission</title>
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        body { background: #f8f9fa; }
        .tab-custom { margin-top: 30px; }
    </style>
</head>
<body>
    <main class="container">
        <div class="container-fluid p-0">
            <h1 class="h3 mb-3"><strong>ZPPSU</strong> Book Schedule</h1>
        <div class="row">
            <div class="col-md-12">
                <div class="tab-content tab-custom top-color-border">
                    <div class="tab-pane fade in active show" id="tab1">
                        <div class="row">
                            <div class="col-xs-12 col-md-12">
                                <div class="success-messages"></div>
                                <form enctype="multipart/form-data" method="post" id="disposeForm" action="#">
                                    <div class="row">
                                        <!-- First Name -->
                                        <div class="col-xs-6 col-md-4">
                                            <div class="form-group">
                                                <label for="firstName"><b>First Name</b> <span class="text-danger">*</span></label>
                                                <input type="text" name="firstName" id="firstName" class="form-control" autocomplete="off" placeholder="Enter first name" required>
                                            </div>
                                        </div>
                                        <!-- Middle Name -->
                                        <div class="col-xs-6 col-md-4">
                                            <div class="form-group">
                                                <label for="middleName"><b>Middle Name</b> <span class="text-danger">*</span></label>
                                                <input type="text" name="middleName" id="middleName" class="form-control" autocomplete="off" placeholder="Enter middle name" required>
                                            </div>
                                        </div>
                                        <!-- Last Name -->
                                        <div class="col-xs-6 col-md-4">
                                            <div class="form-group">
                                                <label for="lastName"><b>Last Name</b> <span class="text-danger">*</span></label>
                                                <input type="text" name="lastName" id="lastName" class="form-control" autocomplete="off" placeholder="Enter last name" required>
                                            </div>
                                        </div>
                                        <!-- Gender -->
                                        <div class="col-xs-6 col-md-4">
                                            <div class="form-group">
                                                <label for="gender"><b>Gender</b> <span class="text-danger">*</span></label>
                                                <select name="gender" class="form-control" id="gender" required onchange="toggleOtherInput()">
                                                    <option value="" selected>Select Gender</option>
                                                    <option value="Male">Male</option>
                                                    <option value="Female">Female</option>
                                                    <option value="Other">Other</option>
                                                </select>
                                            </div>
                                            <div class="form-group" id="otherGenderDiv" style="display: none;">
                                                <label for="otherGender"><b>Please Specify</b> <span class="text-danger">*</span></label>
                                                <input type="text" name="otherGender" id="otherGender" class="form-control" placeholder="Specify your gender" required>
                                            </div>
                                        </div>
                                        <!-- Age -->
                                        <div class="col-xs-6 col-md-4">
                                            <div class="form-group">
                                                <label for="age"><b>Age</b> <span class="text-danger">*</span></label>
                                                <input type="number" name="age" id="age" class="form-control" min="1" max="120" placeholder="Enter age" required>
                                            </div>
                                        </div>
                                        <!-- Date of Birth -->
                                        <div class="col-xs-6 col-md-4">
                                            <div class="form-group">
                                                <label for="dateOfBirth"><b>Date of Birth</b> <span class="text-danger">*</span></label>
                                                <input type="date" name="dateOfBirth" id="dateOfBirth" class="form-control" required>
                                            </div>
                                        </div>
                                        <!-- Location Address -->
                                        <div class="col-xs-6 col-md-4">
                                            <div class="form-group">
                                                <label for="address"><b>Location Address</b> <span class="text-danger">*</span></label>
                                                <input type="text" name="address" id="address" class="form-control" autocomplete="off" placeholder="Address" required>
                                            </div>
                                        </div>
                                        <!-- Academic Year & Term -->
                                        <div class="col-xs-6 col-md-4">
                                            <div class="form-group">
                                                <label for="academicYear"><b>Academic Year & Term</b> <span class="text-danger">*</span></label>
                                                <select name="academicYear" class="form-control" id="academicYear" required>
                                                    <option value="" selected>2025-2026 - 1st Semester</option>
                                                    <option value="2024-2025 - Summer">2024-2025 - Summer</option>
                                                </select>
                                            </div>
                                        </div>
                                        <!-- Application Type -->
                                        <div class="col-xs-6 col-md-4">
                                            <div class="form-group">
                                                <label for="applicationType"><b>Application Type</b> <span class="text-danger">*</span></label>
                                                <select name="applicationType" class="form-control" id="applicationType" required>
                                                    <option value="" selected>-Please select Application Type</option>
                                                    <option value="Senior High">Senior High</option>
                                                    <option value="Freshman">Freshman</option>
                                                    <option value="Transferee">Transferee</option>
                                                    <option value="Returnee">Returnee</option>
                                                    <option value="Shifter">Shifter</option>
                                                    <option value="Cross Enrollee">Cross Enrollee</option>
                                                    <option value="Graduate Programs">Graduate Programs</option>
                                                </select>
                                            </div>
                                        </div>
                                        <!-- Classification -->
                                        <div class="col-xs-6 col-md-4">
                                            <div class="form-group">
                                                <label for="classification"><b>Classification</b> <span class="text-danger">*</span></label>
                                                <select name="classification" class="form-control" id="classification" required>
                                                    <option value="" selected>-Please select Department</option>
                                                    <option data-camp="1" value="21">Senior High School</option>
                                                    <option data-camp="1" value="40">Diploma, Certificate or Associate</option>
                                                    <option data-camp="1" value="50">College of Engineering and Technology</option>
                                                    <option data-camp="2" value="50">College of Maritime</option>
                                                    <option data-camp="3" value="50">College of Teacher Education</option>
                                                    <option data-camp="4" value="50">Business and Management</option>
                                                    <option data-camp="5" value="50">College of Industrial and Technology</option>
                                                    <option data-camp="6" value="50">College of Development Communication</option>
                                                    <option data-camp="1" value="80">Masters</option>
                                                    <option data-camp="1" value="90">Doctorate Level</option>
                                                    <option data-camp="1" value="100">Bridging Program</option>
                                                    <option data-camp="1" value="101">Professional Education Certificate</option>
                                                </select>
                                            </div>
                                        </div>
                                        <!-- Grade / Level -->
                                        <div class="col-xs-6 col-md-4">
                                            <div class="form-group">
                                                <label for="gradeLevel"><b>Grade / Level</b> <span class="text-danger">*</span></label>
                                                <select name="gradeLevel" class="form-control" id="gradeLevel" required>
                                                    <option value="sbM0cMW0fvs-">Grade 11</option>
                                                    <option value="sbA0cMW0fvs-">Grade 12</option>
                                                    <option value="src0cMW0fvs-">1st Year</option>
                                                    <option value="srQ0cMW0fvs-">2nd Year</option>
                                                    <option value="srU0cMW0fvs-">3rd Year</option>
                                                    <option value="srI0cMW0fvs-">4th Year</option>
                                                    <option value="s7c0cMW0fvs-">1st Year - TechVoc</option>
                                                    <option value="s7Q0cMW0fvs-">2nd Year - TechVoc</option>
                                                    <option value="s7U0cMW0fvs-">3rd Year - TechVoc</option>
                                                    <option value="s7I0cMW0fvs-">4th Year - TechVoc</option>
                                                    <option value="tLc0cMW0fvs-">1st Year - Pre-Bacc</option>
                                                    <option value="tLQ0cMW0fvs-">2nd Year - Pre-Bacc</option>
                                                    <option value="tLU0cMW0fvs-">3rd Year - Pre-Bacc</option>
                                                    <option value="tLI0cMW0fvs-">4th Year - Pre-Bacc</option>
                                                    <option value="tLM0cMW0fvs-">Graduate School - Masters</option>
                                                    <option value="tbM0cMW0fvs-">Graduate School - Doctoral</option>
                                                    <option value="trc0cMW0fvs-">1st Year - Post-Bacc</option>
                                                    <option value="trQ0cMW0fvs-">2nd Year - Post-Bacc</option>
                                                    <option value="trU0cMW0fvs-">3rd Year - Post-Bacc</option>
                                                    <option value="trI0cMW0fvs-">4th Year - Post-Bacc</option>
                                                    <option value="trM0cMW0fvs-">1st Year - PEC</option>
                                                    <option value="trE0cMW0fvs-">3rd Year - PEC</option>
                                                </select>
                                            </div>
                                        </div>
                                        <!-- School Campus -->
                                        <div class="col-xs-6 col-md-4">
                                            <div class="form-group">
                                                <label for="schoolCampus"><b>School Campus</b> <span class="text-danger">*</span></label>
                                                <select name="schoolCampus" class="form-control" id="schoolCampus" required>
                                                    <option value="" selected>Select Campus</option>
                                                    <option value="1">ZPPSU MAIN</option>
                                                    <option value="2">Gregorio Campus (Vitali)</option>
                                                    <option value="3">ZPPSU Campus (Kabasalan)</option>
                                                    <option value="4">Anna Banquial Campus (Malangas)</option>
                                                    <option value="5">Timuay Tubod M. Mandi Campus (Siay)</option>
                                                    <option value="6">ZPPSU Campus (Bayog)</option>
                                                </select>
                                            </div>
                                        </div>
                                        <!-- Email -->
                                        <div class="col-xs-6 col-md-4">
                                            <div class="form-group">
                                                <label for="email"><b>Email</b> <span class="text-danger">*</span></label>
                                                <input type="email" name="email" id="email" class="form-control" 
                                                    placeholder="Enter your email address" 
                                                    pattern="[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,}$"
                                                    title="Enter a valid email address"
                                                    required>
                                                <small class="form-text text-muted">Format: example@email.com</small>
                                            </div>
                                        </div>
                                        <!-- Phone Number -->
                                        <div class="col-xs-6 col-md-4">
                                            <div class="form-group">
                                                <label for="phone"><b>Phone Number</b> <span class="text-danger">*</span></label>
                                                <div class="input-group">
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text">+63</span>
                                                    </div>
                                                    <input type="tel" class="form-control" name="phone" id="phone" 
                                                        placeholder="9123456789"
                                                        pattern="[9][0-9]{9}"
                                                        maxlength="10"
                                                        title="Enter a valid Philippine mobile number starting with 9"
                                                        required>
                                                </div>
                                                <small class="form-text text-muted">Format: 9XXXXXXXXX (10 digits)</small>
                                            </div>
                                        </div>
                                        <!-- Date Scheduled -->
                                        <div class="col-xs-6 col-md-4">
                                            <div class="form-group">
                                                <label for="datescheduled"><b>Date Scheduled</b> <span class="text-danger">*</span></label>
                                                <input type="date" class="form-control" name="datescheduled" id="datescheduled" required>
                                                <small class="form-text text-muted">Format: YYYY-MM-DD</small>
                                            </div>
                                        </div>
                                        <!-- Upload Photo -->
                                        <div class="col-xs-6 col-md-4">
                                            <div class="form-group">
                                                <label for="userfile"><b>Upload Photo</b> <span class="text-danger">*</span></label>
                                                <small class="form-text text-muted">Make sure it has a white background and proper attire</small>
                                                <input type="file" class="form-control" name="userfile" id="userfile" required>
                                                <small class="form-text text-muted">Accepted file types: .jpg, .png</small>
                                            </div>
                                        </div>
                                        <!-- Buttons -->
                                        <div class="col-sm-12">
                                            <button type="submit" id="submitBtn" class="btn btn-success"><i class="fa fa-submit-circle"></i> Submit</button>
                                            <button type="reset" class="btn btn-warning"><i class="fa fa-eraser"></i> Reset</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
</div>
    </main>
    <script>
        function toggleOtherInput() {
            const genderSelect = document.getElementById('gender');
            const otherGenderDiv = document.getElementById('otherGenderDiv');
            otherGenderDiv.style.display = (genderSelect.value === 'Other') ? 'block' : 'none';
        }
    </script>
</body>
</html>