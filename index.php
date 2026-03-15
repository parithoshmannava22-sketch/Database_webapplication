<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Citizen Complaint Portal</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>
    <div class="container py-5">
        <?php if (isset($_GET['success']) && $_GET['success'] == '1'): ?>
            <div class="alert alert-success" id="successMsg" style="color:#155724;background:#d1e7dd;border-color:#badbcc;">
                Complaint submitted successfully!
            </div>
            <script>
                setTimeout(function() {
                    var msg = document.getElementById('successMsg');
                    if (msg) { msg.style.display = 'none'; }
                }, 4000);
            </script>
        <?php endif; ?>
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="material-card">
                    <h2 class="mb-4">Submit a Complaint</h2>
                    <form id="complaintForm" action="includes/submit_complaint.php" method="POST" enctype="multipart/form-data">
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Name</label>
                                <input type="text" name="name" class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Mobile Number</label>
                                <input type="text" name="mobile" class="form-control" id="mobileInput" required pattern="[0-9]{10,15}">
                                <small id="mobileError" class="text-danger" style="display:none;">Enter a number with 10 digits</small>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Location</label>
                                <select name="location" class="form-select" required>
                                    <option value="Rural">Rural</option>
                                    <option value="Urban">Urban</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Exact Address (Where Problem Occurred)</label>
                                <div class="input-group">
                                    <input type="text" name="address" id="addressInput" class="form-control" placeholder="Enter the address where the problem has occurred or use map button">
                                    <button type="button" class="btn btn-outline-primary" id="getLocationBtn" title="Use my location">📍</button>
                                </div>
                                <small class="text-muted">Please enter the address where the issue/problem has occurred. You can type it manually or click the map button to auto-fill using your current location (permission required).</small>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Sector</label>
                            <select name="sector_id" class="form-select" required>
                                <option value="">Select Sector</option>
                                <option value="1">Roads</option>
                                <option value="2">Water Supply</option>
                                <option value="3">Electricity</option>
                                <option value="4">Sanitation</option>
                                <option value="5">Education</option>
                                <option value="6">Healthcare</option>
                                <option value="7">Others</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Complaint Title</label>
                            <input type="text" name="title" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Complaint Description <span style="color:#e11d48">(max 100 words)</span></label>
                            <textarea name="description" class="form-control" id="descInput" rows="4" required maxlength="1000" oninput="countWords(this)"></textarea>
                            <small id="descWordCount" class="text-muted">0 / 100 words</small>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Upload Image <span style="color:#e11d48">*</span></label>
                            <input type="file" name="image" class="form-control" id="imageInput" required accept="image/*">
                            <small class="text-muted">Image upload is mandatory for complaint verification.</small>
                            <div id="imagePreview" style="margin-top:12px;"></div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Date</label>
                            <input type="date" name="complaint_date" class="form-control" value="<?php echo date('Y-m-d'); ?>" required>
                        </div>
                        <button type="submit" class="material-btn" id="submitBtn">Submit Complaint</button>
                    </form>
                    <div class="mt-3 text-center">
                        <a href="complaint_status.php" class="material-btn" style="background:#2563EB;display:inline-block;padding:10px 28px;font-size:1rem;">View My Complaint Status</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    // Auto-capitalize first letter of each word in text inputs and textareas
    function capitalizeWords(str) {
        return str.replace(/\b\w+/g, function(word) {
            return word.charAt(0).toUpperCase() + word.slice(1).toLowerCase();
        });
    }
    function attachCapitalizeHandlers() {
        const fields = document.querySelectorAll('input[type="text"], textarea');
        fields.forEach(function(field) {
            field.addEventListener('input', function(e) {
                const start = field.selectionStart;
                const end = field.selectionEnd;
                const newValue = capitalizeWords(field.value);
                if (field.value !== newValue) {
                    field.value = newValue;
                    field.setSelectionRange(start, end);
                }
            });
        });
    }
    attachCapitalizeHandlers();
    // Mobile number validation
    document.getElementById('complaintForm').addEventListener('submit', function(e) {
        var mobile = document.getElementById('mobileInput').value.trim();
        var error = document.getElementById('mobileError');
        if (mobile.length < 10) {
            error.style.display = 'block';
            document.getElementById('mobileInput').focus();
            e.preventDefault();
        } else {
            error.style.display = 'none';
        }
    });

    // Geolocation for address
    document.getElementById('getLocationBtn').addEventListener('click', function() {
        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(function(position) {
                const lat = position.coords.latitude;
                const lng = position.coords.longitude;
                fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lng}`)
                    .then(response => response.json())
                    .then(data => {
                        if (data.display_name) {
                            document.getElementById('addressInput').value = data.display_name;
                        } else {
                            alert('Could not retrieve address. Please enter manually.');
                        }
                    })
                    .catch(() => alert('Could not retrieve address. Please enter manually.'));
            }, function(error) {
                alert('Location permission denied or unavailable. Please enter address manually.');
            });
        } else {
            alert('Geolocation is not supported by your browser.');
        }
    });

    // Word count for description
    function countWords(textarea) {
        const words = textarea.value.trim().split(/\s+/).filter(Boolean);
        const count = words.length;
        document.getElementById('descWordCount').textContent = count + ' / 100 words';
        if (count > 100) {
            textarea.value = words.slice(0, 100).join(' ');
            document.getElementById('descWordCount').textContent = '100 / 100 words';
        }
    }

    // Image preview
    document.getElementById('imageInput').addEventListener('change', function(event) {
        const preview = document.getElementById('imagePreview');
        preview.innerHTML = '';
        const file = event.target.files[0];
        if (file && file.type.startsWith('image/')) {
            const reader = new FileReader();
            reader.onload = function(e) {
                const img = document.createElement('img');
                img.src = e.target.result;
                img.style.maxWidth = '180px';
                img.style.maxHeight = '180px';
                img.style.borderRadius = '8px';
                img.style.border = '1.5px solid #2563EB';
                img.style.marginTop = '4px';
                preview.appendChild(img);
            };
            reader.readAsDataURL(file);
        }
    });
    </script>
</body>
</html>
