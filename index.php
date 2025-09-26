<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Session Form</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
  <div class="row justify-content-center">
    <div class="col-md-6">

      <!-- Card -->
      <div class="card shadow-lg border-0 rounded-4">
        <div class="card-body p-4">
          <h3 class="card-title text-center mb-4 text-primary"> Manage Session </h3>

          <!-- Form -->
          <form action="session_handler.php" method="POST">
            <div class="mb-3">
              <label for="key" class="form-label">Session Key</label>
              <input type="text" class="form-control" id="key" name="key" placeholder="Enter session key" >
            </div>
            <div class="mb-3">
              <label for="value" class="form-label"> Session Value</label>
              <input type="text" class="form-control" id="value" name="value" placeholder="Enter session value">
            </div>

            <div class="d-grid gap-2">
              <button type="submit" name="set" value="set" class="btn btn-success"> Set</button>
              <button type="submit" name="get" value="get" class="btn btn-primary"> Get</button>
              <button type="submit" name="check" value="check" class="btn btn-info text-white"> Check</button>
              <button type="submit" name="remove" value="remove" class="btn btn-warning"> Remove</button>
              <button type="submit" name="removeAll" value="removeAll" class="btn btn-danger"> Remove All</button>
              <button type="submit" name="flash" value="flash" class="btn btn-secondary"> Flash</button>
              <button type="submit" name="showAll" value="showAll" class="btn btn-dark"> Show All</button>
            </div>
          </form>
        </div>
      </div>

    </div>
  </div>
</div>

</body>
</html>
