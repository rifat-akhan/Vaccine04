<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>COVID-19 Vaccine Registration</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
  <div class="row justify-content-center">
    <div class="col-md-8">
      <div class="card shadow-sm">
        <div class="card-body">
          <h3 class="card-title mb-3">COVID-19 Vaccine Registration</h3>

          <div id="alert" style="display:none;" class="mb-3"></div>

          <form id="regForm">
            <div class="row g-2">
              <div class="col-md-6">
                <label class="form-label">Name</label>
                <input name="name" class="form-control" required minlength="2">
              </div>
              <div class="col-md-3">
                <label class="form-label">Age</label>
                <input name="age" type="number" class="form-control" required min="1" max="120">
              </div>
              <div class="col-md-3">
                <label class="form-label">Gender</label>
                <select name="gender" class="form-select" required>
                  <option value="">Choose...</option>
                  <option>Male</option>
                  <option>Female</option>
                  <option>Other</option>
                </select>
              </div>

              <div class="col-md-6">
                <label class="form-label">Email</label>
                <input name="email" type="email" class="form-control" required>
              </div>
              <div class="col-md-6">
                <label class="form-label">Phone</label>
                <input name="phone" type="text" class="form-control" required>
              </div>

              <div class="col-md-6">
                <label class="form-label">Vaccine Center</label>
                <select name="center" class="form-select" required>
                  <option value="Central Clinic">Central Clinic</option>
                  <option value="East Health Center">East Health Center</option>
                  <option value="West Care Center">West Care Center</option>
                  <option value="South Hospital">South Hospital</option>
                  <option value="North Medical">North Medical</option>
                </select>
              </div>

              <div class="col-md-6">
                <label class="form-label">Preferred Date</label>
                <input name="slot_date" type="date" class="form-control" required>
              </div>
            </div>

            <div class="mt-4">
              <button id="submitBtn" class="btn btn-primary w-100">Register</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
const form = document.getElementById('regForm');
const alertBox = document.getElementById('alert');

function showAlert(msg, type='success') {
  alertBox.style.display = 'block';
  alertBox.className = 'alert alert-' + type;
  alertBox.innerHTML = msg;
  setTimeout(()=>{ alertBox.style.display='none'; }, 10000);
}

form.addEventListener('submit', async (e) => {
  e.preventDefault();
  const btn = document.getElementById('submitBtn');
  btn.disabled = true;
  const fd = new FormData(form);
  try {
    const res = await fetch('register.php', { method: 'POST', body: fd });
    const j = await res.json();
    if (j.status === 'ok') {
      alertBox.style.display = 'block';
      alertBox.className = 'alert alert-success';
      alertBox.innerHTML = j.message;
      if (j.receipt_url) {
        const link = document.createElement('a');
        link.href = j.receipt_url;
        link.textContent = "Download Appointment Slip (PDF)";
        link.className = "btn btn-success mt-2";
        link.target = "_blank";
        alertBox.appendChild(document.createElement('br'));
        alertBox.appendChild(link);
      }
      form.reset();
    } else {
      showAlert(j.message || 'Error', 'danger');
    }
  } catch (err) {
    showAlert('Server error', 'danger');
  }
  btn.disabled = false;
});
</script>
</body>
</html>
