<!DOCTYPE html>
<html>
<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- my css goes AFTER bootstrap so it can override it if needed -->
    <link href="style.css" rel="stylesheet">
</head>
<body style="padding: 70px">

<h1>Jack's database</h1>
<p>This website contains a table of classes completed so far during my time at 
    university. It allows for CRUD operations to be executed on the data below
    as a demonstration of understanding. <br><br/>
    This website utilises HTML, CSS, PHP, JavaScript and SQL. Bootstrap is used for UI elements.</p>

<ul class="nav nav-tabs" id="myTab" role="tablist">
  <li class="nav-item" role="presentation">
    <button class="nav-link active" id="home-tab" data-bs-toggle="tab" data-bs-target="#home-tab-pane" type="button" role="tab" aria-controls="home-tab-pane" aria-selected="true">Add</button>
  </li>
  <li class="nav-item" role="presentation">
    <button class="nav-link" id="profile-tab" data-bs-toggle="tab" data-bs-target="#profile-tab-pane" type="button" role="tab" aria-controls="profile-tab-pane" aria-selected="false">Edit</button>
  </li>
  <li class="nav-item" role="presentation">
    <button class="nav-link" id="contact-tab" data-bs-toggle="tab" data-bs-target="#contact-tab-pane" type="button" role="tab" aria-controls="contact-tab-pane" aria-selected="false">Delete</button>
  </li>
  <li class="nav-item" role="presentation">
    <button class="nav-link" id="reset-tab" data-bs-toggle="tab" data-bs-target="#reset-tab-pane" type="button" role="tab" aria-controls="reset-tab-pane" aria-selected="false">Reset</button>
  </li>
</ul>

<div class="tab-content" id="myTabContent">

  <!-- ADD TAB -->
  <div class="tab-pane show active" id="home-tab-pane" role="tabpanel" aria-labelledby="home-tab" tabindex="0">

    <h2>Add a class</h2>
    <p>Add a class to the table by entering all the required class
       details below and clicking "Add".</p>

    <form id="add-form" action="add.php" method="post">
      <div class="field-row">

        <div class="field">
          <input type="text" name="class_code" placeholder="Class Code" maxlength="20" required>
          <small class="error" data-for="class_code"></small>
        </div>

        <div class="field">
          <input type="text" name="class_name" placeholder="Class Name" maxlength="100" required>
          <small class="error" data-for="class_name"></small>
        </div>

        <div class="field">
          <input type="text" name="class_description" placeholder="Class Description" maxlength="255" required>
          <small class="error" data-for="class_description"></small>
        </div>

        <div class="field">
          <input type="number" name="year_completed" placeholder="Year Completed" min="1990" max="<?= (int) date('Y') + 1 ?>" required>
          <small class="error" data-for="year_completed"></small>
        </div>

        <div class="field">
          <select name="semester_completed" required>
            <option value="">Semester Completed</option>
            <option value="1">Semester 1</option>
            <option value="2">Semester 2</option>
          </select>
          <small class="error" data-for="semester_completed"></small>
        </div>

        <button type="submit">Add</button>
      </div>
    </form>

  </div>

  <!-- EDIT TAB -->
  <div class="tab-pane" id="profile-tab-pane" role="tabpanel" aria-labelledby="profile-tab" tabindex="0">

    <h2>Edit a class</h2>
    <p>Edit a class by entering the ID of the class you would 
       like to edit, and then type in any of the fields you 
       would like to replace. Only fields you have entered 
       will be modified, all empty fields will remain the same.</p>

    <form id="edit-form" action="edit.php" method="post">
      <div class="field-row">

        <div class="field">
          <input type="number" name="class_id" placeholder="ID of Class to Edit" min="1" required>
          <small class="error" data-for="class_id"></small>
        </div>

        <div class="field">
          <input type="text" name="class_code" placeholder="New code" maxlength="20">
          <small class="error" data-for="class_code"></small>
        </div>

        <div class="field">
          <input type="text" name="class_name" placeholder="New name" maxlength="100">
          <small class="error" data-for="class_name"></small>
        </div>

        <div class="field">
          <input type="text" name="class_description" placeholder="New description" maxlength="255">
          <small class="error" data-for="class_description"></small>
        </div>

        <div class="field">
          <input type="number" name="year_completed" placeholder="New year" min="1990" max="<?= (int) date('Y') + 1 ?>">
          <small class="error" data-for="year_completed"></small>
        </div>

        <div class="field">
          <select name="semester_completed">
            <option value="">Keep current semester</option>
            <option value="1">Semester 1</option>
            <option value="2">Semester 2</option>
          </select>
          <small class="error" data-for="semester_completed"></small>
        </div>

        <button type="submit">Edit</button>
      </div>
    </form>

  </div>

  <!-- DELETE TAB -->
  <div class="tab-pane" id="contact-tab-pane" role="tabpanel" aria-labelledby="contact-tab" tabindex="0">

    <h2>Delete a class</h2>
    <p>Enter the ID of the class you would like to delete, and that row will be
       removed from the database.</p>

    <form id="delete-form" action="delete.php" method="post">
      <div class="field-row">

        <div class="field">
          <input type="number" name="class_id" placeholder="ID of Class to Delete" min="1" required>
          <small class="error" data-for="class_id"></small>
        </div>

        <button type="submit">Delete</button>
      </div>
    </form>

  </div>

  <!-- RESET TAB -->
  <div class="tab-pane" id="reset-tab-pane" role="tabpanel" aria-labelledby="reset-tab" tabindex="0">
    <h2>Reset the table</h2>
    <p>To reset the database and table to its initial conditions click the reset button below.</p>
    <button id="reset-btn" type="button">Reset demo data</button>
  </div>

</div>

<p id="add-success" style="color: green;"></p>
<p id="add-general-error" class="text-danger"></p>

<h2 style="padding-top: 20px">Classes Completed</h2>
<div class="table-responsive">
  <table class="table table-striped table-hover align-middle">
    <thead class="table-dark">
      <tr>
        <th scope="col">ID</th>
        <th scope="col">Code</th>
        <th scope="col">Name</th>
        <th scope="col">Description</th>
        <th scope="col">Year</th>
        <th scope="col">Semester</th>
      </tr>
    </thead>
    <tbody id="class-list"></tbody>
  </table>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="app.js"></script>

</body>
</html>